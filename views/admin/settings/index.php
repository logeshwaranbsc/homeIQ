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

            <div class="row g-3 mb-3">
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

            <div class="form-check form-switch pt-2">
              <input class="form-check-input" type="checkbox" name="enable_cod" value="1" id="enableCodCheck" <?= !empty($settings['enable_cod']) ? 'checked' : '' ?>>
              <label class="form-check-label fw-bold" for="enableCodCheck">Enable Cash on Delivery (COD)</label>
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
});
</script>
