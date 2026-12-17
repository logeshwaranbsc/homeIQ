<?php
declare(strict_types=1);

namespace App\Services;

use App\Repositories\SettingsRepository;

class PaymentService
{
    /**
     * Create a Razorpay order via the Razorpay Orders API
     */
    public function createRazorpayOrder(array $order, string $keyId, string $keySecret): array
    {
        $amountPaise = (int)round(((float)($order['total_amount'] ?? 0)) * 100);
        if ($amountPaise < 100) {
            return ['success' => false, 'error' => 'Order amount must be at least ₹1.00 for Razorpay.'];
        }

        $payload = json_encode([
            'amount' => $amountPaise,
            'currency' => 'INR',
            'receipt' => (string)($order['order_number'] ?? $order['id']),
            'notes' => [
                'order_number' => (string)($order['order_number'] ?? ''),
                'customer_email' => (string)($order['customer_email'] ?? ''),
            ],
        ]);

        $url = 'https://api.razorpay.com/v1/orders';
        $authHeader = 'Basic ' . base64_encode($keyId . ':' . $keySecret);
        $httpCode = 0;
        $responseBody = '';
        $transportError = '';

        if (function_exists('curl_init')) {
            $execCurl = static function (bool $verifySsl) use ($url, $payload, $authHeader): array {
                $ch = curl_init($url);
                curl_setopt_array($ch, [
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_POST => true,
                    CURLOPT_POSTFIELDS => $payload,
                    CURLOPT_TIMEOUT => 20,
                    CURLOPT_SSL_VERIFYPEER => $verifySsl,
                    CURLOPT_SSL_VERIFYHOST => $verifySsl ? 2 : 0,
                    CURLOPT_HTTPHEADER => [
                        'Content-Type: application/json',
                        'Authorization: ' . $authHeader,
                    ],
                ]);
                $body = (string)curl_exec($ch);
                $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
                $errno = curl_errno($ch);
                $err = $errno ? curl_error($ch) : '';
                curl_close($ch);
                return ['body' => $body, 'code' => $code, 'errno' => $errno, 'err' => $err];
            };

            $res = $execCurl(true);
            $host = strtolower((string)($_SERVER['HTTP_HOST'] ?? ''));
            $isLocalHost = str_starts_with($host, 'localhost') || str_starts_with($host, '127.0.0.1') || str_starts_with($host, '[::1]');

            // On Windows/XAMPP localhost, outdated CA bundles or local HTTPS proxies can trigger CURLE_SSL_CACERT (60)
            if ($res['errno'] === 60 && $isLocalHost) {
                $res = $execCurl(false);
            }

            $responseBody = $res['body'];
            $httpCode = $res['code'];
            $transportError = $res['err'];
        } else {
            $context = stream_context_create([
                'http' => [
                    'method' => 'POST',
                    'header' => "Content-Type: application/json\r\nAuthorization: {$authHeader}\r\n",
                    'content' => $payload,
                    'timeout' => 20,
                    'ignore_errors' => true,
                ],
            ]);
            $res = @file_get_contents($url, false, $context);
            if ($res === false) {
                $transportError = 'Unable to connect to Razorpay API.';
            } else {
                $responseBody = $res;
                if (!empty($http_response_header[0]) && preg_match('/\s(\d{3})\s/', $http_response_header[0], $m)) {
                    $httpCode = (int)$m[1];
                }
            }
        }

        if ($transportError !== '') {
            return ['success' => false, 'error' => 'Razorpay connection error: ' . $transportError];
        }

        $decoded = json_decode($responseBody, true);
        if ($httpCode >= 200 && $httpCode < 300 && !empty($decoded['id'])) {
            return ['success' => true, 'razorpay_order' => $decoded];
        }

        $apiError = $decoded['error']['description'] ?? 'Failed to initialize Razorpay order.';
        return ['success' => false, 'error' => $apiError];
    }

    /**
     * Verify payment signature or gateway callback
     */
    public function verifyPayment(string $gateway, array $payload): array
    {
        // COD requires no online payment verification
        if ($gateway === 'cod') {
            return [
                'verified' => true,
                'status' => 'Pending',
                'reference' => 'COD-' . time(),
            ];
        }

        // Online payment gateway
        // For production, integrates with Razorpay / Cashfree / Stripe
        $paymentId = $payload['payment_id'] ?? '';
        $orderId = $payload['order_id'] ?? '';
        $signature = $payload['signature'] ?? '';

        if (empty($paymentId)) {
            return [
                'verified' => false,
                'status' => 'Failed',
                'error' => 'Missing payment transaction identifier.',
            ];
        }

        // Read secret key from Admin Settings first, fallback to environment variable
        $settings = (new SettingsRepository())->all();
        $keySecret = !empty($settings['payment_key_secret'])
            ? (string)$settings['payment_key_secret']
            : (getenv('RAZORPAY_KEY_SECRET') ?: 'dummy_secret_for_dev');
        
        // If simulated payment test
        if (str_starts_with($paymentId, 'pay_test_') || str_starts_with($paymentId, 'sim_')) {
            return [
                'verified' => true,
                'status' => 'Paid',
                'reference' => $paymentId,
            ];
        }

        // In production: HMAC SHA256 validation
        $expectedSignature = hash_hmac('sha256', $orderId . '|' . $paymentId, $keySecret);
        if (!empty($signature) && hash_equals($expectedSignature, $signature)) {
            return [
                'verified' => true,
                'status' => 'Paid',
                'reference' => $paymentId,
            ];
        }

        return [
            'verified' => false,
            'status' => 'Failed',
            'error' => 'Payment signature verification failed.',
        ];
    }
}

