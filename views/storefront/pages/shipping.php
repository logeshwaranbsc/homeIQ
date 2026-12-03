<?php
declare(strict_types=1);

use App\Core\View;

$breadcrumbs = [
    ['label' => 'Shipping & Delivery Policy', 'url' => null]
];

$sections = [
    ['id' => 'section-1', 'num' => '01', 'label' => '1. Order Processing'],
    ['id' => 'section-2', 'num' => '02', 'label' => '2. Shipping Coverage'],
    ['id' => 'section-3', 'num' => '03', 'label' => '3. Shipping Charges'],
    ['id' => 'section-4', 'num' => '04', 'label' => '4. Order Tracking'],
    ['id' => 'section-5', 'num' => '05', 'label' => '5. Delivery Guidelines'],
    ['id' => 'section-6', 'num' => '06', 'label' => '6. Delivery Timelines'],
    ['id' => 'section-7', 'num' => '07', 'label' => '7. Delayed Deliveries'],
    ['id' => 'section-8', 'num' => '08', 'label' => '8. Undelivered or Returned Orders'],
    ['id' => 'section-9', 'num' => '09', 'label' => '9. Damaged or Missing Items'],
    ['id' => 'section-10', 'num' => '10', 'label' => '10. Installation & Delivery'],
    ['id' => 'section-11', 'num' => '11', 'label' => '11. Contact Us'],
];
?>
<?= View::component('policy_hero', [
    'policyTitle' => 'SHIPPING & DELIVERY POLICY',
    'effectiveDate' => 'Effective Date: December 2026',
    'activePolicy' => 'shipping',
    'breadcrumbs' => $breadcrumbs,
]) ?>

<div class="hiq-policy-page py-4 py-md-5">
  <div class="container">
    <div class="hiq-policy-shell mx-auto">
      <div class="row g-4 align-items-start">
        <div class="col-lg-4">
          <nav class="hiq-policy-toc" aria-label="Shipping &amp; Delivery Policy sections">
            <ul class="hiq-policy-toc-list">
              <?php foreach ($sections as $i => $sec): ?>
                <li>
                  <a href="#<?= e($sec['id']) ?>" class="<?= $i === 0 ? 'is-active' : '' ?>">
                    <span class="hiq-toc-num"><?= e($sec['num']) ?></span>
                    <span><?= e(preg_replace('/^\d+\.\s*/', '', $sec['label'])) ?></span>
                  </a>
                </li>
              <?php endforeach; ?>
            </ul>
          </nav>
        </div>

        <div class="col-lg-8">
          <div class="hiq-policy-sections">
            <div class="hiq-policy-intro-card">
              <p class="mb-0">At <strong>HOMEIQ</strong>, we are committed to delivering your orders safely and on time. This Shipping &amp; Delivery Policy explains our order processing, shipping methods, delivery timelines and other important information.</p>
            </div>

            <section id="section-1" class="hiq-policy-section">
              <h2><span class="hiq-sec-num">01</span> 1. Order Processing</h2>
              <ul class="hiq-policy-list mb-0">
                <li>Orders are generally processed within <strong>1–2 business days</strong> after successful payment confirmation.</li>
                <li>Orders placed on Sundays or public holidays will be processed on the next business day.</li>
                <li>Certain products, customised orders or special-order items may require additional processing time.</li>
                <li>Once your order is dispatched, you will receive a shipping confirmation along with tracking details via email or SMS, wherever applicable.</li>
                <li>Orders will be processed subject to product availability and successful order verification.</li>
              </ul>
            </section>

            <section id="section-2" class="hiq-policy-section">
              <h2><span class="hiq-sec-num">02</span> 2. Shipping Coverage</h2>
              <ul class="hiq-policy-list mb-0">
                <li>HOMEIQ currently provides delivery services to most locations across India through trusted courier and logistics partners.</li>
                <li>Delivery availability depends on the serviceability of the customer's location.</li>
                <li>Certain remote locations may require additional delivery time.</li>
                <li>If your location is not serviceable, our customer support team will contact you to discuss alternative delivery options.</li>
                <li>For bulk orders, gate automation products or special shipments, delivery arrangements may be coordinated separately.</li>
              </ul>
            </section>

            <section id="section-3" class="hiq-policy-section">
              <h2><span class="hiq-sec-num">03</span> 3. Shipping Charges</h2>
              <ul class="hiq-policy-list mb-0">
                <li>Shipping charges, wherever applicable, will be calculated at checkout based on the delivery location, product weight and dimensions.</li>
                <li>Additional transportation charges may apply for bulky products or special delivery requirements.</li>
                <li>Free shipping may be offered on selected products or during promotional campaigns.</li>
                <li>Any applicable additional shipping charges will be communicated to the customer before dispatch.</li>
              </ul>
            </section>

            <section id="section-4" class="hiq-policy-section">
              <h2><span class="hiq-sec-num">04</span> 4. Order Tracking</h2>
              <ul class="hiq-policy-list mb-0">
                <li>After your order has been dispatched, you will receive a tracking number or shipment reference, wherever supported by the courier partner.</li>
                <li>Customers can use the tracking details to monitor shipment progress.</li>
                <li>If tracking information is unavailable or delayed, customers may contact HOMEIQ customer support for assistance.</li>
              </ul>
            </section>

            <section id="section-5" class="hiq-policy-section">
              <h2><span class="hiq-sec-num">05</span> 5. Delivery Guidelines</h2>
              <ul class="hiq-policy-list mb-0">
                <li>Customers must provide accurate shipping addresses and contact information during checkout.</li>
                <li>Someone should be available at the delivery address to receive the package.</li>
                <li>Customers are advised to inspect the outer packaging upon delivery.</li>
                <li>If the package appears visibly damaged, please take photographs and inform HOMEIQ customer support immediately.</li>
                <li>Customers should verify the products and accessories received against the order details.</li>
              </ul>
            </section>

            <section id="section-6" class="hiq-policy-section">
              <h2><span class="hiq-sec-num">06</span> 6. Delivery Timelines</h2>
              <ul class="hiq-policy-list mb-0">
                <li>Delivery timelines may vary depending on the destination, courier service and product availability.</li>
                <li>Standard delivery timelines will be communicated during checkout or order confirmation, wherever available.</li>
                <li>Remote locations may require additional delivery time.</li>
                <li>Gate automation motors, bulky products and special-order items may require additional handling and transportation time.</li>
                <li>Installation timelines, if applicable, will be coordinated separately with the customer.</li>
              </ul>
            </section>

            <section id="section-7" class="hiq-policy-section">
              <h2><span class="hiq-sec-num">07</span> 7. Delayed Deliveries</h2>
              <ul class="hiq-policy-list mb-0">
                <li>While we make every effort to deliver orders within the estimated timeframe, delays may occasionally occur due to:</li>
                <li>Public holidays &bull; natural disasters or severe weather conditions &bull; transportation disruptions &bull; remote delivery locations &bull; courier service delays &bull; or unforeseen operational or logistical circumstances.</li>
                <li>HOMEIQ will make reasonable efforts to keep customers informed about significant delivery delays and assist with shipment-related enquiries.</li>
              </ul>
            </section>

            <section id="section-8" class="hiq-policy-section">
              <h2><span class="hiq-sec-num">08</span> 8. Undelivered or Returned Orders</h2>
              <ul class="hiq-policy-list mb-0">
                <li>Orders returned to HOMEIQ due to incorrect addresses, failed delivery attempts or customer unavailability may require additional shipping charges for re-dispatch.</li>
                <li>Customers may be contacted to confirm their delivery details.</li>
                <li>Re-dispatch will be arranged after resolving the delivery issue.</li>
                <li>Any applicable additional charges will be communicated before re-dispatch.</li>
                <li>Refunds, where applicable, will be handled according to our cancellation and refund terms.</li>
              </ul>
            </section>

            <section id="section-9" class="hiq-policy-section">
              <h2><span class="hiq-sec-num">09</span> 9. Damaged or Missing Items</h2>
              <ul class="hiq-policy-list mb-0">
                <li>If you receive a damaged package or find any items or accessories missing from your order:</li>
                <li>Notify HOMEIQ within <strong>48 hours of delivery</strong>.</li>
                <li>Do not install or operate visibly damaged products.</li>
                <li>Provide clear photographs or videos of the package, product and missing components, where applicable.</li>
                <li>Share your order number and invoice details.</li>
                <li>Our team will review the issue and arrange an appropriate resolution under our <a href="<?= url('return-and-replacement-policy') ?>" class="hiq-policy-inline-link">Return &amp; Replacement Policy</a> and applicable consumer protection laws.</li>
              </ul>
            </section>

            <section id="section-10" class="hiq-policy-section">
              <h2><span class="hiq-sec-num">10</span> 10. Installation &amp; Delivery</h2>
              <ul class="hiq-policy-list mb-0">
                <li>Certain HOMEIQ products, including gate automation motors, smart locks, touch switches and home automation devices, may require professional installation.</li>
                <li>Product delivery and installation are separate services unless specifically mentioned in the order.</li>
                <li>Installation charges, where applicable, will be communicated separately.</li>
                <li>Installation appointments will be coordinated based on technician availability and customer location.</li>
                <li>Product delivery does not automatically confirm completion of installation.</li>
                <li>Customers are advised to retain the product packaging until installation and initial product inspection are completed.</li>
              </ul>
            </section>

            <section id="section-11" class="hiq-policy-section">
              <h2><span class="hiq-sec-num">11</span> 11. Contact Us</h2>
              <ul class="hiq-policy-list">
                <li>For shipping, delivery, tracking or order-related assistance, please contact us:</li>
              </ul>

              <div class="hiq-policy-contact-grid">
                <div class="hiq-policy-info-box">
                  <div class="hiq-info-icon"><i class="bi bi-headset"></i></div>
                  <p><strong>Brand:</strong> HOMEIQ</p>
                  <p><strong>Business Name:</strong> Net in Communication</p>
                  <p><strong>Website:</strong> <a href="https://www.homeiq.in" target="_blank" rel="noopener">https://www.homeiq.in</a></p>
                  <p><strong>Email:</strong> <a href="mailto:contact@homeiq.in">contact@homeiq.in</a></p>
                  <p><strong>Customer Support:</strong> <a href="tel:9944027271">99440 27271</a></p>
                  <p class="mb-0"><strong>Support Portal:</strong> <a href="https://support.homeiq.in" target="_blank" rel="noopener">https://support.homeiq.in</a></p>
                </div>

                <div class="hiq-policy-info-box">
                  <div class="hiq-info-icon"><i class="bi bi-geo-alt"></i></div>
                  <h3>Registered Business Address</h3>
                  <address class="mb-0">
                    Net in Communication<br>
                    A2, Cheran Nagar, GN Mills,<br>
                    Coimbatore – 641029,<br>
                    Tamil Nadu, India.
                  </address>
                </div>
              </div>

              <div class="hiq-policy-info-box hiq-policy-grievance mt-3">
                <div class="hiq-info-icon"><i class="bi bi-person-badge"></i></div>
                <h3>Grievance Officer Details</h3>
                <p><strong>Grievance Officer:</strong> Vijay M</p>
                <p><strong>Contact Number:</strong> <a href="tel:9344908626">93449 08626</a></p>
                <p class="mb-2"><strong>Email:</strong> <a href="mailto:contact@homeiq.in">contact@homeiq.in</a></p>
                <ul class="hiq-policy-list mb-0">
                  <li>We aim to acknowledge customer grievances within 48 hours and resolve them within the applicable statutory timeline.</li>
                </ul>
              </div>
            </section>

            <footer class="hiq-policy-tagline">
              HOMEIQ – Smart Living. Simplified.
            </footer>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?= View::component('policy_scripts') ?>
