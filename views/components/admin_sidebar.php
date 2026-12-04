<?php
declare(strict_types=1);

use App\Core\Request;

$req = new Request();
$currentPath = $req->getPath();
$admin = auth_admin();
$role = $admin['role'] ?? 'Super Admin';

if (!function_exists('isActiveAdmin')) {
    function isActiveAdmin(string $path, string $currentPath): string {
        return str_starts_with($currentPath, $path) ? 'active' : '';
    }
}
?>
<aside class="admin-sidebar">
  <div class="sidebar-header">
    <a href="<?= url('admin/dashboard') ?>" class="sidebar-brand">
      <i class="bi bi-shield-lock-fill brand-icon me-2"></i>HOMEIQ
    </a>
    <span class="sidebar-badge"><?= e($role) ?></span>
  </div>

  <ul class="sidebar-menu">
    <li class="sidebar-heading">Operations</li>
    <li>
      <a href="<?= url('admin/dashboard') ?>" class="sidebar-link <?= ($currentPath === '/admin/dashboard' || $currentPath === '/admin') ? 'active' : '' ?>">
        <i class="bi bi-speedometer2"></i> Dashboard
      </a>
    </li>
    <li>
      <a href="<?= url('admin/orders') ?>" class="sidebar-link <?= isActiveAdmin('/admin/orders', $currentPath) ?>">
        <i class="bi bi-receipt"></i> Orders
      </a>
    </li>
    <li>
      <a href="<?= url('admin/leads') ?>" class="sidebar-link <?= isActiveAdmin('/admin/leads', $currentPath) ?>">
        <i class="bi bi-chat-square-quote"></i> Leads & Inquiries
        <?php
          try {
              $unreadLeadsCount = (new \App\Repositories\ContactMessageRepository())->getUnreadCount();
              if ($unreadLeadsCount > 0):
        ?>
          <span class="badge bg-danger rounded-pill ms-auto" style="font-size: 0.7rem; padding: 2px 7px;"><?= $unreadLeadsCount ?></span>
        <?php 
              endif;
          } catch (\Throwable $e) {}
        ?>
      </a>
    </li>
    <li>
      <a href="<?= url('admin/warranty-registrations') ?>" class="sidebar-link <?= isActiveAdmin('/admin/warranty-registrations', $currentPath) ?>">
        <i class="bi bi-shield-check"></i> Warranty Registrations
        <?php
          try {
              $pendingWarrantyCount = (new \App\Repositories\WarrantyRegistrationRepository())->getPendingCount();
              if ($pendingWarrantyCount > 0):
        ?>
          <span class="badge bg-warning text-dark rounded-pill ms-auto fw-bold" style="font-size: 0.7rem; padding: 2px 7px;"><?= $pendingWarrantyCount ?></span>
        <?php 
              endif;
          } catch (\Throwable $e) {}
        ?>
      </a>
    </li>
    <li>
      <a href="<?= url('admin/callback-enquiries') ?>" class="sidebar-link <?= isActiveAdmin('/admin/callback-enquiries', $currentPath) ?>">
        <i class="bi bi-telephone-inbound"></i> Callback Enquiries
        <?php
          try {
              $newCallbackCount = (new \App\Repositories\CallbackLeadRepository())->getNewCount();
              if ($newCallbackCount > 0):
        ?>
          <span class="badge bg-primary rounded-pill ms-auto fw-bold" style="font-size: 0.7rem; padding: 2px 7px;"><?= $newCallbackCount ?></span>
        <?php 
              endif;
          } catch (\Throwable $e) {}
        ?>
      </a>
    </li>
    <li>
      <a href="<?= url('admin/products') ?>" class="sidebar-link <?= isActiveAdmin('/admin/products', $currentPath) ?>">
        <i class="bi bi-box-seam"></i> Products
      </a>
    </li>
    <li>
      <a href="<?= url('admin/categories') ?>" class="sidebar-link <?= isActiveAdmin('/admin/categories', $currentPath) ?>">
        <i class="bi bi-grid"></i> Categories
      </a>
    </li>
    <li>
      <a href="<?= url('admin/inventory') ?>" class="sidebar-link <?= isActiveAdmin('/admin/inventory', $currentPath) ?>">
        <i class="bi bi-boxes"></i> Inventory
      </a>
    </li>

    <li class="sidebar-heading">Marketing & Content</li>
    <li>
      <a href="<?= url('admin/banners') ?>" class="sidebar-link <?= isActiveAdmin('/admin/banners', $currentPath) ?>">
        <i class="bi bi-images"></i> Hero Banners
      </a>
    </li>
    <li>
      <a href="<?= url('admin/coupons') ?>" class="sidebar-link <?= isActiveAdmin('/admin/coupons', $currentPath) ?>">
        <i class="bi bi-ticket-perforated"></i> Coupons
      </a>
    </li>
    <li>
      <a href="<?= url('admin/reviews') ?>" class="sidebar-link <?= isActiveAdmin('/admin/reviews', $currentPath) ?>">
        <i class="bi bi-star"></i> Reviews
      </a>
    </li>
    <li>
      <a href="<?= url('admin/video-testimonials') ?>" class="sidebar-link <?= isActiveAdmin('/admin/video-testimonials', $currentPath) ?>">
        <i class="bi bi-camera-video"></i> Video Testimonials
      </a>
    </li>
    <li>
      <a href="<?= url('admin/customers') ?>" class="sidebar-link <?= isActiveAdmin('/admin/customers', $currentPath) ?>">
        <i class="bi bi-people"></i> Customers
      </a>
    </li>
    <li>
      <a href="<?= url('admin/chatbot') ?>" class="sidebar-link <?= isActiveAdmin('/admin/chatbot', $currentPath) ?>">
        <i class="bi bi-robot"></i> Chatbot Knowledge
      </a>
    </li>

    <li class="sidebar-heading">Analytics & Config</li>
    <li>
      <a href="<?= url('admin/reports') ?>" class="sidebar-link <?= isActiveAdmin('/admin/reports', $currentPath) ?>">
        <i class="bi bi-bar-chart"></i> Reports & CSV
      </a>
    </li>
    <li>
      <a href="<?= url('admin/seo') ?>" class="sidebar-link <?= isActiveAdmin('/admin/seo', $currentPath) ?>">
        <i class="bi bi-globe"></i> SEO & Sitemap
      </a>
    </li>
    <?php if ($role === 'Super Admin'): ?>
    <li>
      <a href="<?= url('admin/staff') ?>" class="sidebar-link <?= isActiveAdmin('/admin/staff', $currentPath) ?>">
        <i class="bi bi-person-badge"></i> Staff Management
      </a>
    </li>
    <?php endif; ?>
    <li>
      <a href="<?= url('admin/settings') ?>" class="sidebar-link <?= isActiveAdmin('/admin/settings', $currentPath) ?>">
        <i class="bi bi-gear"></i> Store Settings
      </a>
    </li>
  </ul>

  <div class="sidebar-footer">
    <div class="d-flex align-items-center gap-2">
      <i class="bi bi-person-circle text-info fs-5"></i>
      <div class="lh-1">
        <div class="text-light small fw-bold"><?= e($admin['name'] ?? 'Admin') ?></div>
        <div class="text-secondary" style="font-size: 0.7rem;"><?= e($admin['username'] ?? '') ?></div>
      </div>
    </div>
    <a href="<?= url('admin/logout') ?>" class="text-secondary" title="Sign Out">
      <i class="bi bi-box-arrow-right fs-5"></i>
    </a>
  </div>
</aside>
<script>
(function () {
  var menu = document.querySelector('.admin-sidebar .sidebar-menu');
  if (!menu) return;

  var saved = sessionStorage.getItem('hiq_admin_sidebar_scroll');
  if (saved !== null) {
    menu.scrollTop = parseInt(saved, 10) || 0;
  }

  var active = menu.querySelector('.sidebar-link.active');
  if (active) {
    var menuRect = menu.getBoundingClientRect();
    var linkRect = active.getBoundingClientRect();
    if (linkRect.top < menuRect.top || linkRect.bottom > menuRect.bottom) {
      active.scrollIntoView({ block: 'center', behavior: 'auto' });
    }
  }

  menu.addEventListener('click', function (e) {
    if (e.target.closest('.sidebar-link')) {
      sessionStorage.setItem('hiq_admin_sidebar_scroll', String(menu.scrollTop));
    }
  });
})();
</script>
