<?php
declare(strict_types=1);

use App\Core\View;

/** @var string $policyTitle */
/** @var string $effectiveDate */
/** @var string $activePolicy */
/** @var array $breadcrumbs */
?>
<div class="hiq-policy-progress" id="hiqPolicyProgress" aria-hidden="true"></div>

<section class="hiq-policy-hero">
  <div class="container">
    <div class="hiq-policy-hero-inner mx-auto">
      <div class="hiq-policy-breadcrumbs">
        <?= View::component('breadcrumbs', ['items' => $breadcrumbs]) ?>
      </div>

      <div class="hiq-policy-hero-content">
        <span class="hiq-policy-badge">
          <i class="bi bi-shield-check"></i> HOMEIQ
        </span>
        <h1 class="hiq-policy-title"><?= e($policyTitle) ?></h1>
        <p class="hiq-policy-effective">
          <i class="bi bi-calendar3"></i> <?= e($effectiveDate) ?>
        </p>
      </div>

      <nav class="hiq-policy-switcher" aria-label="Policies">
        <a href="<?= url('terms-and-conditions') ?>" class="hiq-policy-tab <?= $activePolicy === 'terms' ? 'is-active' : '' ?>">
          <i class="bi bi-file-text"></i> Terms &amp; Conditions
        </a>
        <a href="<?= url('shipping-and-delivery-policy') ?>" class="hiq-policy-tab <?= $activePolicy === 'shipping' ? 'is-active' : '' ?>">
          <i class="bi bi-truck"></i> Shipping &amp; Delivery Policy
        </a>
        <a href="<?= url('return-and-replacement-policy') ?>" class="hiq-policy-tab <?= $activePolicy === 'returns' ? 'is-active' : '' ?>">
          <i class="bi bi-arrow-repeat"></i> Return &amp; Replacement Policy
        </a>
      </nav>
    </div>
  </div>
</section>
