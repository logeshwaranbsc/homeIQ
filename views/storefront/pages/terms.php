<?php
declare(strict_types=1);

use App\Core\View;

$breadcrumbs = [
    ['label' => 'Terms & Conditions', 'url' => null]
];

$sections = [
    ['id' => 'section-1', 'num' => '01', 'label' => '1. Products & Specifications'],
    ['id' => 'section-2', 'num' => '02', 'label' => '2. Orders & Payments'],
    ['id' => 'section-3', 'num' => '03', 'label' => '3. Shipping & Delivery'],
    ['id' => 'section-4', 'num' => '04', 'label' => '4. Returns & Replacements'],
    ['id' => 'section-5', 'num' => '05', 'label' => '5. Warranty'],
    ['id' => 'section-6', 'num' => '06', 'label' => '6. Installation & Technical Services'],
    ['id' => 'section-7', 'num' => '07', 'label' => '7. Product Compatibility & Technical Requirements'],
    ['id' => 'section-8', 'num' => '08', 'label' => '8. Intellectual Property'],
    ['id' => 'section-9', 'num' => '09', 'label' => '9. Website Usage'],
    ['id' => 'section-10', 'num' => '10', 'label' => '10. Limitation of Liability'],
    ['id' => 'section-11', 'num' => '11', 'label' => '11. Privacy & Customer Information'],
    ['id' => 'section-12', 'num' => '12', 'label' => '12. Changes to Terms & Conditions'],
    ['id' => 'section-13', 'num' => '13', 'label' => '13. Governing Law & Jurisdiction'],
    ['id' => 'section-14', 'num' => '14', 'label' => '14. Contact Information'],
];
?>
<?= View::component('policy_hero', [
    'policyTitle' => 'TERMS & CONDITIONS',
    'effectiveDate' => 'Effective Date: December 2026',
    'activePolicy' => 'terms',
    'breadcrumbs' => $breadcrumbs,
]) ?>

<div class="hiq-policy-page py-4 py-md-5">
  <div class="container">
    <div class="hiq-policy-shell mx-auto">
      <div class="row g-4 align-items-start">
        <div class="col-lg-4">
          <nav class="hiq-policy-toc" aria-label="Terms &amp; Conditions sections">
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
              <p>Welcome to <strong>HOMEIQ</strong>. These Terms &amp; Conditions govern your access to and use of our website, products and services. By accessing our website or placing an order, you agree to comply with the terms mentioned below.</p>
              <p class="mb-0">Please read these terms carefully before making a purchase.</p>
            </div>

            <section id="section-1" class="hiq-policy-section">
              <h2><span class="hiq-sec-num">01</span> 1. Products &amp; Specifications</h2>
              <p>We make every effort to ensure that product descriptions, images, specifications, features and prices displayed on our website are accurate and up to date.</p>
              <ul class="hiq-policy-list">
                <li>Product specifications, designs and features may change based on manufacturer updates or product improvements.</li>
                <li>Actual product appearance may vary slightly from website images.</li>
                <li>Certain products may require additional accessories, compatible devices or technical configurations.</li>
                <li>Customers are responsible for checking product compatibility before purchase.</li>
                <li>If you are unsure about product specifications or compatibility, please contact HOMEIQ before placing your order.</li>
              </ul>
              <p class="mb-0">HOMEIQ reserves the right to update product information whenever necessary.</p>
            </section>

            <section id="section-2" class="hiq-policy-section">
              <h2><span class="hiq-sec-num">02</span> 2. Orders &amp; Payments</h2>
              <ul class="hiq-policy-list">
                <li>Orders are confirmed after successful payment or order verification.</li>
                <li>Customers must provide accurate contact, billing and delivery information while placing an order.</li>
                <li>We reserve the right to cancel or refuse an order in cases of product unavailability, incorrect pricing, incorrect customer information or suspected fraudulent activity, subject to applicable laws.</li>
                <li>If an order is cancelled after payment, the applicable amount will be refunded through the original payment method or another mutually agreed method, as applicable.</li>
                <li>Any additional charges, including installation, transportation or other services, will be communicated wherever applicable.</li>
              </ul>
              <p class="mb-0">For customised or special-order products, cancellation conditions communicated at the time of purchase will apply, subject to applicable consumer protection laws.</p>
            </section>

            <section id="section-3" class="hiq-policy-section">
              <h2><span class="hiq-sec-num">03</span> 3. Shipping &amp; Delivery</h2>
              <ul class="hiq-policy-list">
                <li>Orders will be dispatched within the processing time mentioned in our Shipping &amp; Delivery Policy.</li>
                <li>Delivery timelines may vary depending on the delivery location, courier service, weather conditions, public holidays and other circumstances beyond our control.</li>
                <li>Customers must provide a complete and accurate delivery address and contact number.</li>
                <li>HOMEIQ is not responsible for delivery delays caused by incorrect customer information or circumstances beyond reasonable control.</li>
                <li>Customers are advised to inspect packages upon delivery and report any visible transit damage promptly.</li>
              </ul>
              <p class="mb-0">For additional information, please refer to our <a href="<?= url('shipping-and-delivery-policy') ?>" class="hiq-policy-inline-link">Shipping &amp; Delivery Policy</a>.</p>
            </section>

            <section id="section-4" class="hiq-policy-section">
              <h2><span class="hiq-sec-num">04</span> 4. Returns &amp; Replacements</h2>
              <p>All returns and replacements are subject to our <strong>Return &amp; Replacement Policy</strong>.</p>
              <ul class="hiq-policy-list">
                <li>Customers must report eligible issues within the specified reporting period.</li>
                <li>Products must be made available for inspection when requested.</li>
                <li>Products damaged due to improper installation, misuse, incorrect wiring, water exposure or unauthorised modifications may not qualify for free replacement.</li>
                <li>Manufacturing defects and incorrect product deliveries will be handled according to our applicable policies and consumer protection laws.</li>
              </ul>
              <p class="mb-0">Please review our <a href="<?= url('return-and-replacement-policy') ?>" class="hiq-policy-inline-link">Return &amp; Replacement Policy</a> before placing an order.</p>
            </section>

            <section id="section-5" class="hiq-policy-section">
              <h2><span class="hiq-sec-num">05</span> 5. Warranty</h2>
              <p>Warranty coverage depends on the product category and the specific warranty terms provided at the time of purchase.</p>
              <ul class="hiq-policy-list">
                <li>Warranty details will be mentioned on the product page, invoice or applicable warranty documentation.</li>
                <li>Warranty coverage may include repair, replacement or service support, depending on the product and applicable warranty conditions.</li>
                <li>Warranty generally does not cover damage caused by improper installation, incorrect voltage, electrical faults, physical damage, water damage, misuse or unauthorised repairs.</li>
                <li>Warranty claims may require product inspection and verification by our technical team.</li>
                <li>Customers must provide the original invoice or valid proof of purchase when submitting a warranty claim.</li>
              </ul>
              <p class="mb-0">Please refer to the respective Product Warranty Policy for complete details.</p>
            </section>

            <section id="section-6" class="hiq-policy-section">
              <h2><span class="hiq-sec-num">06</span> 6. Installation &amp; Technical Services</h2>
              <p>Certain HOMEIQ products, including gate automation motors, smart locks, touch switches and home automation devices, may require professional installation.</p>
              <ul class="hiq-policy-list">
                <li>Unless specifically mentioned, installation charges are not included in the product purchase price.</li>
                <li>Installation services, where available, may be provided separately at applicable charges.</li>
                <li>Customers should ensure that the installation location has the necessary electrical connections, wiring and infrastructure.</li>
                <li>Products should be installed according to the recommended technical specifications and safety instructions.</li>
                <li>Improper installation or unauthorised modifications may affect product performance and warranty eligibility.</li>
                <li>HOMEIQ will not be responsible for damage resulting from installation performed by unauthorised persons or failure to follow the recommended installation procedures, subject to applicable law.</li>
              </ul>
              <p class="mb-0">For installation assistance, customers may contact our support team.</p>
            </section>

            <section id="section-7" class="hiq-policy-section">
              <h2><span class="hiq-sec-num">07</span> 7. Product Compatibility &amp; Technical Requirements</h2>
              <ul class="hiq-policy-list mb-0">
                <li>Customers should verify compatibility with their existing gates, electrical systems, locks, switches, networks and other connected devices before purchasing.</li>
                <li>Certain smart products may require Wi-Fi, ZigBee hubs, compatible smartphones or specific operating conditions.</li>
                <li>Product performance may depend on internet connectivity, network stability, electrical supply and the customer's existing infrastructure.</li>
                <li>HOMEIQ recommends consulting our technical team before purchasing products where compatibility is uncertain.</li>
              </ul>
            </section>

            <section id="section-8" class="hiq-policy-section">
              <h2><span class="hiq-sec-num">08</span> 8. Intellectual Property</h2>
              <p>All content available on the HOMEIQ website, including text, product descriptions, photographs, logos, graphics, designs, videos and other materials, belongs to or is licensed to <strong>Net in Communication / HOMEIQ</strong>.</p>
              <p>No content may be copied, reproduced, distributed, modified or commercially used without prior written permission.</p>
              <p class="mb-0">Unauthorised use of our brand name, logo or website content may result in appropriate legal action.</p>
            </section>

            <section id="section-9" class="hiq-policy-section">
              <h2><span class="hiq-sec-num">09</span> 9. Website Usage</h2>
              <p>By using our website, you agree:</p>
              <ul class="hiq-policy-list">
                <li>Not to provide false, misleading or inaccurate information.</li>
                <li>Not to misuse the website for unlawful purposes.</li>
                <li>Not to attempt unauthorised access to our website, servers or systems.</li>
                <li>Not to interfere with website functionality or security.</li>
                <li>Not to upload malicious software or harmful content.</li>
                <li>To use the website only for lawful purposes.</li>
              </ul>
              <p class="mb-0">HOMEIQ reserves the right to restrict access to users who violate these conditions, subject to applicable law.</p>
            </section>

            <section id="section-10" class="hiq-policy-section">
              <h2><span class="hiq-sec-num">10</span> 10. Limitation of Liability</h2>
              <p>HOMEIQ makes reasonable efforts to ensure that products and services meet the descriptions and specifications provided.</p>
              <ul class="hiq-policy-list">
                <li>Product performance may depend on installation conditions, electrical supply, internet connectivity and other external factors.</li>
                <li>HOMEIQ shall not be responsible for indirect or consequential losses arising from circumstances beyond its reasonable control, to the extent permitted by applicable law.</li>
                <li>Any liability relating to defective products, deficient services or other consumer rights will be governed by applicable Indian laws.</li>
              </ul>
              <p class="mb-0">Nothing in these Terms &amp; Conditions shall exclude or restrict any statutory rights available to customers.</p>
            </section>

            <section id="section-11" class="hiq-policy-section">
              <h2><span class="hiq-sec-num">11</span> 11. Privacy &amp; Customer Information</h2>
              <p>Customer information collected through our website or during order processing will be handled in accordance with our Privacy Policy and applicable data protection laws.</p>
              <p class="mb-0">Customers are advised to review our <a href="<?= url('privacy-policy') ?>" class="hiq-policy-inline-link">Privacy Policy</a> to understand how their personal information is collected, used and protected.</p>
            </section>

            <section id="section-12" class="hiq-policy-section">
              <h2><span class="hiq-sec-num">12</span> 12. Changes to Terms &amp; Conditions</h2>
              <p>HOMEIQ reserves the right to revise or update these Terms &amp; Conditions whenever necessary.</p>
              <p>Updated terms will be published on this website with the revised effective date. Customers are encouraged to review this page periodically.</p>
              <p class="mb-0">Changes will not override rights or obligations that cannot lawfully be modified under applicable law.</p>
            </section>

            <section id="section-13" class="hiq-policy-section">
              <h2><span class="hiq-sec-num">13</span> 13. Governing Law &amp; Jurisdiction</h2>
              <p>These Terms &amp; Conditions shall be governed by the laws of India.</p>
              <p>Any disputes arising in connection with purchases, products or services shall be addressed in accordance with applicable Indian laws and the jurisdiction of competent courts and consumer dispute redressal authorities.</p>
              <p class="mb-0">Nothing in this clause shall restrict a consumer's right to approach an appropriate consumer commission or other competent authority under applicable law.</p>
            </section>

            <section id="section-14" class="hiq-policy-section">
              <h2><span class="hiq-sec-num">14</span> 14. Contact Information</h2>
              <p>For product enquiries, order assistance, technical support or questions regarding these Terms &amp; Conditions, please contact us:</p>

              <div class="hiq-policy-contact-grid">
                <div class="hiq-policy-info-box">
                  <div class="hiq-info-icon"><i class="bi bi-headset"></i></div>
                  <p><strong>Brand:</strong> HOMEIQ</p>
                  <p><strong>Business Name:</strong> Net in Communication</p>
                  <p><strong>Website:</strong> <a href="https://www.homeiq.in" target="_blank" rel="noopener">www.homeiq.in</a></p>
                  <p><strong>Email:</strong> <a href="mailto:contact@homeiq.in">contact@homeiq.in</a></p>
                  <p><strong>Customer Support:</strong> <a href="tel:9944027271">99440 27271</a></p>
                  <p class="mb-0"><strong>Support Portal:</strong> <a href="https://support.homeiq.in" target="_blank" rel="noopener">support.homeiq.in</a></p>
                </div>

                <div class="hiq-policy-info-box">
                  <div class="hiq-info-icon"><i class="bi bi-geo-alt"></i></div>
                  <h3>Registered Business Address</h3>
                  <address class="mb-0">
                    <strong>Net in Communication</strong><br>
                    A2, Xheran Nagar, GN Mills,<br>
                    Coimbatore – 641029, Tamil Nadu, India.
                  </address>
                </div>
              </div>

              <div class="hiq-policy-info-box hiq-policy-grievance mt-3">
                <div class="hiq-info-icon"><i class="bi bi-person-badge"></i></div>
                <h3>Grievance Officer Details</h3>
                <p><strong>Grievance Officer:</strong> Vijay M</p>
                <p><strong>Contact Number:</strong> <a href="tel:9344908626">93449 08626</a></p>
                <p class="mb-2"><strong>Email:</strong> <a href="mailto:contact@homeiq.in">contact@homeiq.in</a></p>
                <p class="mb-0">We aim to acknowledge customer grievances within 48 hours and resolve them within the applicable statutory timeline.</p>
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
