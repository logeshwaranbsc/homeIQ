<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Request;
use App\Core\View;
use App\Repositories\SettingsRepository;
use App\Repositories\AuditLogRepository;
use App\Helpers\FileUploader;

class AdminSettingsController
{
    private SettingsRepository $settingsRepo;
    private AuditLogRepository $auditRepo;

    public function __construct()
    {
        $this->settingsRepo = new SettingsRepository();
        $this->auditRepo = new AuditLogRepository();
    }

    public function index(): void
    {
        $settings = $this->settingsRepo->all();

        echo View::render('admin/settings/index', [
            'title' => 'System & Store Settings | HOMEIQ Admin',
            'settings' => $settings,
        ], 'admin');
    }

    public function update(Request $request): void
    {
        $existing = $this->settingsRepo->all();

        $storeName = trim((string)$request->post('store_name', 'HOMEIQ'));
        $tagline = trim((string)$request->post('tagline', ''));
        $supportEmail = trim((string)$request->post('support_email', ''));
        $supportPhone = trim((string)$request->post('support_phone', ''));
        $address = trim((string)$request->post('address', ''));
        $freeShippingMin = (float)$request->post('free_shipping_min', 5000);
        $flatShippingRate = (float)$request->post('flat_shipping_rate', 250);
        $enableCod = (bool)$request->post('enable_cod', false);
        $enableOnlinePayment = (bool)$request->post('enable_online_payment', false);
        $paymentGateway = trim((string)$request->post('payment_gateway', 'razorpay'));
        if (!in_array($paymentGateway, ['razorpay', 'cashfree', 'stripe', 'custom'], true)) {
            $paymentGateway = 'razorpay';
        }
        $paymentMode = trim((string)$request->post('payment_mode', 'test')) === 'live' ? 'live' : 'test';
        $paymentKeyId = trim((string)$request->post('payment_key_id', ''));
        $paymentKeySecret = trim((string)$request->post('payment_key_secret', ''));
        $paymentWebhookSecret = trim((string)$request->post('payment_webhook_secret', ''));
        $paymentMerchantId = trim((string)$request->post('payment_merchant_id', ''));
        $announcementBarEnabled = (bool)$request->post('announcement_bar_enabled', false);

        $announcementsRaw = (string)$request->post('announcements', '');
        $announcements = array_values(array_filter(array_map('trim', explode("\n", str_replace("\r", "", $announcementsRaw)))));

        $metaPixelId = preg_replace('/\D+/', '', trim((string)$request->post('meta_pixel_id', ''))) ?? '';

        $this->settingsRepo->save(array_merge($existing, [
            'store_name' => $storeName,
            'tagline' => $tagline,
            'support_email' => $supportEmail,
            'support_phone' => $supportPhone,
            'address' => $address,
            'free_shipping_min' => $freeShippingMin,
            'flat_shipping_rate' => $flatShippingRate,
            'enable_cod' => $enableCod,
            'enable_online_payment' => $enableOnlinePayment,
            'payment_gateway' => $paymentGateway,
            'payment_mode' => $paymentMode,
            'payment_key_id' => $paymentKeyId,
            'payment_key_secret' => $paymentKeySecret,
            'payment_webhook_secret' => $paymentWebhookSecret,
            'payment_merchant_id' => $paymentMerchantId,
            'announcement_bar_enabled' => $announcementBarEnabled,
            'announcements' => $announcements,
            'meta_pixel_id' => $metaPixelId,
        ]));

        $admin = auth_admin();
        $this->auditRepo->record('settings_updated', $admin['username'] ?? 'Admin', 'Updated store identity, shipping, payment, and announcement bar settings');

        flash('success', 'Store, payment configuration, and announcement bar settings updated successfully.');
        redirect('admin/settings');
    }
}

