<?php
declare(strict_types=1);

/** @var array $settings */
$announcementsText = is_array($settings['announcements'] ?? null) ? implode("\n", $settings['announcements']) : '';
?>

<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
  <div>
    <h4 class="fw-bold m-0">Store & Homepage Settings</h4>
    <small class="text-muted">Brand identity, contact info, shipping rules, and announcement bar settings.</small>
  </div>
  <div>
    <a href="<?= url('/') ?>" target="_blank" class="btn btn-outline-dark btn-sm">
      <i class="bi bi-box-arrow-up-right me-1"></i> View Live Storefront
    </a>
  </div>
</div>

<form action="<?= url('admin/settings/update') ?>" method="POST" enctype="multipart/form-data">
  <?= csrf_field() ?>

  <!-- Settings Nav Tabs -->
  <ul class="nav nav-pills mb-4 gap-2" id="settingsTabs" role="tablist">
    <li class="nav-item" role="presentation">
      <button class="nav-link active fw-bold px-3 py-2" id="tab-store-btn" data-bs-toggle="pill" data-bs-target="#tab-store" type="button" role="tab">
        <i class="bi bi-shop me-1 text-primary"></i> Store Identity & Shipping
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link fw-bold px-3 py-2" id="tab-payment-btn" data-bs-toggle="pill" data-bs-target="#tab-payment" type="button" role="tab">
        <i class="bi bi-credit-card me-1 text-primary"></i> Payment Configuration
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link fw-bold px-3 py-2" id="tab-ann-btn" data-bs-toggle="pill" data-bs-target="#tab-ann" type="button" role="tab">
        <i class="bi bi-megaphone me-1 text-primary"></i> Top Announcement Bar
      </button>
    </li>
  </ul>

  <div class="tab-content" id="settingsTabContent">

    <!-- ========================================== -->
    <!-- TAB: STORE IDENTITY & SHIPPING             -->
    <!-- ========================================== -->
    <div class="tab-pane fade show active" id="tab-store" role="tabpanel" aria-labelledby="tab-store-btn">
      <div class="row g-4">
        <!-- Brand & Contact -->
        <div class="col-lg-6">
          <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
            <h6 class="fw-bold mb-3 border-bottom pb-2">Brand & Store Identity</h6>

            <div class="mb-3">
              <label class="form-label">Store Brand Name *</label>
              <input type="text" name="store_name" class="form-control" required value="<?= e($settings['store_name'] ?? 'HOMEIQ') ?>">
            </div>

            <div class="mb-3">
              <label class="form-label">Brand Tagline</label>
              <input type="text" name="tagline" class="form-control" value="<?= e($settings['tagline'] ?? '') ?>">
            </div>

            <div class="row g-3 mb-3">
              <div class="col-md-6">
                <label class="form-label">Support Email *</label>
                <input type="email" name="support_email" class="form-control" required value="<?= e($settings['support_email'] ?? '') ?>">
              </div>
              <div class="col-md-6">
                <label class="form-label">Support Phone Hotline *</label>
                <input type="tel" name="support_phone" class="form-control" required value="<?= e($settings['support_phone'] ?? '') ?>">
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label">Headquarters / Experience Centre Address</label>
              <textarea name="address" rows="2" class="form-control"><?= e($settings['address'] ?? '') ?></textarea>
            </div>
          </div>
        </div>

        <!-- Shipping & Checkout Rules -->
        <div class="col-lg-6">
          <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
            <h6 class="fw-bold mb-3 border-bottom pb-2">Shipping & Payment Rules</h6>

            <div class="row g-3 mb-0">
              <div class="col-md-6">
                <label class="form-label">Free Shipping Minimum (₹) *</label>
                <input type="number" step="0.01" name="free_shipping_min" class="form-control" required value="<?= e($settings['free_shipping_min'] ?? 5000) ?>">
                <small class="text-muted">Carts at or above this value get free shipping.</small>
              </div>
              <div class="col-md-6">
                <label class="form-label">Flat Shipping Rate (₹) *</label>
                <input type="number" step="0.01" name="flat_shipping_rate" class="form-control" required value="<?= e($settings['flat_shipping_rate'] ?? 250) ?>">
                <small class="text-muted">Applied when cart is below threshold.</small>
              </div>
            </div>
          </div>

          <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
            <h6 class="fw-bold mb-3 border-bottom pb-2">Meta Pixel</h6>
            <div class="mb-0">
              <label class="form-label" for="metaPixelIdInput">Pixel ID</label>
              <input type="text" id="metaPixelIdInput" name="meta_pixel_id" inputmode="numeric" pattern="[0-9]*" class="form-control" value="<?= e($settings['meta_pixel_id'] ?? '') ?>" placeholder="e.g. 123456789012345">
              <small class="text-muted">Enter the numeric ID from Meta Events Manager. Clear the field and save to disable tracking.</small>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- ========================================== -->
    <!-- TAB: PAYMENT CONFIGURATION                 -->
    <!-- ========================================== -->
    <div class="tab-pane fade" id="tab-payment" role="tabpanel" aria-labelledby="tab-payment-btn">
      <div class="row g-4">
        <!-- Payment Methods Toggles -->
        <div class="col-lg-5">
          <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
            <h6 class="fw-bold mb-3 border-bottom pb-2">Payment Methods</h6>

            <div class="border rounded-3 p-3 mb-3">
              <div class="form-check form-switch d-flex align-items-center justify-content-between ps-0 mb-1">
                <label class="form-check-label fw-bold" for="enableOnlineCheck">Enable Online Payment</label>
                <input class="form-check-input ms-auto" type="checkbox" name="enable_online_payment" value="1" id="enableOnlineCheck" <?= ($settings['enable_online_payment'] ?? true) ? 'checked' : '' ?>>
              </div>
              <small class="text-muted d-block">Allow customers to pay via UPI, Credit/Debit Cards, and NetBanking at checkout.</small>
            </div>

            <div class="border rounded-3 p-3 mb-0">
              <div class="form-check form-switch d-flex align-items-center justify-content-between ps-0 mb-1">
                <label class="form-check-label fw-bold" for="enableCodCheck">Enable Cash on Delivery (COD)</label>
                <input class="form-check-input ms-auto" type="checkbox" name="enable_cod" value="1" id="enableCodCheck" <?= !empty($settings['enable_cod']) ? 'checked' : '' ?>>
              </div>
              <small class="text-muted d-block">Allow customers to pay in cash/UPI at the time of delivery.</small>
            </div>
          </div>
        </div>

        <!-- Gateway API Credentials -->
        <div class="col-lg-7">
          <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
            <h6 class="fw-bold mb-3 border-bottom pb-2">Online Payment Gateway Credentials</h6>

            <div class="row g-3 mb-3">
              <div class="col-md-6">
                <label class="form-label" for="paymentGatewaySelect">Payment Gateway</label>
                <select id="paymentGatewaySelect" name="payment_gateway" class="form-select">
                  <option value="razorpay" <?= ($settings['payment_gateway'] ?? 'razorpay') === 'razorpay' ? 'selected' : '' ?>>Razorpay</option>
                  <option value="cashfree" <?= ($settings['payment_gateway'] ?? 'razorpay') === 'cashfree' ? 'selected' : '' ?>>Cashfree</option>
                  <option value="stripe" <?= ($settings['payment_gateway'] ?? 'razorpay') === 'stripe' ? 'selected' : '' ?>>Stripe</option>
                  <option value="custom" <?= ($settings['payment_gateway'] ?? 'razorpay') === 'custom' ? 'selected' : '' ?>>Other / Custom</option>
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label" for="paymentModeSelect">Environment Mode</label>
                <select id="paymentModeSelect" name="payment_mode" class="form-select">
                  <option value="test" <?= ($settings['payment_mode'] ?? 'test') === 'test' ? 'selected' : '' ?>>Test / Sandbox</option>
                  <option value="live" <?= ($settings['payment_mode'] ?? 'test') === 'live' ? 'selected' : '' ?>>Live / Production</option>
                </select>
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label" for="paymentKeyIdInput">API Key ID / Public Key</label>
              <input type="text" id="paymentKeyIdInput" name="payment_key_id" class="form-control font-monospace" value="<?= e($settings['payment_key_id'] ?? '') ?>" placeholder="e.g. rzp_test_xxxxxxxxxxxx">
            </div>

            <div class="mb-3">
              <label class="form-label" for="paymentKeySecretInput">Secret Key / Key Secret</label>
              <div class="input-group">
                <input type="password" id="paymentKeySecretInput" name="payment_key_secret" class="form-control font-monospace" value="<?= e($settings['payment_key_secret'] ?? '') ?>" placeholder="Enter gateway secret key" autocomplete="new-password">
                <button class="btn btn-outline-secondary" type="button" data-toggle-secret="paymentKeySecretInput" aria-label="Toggle secret visibility">
                  <i class="bi bi-eye"></i>
                </button>
              </div>
            </div>

            <div class="row g-3 mb-0">
              <div class="col-md-6">
                <label class="form-label" for="paymentWebhookSecretInput">Webhook Secret</label>
                <div class="input-group">
                  <input type="password" id="paymentWebhookSecretInput" name="payment_webhook_secret" class="form-control font-monospace" value="<?= e($settings['payment_webhook_secret'] ?? '') ?>" placeholder="Enter webhook secret" autocomplete="new-password">
                  <button class="btn btn-outline-secondary" type="button" data-toggle-secret="paymentWebhookSecretInput" aria-label="Toggle webhook secret visibility">
                    <i class="bi bi-eye"></i>
                  </button>
                </div>
              </div>
              <div class="col-md-6">
                <label class="form-label" for="paymentMerchantIdInput">Merchant / App ID (Optional)</label>
                <input type="text" id="paymentMerchantIdInput" name="payment_merchant_id" class="form-control font-monospace" value="<?= e($settings['payment_merchant_id'] ?? '') ?>" placeholder="Optional merchant ID">
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- ========================================== -->
    <!-- TAB: ANNOUNCEMENT BAR                      -->
    <!-- ========================================== -->
    <div class="tab-pane fade" id="tab-ann" role="tabpanel" aria-labelledby="tab-ann-btn">
      <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
        <h6 class="fw-bold mb-3 border-bottom pb-2">Top Announcement Bar (Header Banner)</h6>

        <div class="form-check form-switch mb-3">
          <input class="form-check-input" type="checkbox" name="announcement_bar_enabled" value="1" id="annBarEnabled" <?= !empty($settings['announcement_bar_enabled']) ? 'checked' : '' ?>>
          <label class="form-check-label fw-bold" for="annBarEnabled">Display Announcement Bar at Top of Website</label>
        </div>

        <div class="mb-3">
          <label class="form-label">Announcements (One per line)</label>
          <textarea name="announcements" rows="5" class="form-control" placeholder="Free Installation on Eligible Products&#10;Free Shipping on Orders Above ₹5,000&#10;2-Year Manufacturer Warranty&#10;24/7 Technical Support"><?= e($announcementsText) ?></textarea>
          <small class="text-muted">Each line rotates automatically on the announcement bar.</small>
        </div>
      </div>
    </div>

  </div>

  <!-- Bottom Floating Save Bar -->
  <div class="p-3 bg-white rounded-4 border shadow-sm d-flex align-items-center justify-content-between flex-wrap gap-2 sticky-bottom" style="bottom: 16px; z-index: 100;">
    <div class="small text-muted d-none d-md-block">
      <i class="bi bi-shield-check text-success me-1"></i> Changes will immediately take effect on your live storefront.
    </div>
    <button type="submit" class="btn btn-hiq-primary px-5 py-2 fw-bold shadow-sm ms-auto">
      <i class="bi bi-check2-circle me-1"></i> Save All Settings
    </button>
  </div>
</form>

<script>
document.addEventListener('DOMContentLoaded', function() {
  function activateHashTab() {
    if (window.location.hash) {
      const targetTabBtn = document.querySelector(`button[data-bs-target="${window.location.hash}"]`);
      if (targetTabBtn) {
        const tab = new bootstrap.Tab(targetTabBtn);
        tab.show();
      }
    }
  }
  activateHashTab();
  window.addEventListener('hashchange', activateHashTab);

  document.querySelectorAll('[data-toggle-secret]').forEach(function(btn) {
    btn.addEventListener('click', function() {
      const input = document.getElementById(this.getAttribute('data-toggle-secret'));
      if (!input) return;
      const isPassword = input.type === 'password';
      input.type = isPassword ? 'text' : 'password';
      const icon = this.querySelector('i');
      if (icon) {
        icon.classList.toggle('bi-eye', !isPassword);
        icon.classList.toggle('bi-eye-slash', isPassword);
      }
    });
  });
});
</script>
