<?php
declare(strict_types=1);

/** @var array $order */
/** @var array $razorpayOrder */
/** @var string $razorpayKeyId */
/** @var string $storeName */
?>
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-7 col-lg-5">
      <div class="card border rounded-4 p-4 p-md-5 shadow-sm text-center">
        <div class="mb-3">
          <i class="bi bi-shield-lock-fill text-primary" style="font-size: 3rem;"></i>
        </div>
        <h1 class="h4 fw-bold mb-2">Complete Your Payment</h1>
        <p class="text-muted small mb-4">
          Order <strong>#<?= e($order['order_number']) ?></strong> &middot; Total Payable:
          <strong class="text-dark"><?= format_price((float)$order['total_amount']) ?></strong>
        </p>

        <div id="rpStatusBox" class="alert alert-info small mb-4">
          Opening Razorpay secure checkout...
        </div>

        <button type="button" id="btnPayRazorpay" class="btn btn-hiq-primary w-100 py-3 fw-bold mb-3">
          <i class="bi bi-credit-card me-2"></i> Pay Now with Razorpay
        </button>

        <a href="<?= url('checkout') ?>" class="btn btn-outline-secondary btn-sm w-100">
          Return to Checkout
        </a>

        <form id="razorpayVerifyForm" action="<?= url('checkout/razorpay/verify') ?>" method="POST" class="d-none">
          <?= csrf_field() ?>
          <input type="hidden" name="order_number" value="<?= e($order['order_number']) ?>">
          <input type="hidden" name="razorpay_payment_id" id="rpPaymentId">
          <input type="hidden" name="razorpay_order_id" id="rpOrderId">
          <input type="hidden" name="razorpay_signature" id="rpSignature">
        </form>
      </div>
    </div>
  </div>
</div>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
  var statusBox = document.getElementById('rpStatusBox');
  var payBtn = document.getElementById('btnPayRazorpay');

  function openRazorpay() {
    if (typeof Razorpay === 'undefined') {
      if (statusBox) {
        statusBox.className = 'alert alert-danger small mb-4';
        statusBox.textContent = 'Unable to load Razorpay Checkout. Please check your internet connection and try again.';
      }
      return;
    }

    var options = {
      key: <?= json_encode($razorpayKeyId) ?>,
      amount: <?= json_encode((int)$razorpayOrder['amount']) ?>,
      currency: <?= json_encode((string)($razorpayOrder['currency'] ?? 'INR')) ?>,
      name: <?= json_encode($storeName) ?>,
      description: <?= json_encode('Order #' . $order['order_number']) ?>,
      order_id: <?= json_encode((string)$razorpayOrder['id']) ?>,
      prefill: {
        name: <?= json_encode((string)($order['customer_name'] ?? '')) ?>,
        email: <?= json_encode((string)($order['customer_email'] ?? '')) ?>,
        contact: <?= json_encode((string)($order['customer_phone'] ?? '')) ?>
      },
      theme: {
        color: '#FE6B25'
      },
      handler: function (response) {
        if (statusBox) {
          statusBox.className = 'alert alert-success small mb-4';
          statusBox.textContent = 'Payment successful! Verifying and confirming your order...';
        }
        document.getElementById('rpPaymentId').value = response.razorpay_payment_id || '';
        document.getElementById('rpOrderId').value = response.razorpay_order_id || '';
        document.getElementById('rpSignature').value = response.razorpay_signature || '';
        document.getElementById('razorpayVerifyForm').submit();
      },
      modal: {
        ondismiss: function () {
          if (statusBox) {
            statusBox.className = 'alert alert-warning small mb-4';
            statusBox.textContent = 'Payment window closed. Click "Pay Now with Razorpay" to complete your order.';
          }
        }
      }
    };

    var rzp = new Razorpay(options);
    rzp.on('payment.failed', function (resp) {
      if (statusBox) {
        statusBox.className = 'alert alert-danger small mb-4';
        statusBox.textContent = (resp && resp.error && resp.error.description)
          ? resp.error.description
          : 'Payment failed. Please try again.';
      }
    });
    rzp.open();
  }

  if (payBtn) {
    payBtn.addEventListener('click', openRazorpay);
  }

  openRazorpay();
});
</script>
