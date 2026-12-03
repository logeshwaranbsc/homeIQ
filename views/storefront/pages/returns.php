<?php
declare(strict_types=1);

use App\Core\View;

$breadcrumbs = [
    ['label' => 'Return & Replacement Policy', 'url' => null]
];

$sections = [
    ['id' => 'section-1', 'num' => '01', 'label' => '1. Eligibility for Return or Replacement'],
    ['id' => 'section-2', 'num' => '02', 'label' => '2. Conditions for Approval'],
    ['id' => 'section-3', 'num' => '03', 'label' => '3. Non-Returnable Situations'],
    ['id' => 'section-4', 'num' => '04', 'label' => '4. Products Requiring Installation'],
    ['id' => 'section-5', 'num' => '05', 'label' => '5. Replacement Request Process'],
    ['id' => 'section-6', 'num' => '06', 'label' => '6. Return Shipping'],
    ['id' => 'section-7', 'num' => '07', 'label' => '7. Inspection and Approval'],
    ['id' => 'section-8', 'num' => '08', 'label' => '8. Products Damaged During Transit'],
    ['id' => 'section-9', 'num' => '09', 'label' => '9. Order Cancellation'],
    ['id' => 'section-10', 'num' => '10', 'label' => '10. Warranty and Replacement'],
    ['id' => 'section-11', 'num' => '11', 'label' => '11. Refund Processing'],
    ['id' => 'section-12', 'num' => '12', 'label' => '12. Right to Reject Requests'],
    ['id' => 'section-13', 'num' => '13', 'label' => '13. Customer Support & Grievance Redressal'],
];
?>
<?= View::component('policy_hero', [
    'policyTitle' => 'RETURN & REPLACEMENT POLICY',
    'effectiveDate' => 'Effective Date: December 2026',
    'activePolicy' => 'returns',
    'breadcrumbs' => $breadcrumbs,
]) ?>

<div class="hiq-policy-page py-4 py-md-5">
  <div class="container">
    <div class="hiq-policy-shell mx-auto">
      <div class="row g-4 align-items-start">
        <div class="col-lg-4">
          <nav class="hiq-policy-toc" aria-label="Return &amp; Replacement Policy sections">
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
              <p>At <strong>HOMEIQ</strong>, customer satisfaction and product reliability are important to us. We strive to ensure that every customer receives products in proper working condition. If you receive a damaged, defective, incorrect or incomplete product, we are here to assist you.</p>
              <p class="mb-0">Please read our Return &amp; Replacement Policy carefully before submitting a request.</p>
            </div>

            <section id="section-1" class="hiq-policy-section">
              <h2><span class="hiq-sec-num">01</span> 1. Eligibility for Return or Replacement</h2>
              <p>You may request a return or replacement under the following circumstances:</p>
              <ul class="hiq-policy-list">
                <li>You received an incorrect or different product from the one ordered.</li>
                <li>The product was damaged during transit.</li>
                <li>The product has a manufacturing defect.</li>
                <li>Essential accessories, components or parts are missing from the package.</li>
                <li>The product does not match the specifications or features agreed upon at the time of purchase.</li>
              </ul>
              <p class="mb-0">All such requests should be reported within <strong>7 days of delivery</strong>.</p>
            </section>

            <section id="section-2" class="hiq-policy-section">
              <h2><span class="hiq-sec-num">02</span> 2. Conditions for Approval</h2>
              <p>To process a return or replacement request, the following conditions generally apply:</p>
              <ul class="hiq-policy-list">
                <li>The product should be available for inspection in its original condition.</li>
                <li>All original accessories, manuals, components and packaging should be retained.</li>
                <li>The original invoice or proof of purchase must be provided.</li>
                <li>The product should not have been subjected to unauthorised repairs, modifications or tampering.</li>
                <li>The reported issue must be verifiable through inspection or other reasonable evidence.</li>
              </ul>
              <p class="mb-0">Our technical or customer support team may request photographs, videos or an inspection to verify the reported issue before approving the request.</p>
            </section>

            <section id="section-3" class="hiq-policy-section">
              <h2><span class="hiq-sec-num">03</span> 3. Non-Returnable Situations</h2>
              <p>Return or replacement requests may not be accepted for issues arising from:</p>
              <ul class="hiq-policy-list">
                <li>Improper installation or installation by unauthorised persons.</li>
                <li>Incorrect electrical connections, voltage fluctuations or electrical faults.</li>
                <li>Water damage, moisture exposure or environmental damage.</li>
                <li>Physical damage caused after delivery.</li>
                <li>Unauthorised repairs, alterations or modifications.</li>
                <li>Misuse, negligence, accidents or failure to follow product instructions.</li>
                <li>Normal wear and tear or damage caused by external factors.</li>
                <li>Products specifically customised or manufactured as per customer requirements, where the request is based solely on a change of mind or preference.</li>
              </ul>
              <p class="mb-0"><strong>Important:</strong> These exclusions do not affect applicable consumer rights where a product is defective, deficient, incorrectly supplied or otherwise covered by applicable law.</p>
            </section>

            <section id="section-4" class="hiq-policy-section">
              <h2><span class="hiq-sec-num">04</span> 4. Products Requiring Installation</h2>
              <p>Certain HOMEIQ products, including gate automation motors, smart locks, touch switches and home automation devices, may require professional installation.</p>
              <ul class="hiq-policy-list mb-0">
                <li>Customers are advised to use qualified technicians and follow the recommended installation procedures.</li>
                <li>Any issue reported after installation may require technical inspection.</li>
                <li>If the issue is found to be due to a manufacturing defect, HOMEIQ will provide an appropriate remedy in accordance with the applicable warranty and consumer protection requirements.</li>
                <li>Damage caused by incorrect wiring, improper installation or unauthorised modifications may not qualify for free replacement.</li>
              </ul>
            </section>

            <section id="section-5" class="hiq-policy-section">
              <h2><span class="hiq-sec-num">05</span> 5. Replacement Request Process</h2>
              <p>To request a return or replacement:</p>
              <ol class="hiq-policy-ordered-list">
                <li>Contact HOMEIQ customer support within 7 days of delivery.</li>
                <li>Share your order number and invoice details.</li>
                <li>Clearly explain the issue with the product.</li>
                <li>Provide photographs or videos showing the product, packaging and reported defect.</li>
                <li>Our team will review the request and communicate the next steps.</li>
                <li>If approved, we will arrange the applicable return, inspection, replacement or refund process.</li>
              </ol>
              <p class="mb-0">We aim to review requests within <strong>2–3 business days</strong> after receiving the required information.</p>
            </section>

            <section id="section-6" class="hiq-policy-section">
              <h2><span class="hiq-sec-num">06</span> 6. Return Shipping</h2>
              <ul class="hiq-policy-list mb-0">
                <li>If the return is due to an incorrect, damaged or defective product attributable to HOMEIQ, we will arrange or reimburse reasonable return shipping charges, as applicable.</li>
                <li>If the return is requested for reasons not attributable to HOMEIQ and is otherwise eligible, the customer may be responsible for the applicable return shipping charges.</li>
                <li>Customers must obtain return instructions from our support team before dispatching products.</li>
              </ul>
            </section>

            <section id="section-7" class="hiq-policy-section">
              <h2><span class="hiq-sec-num">07</span> 7. Inspection and Approval</h2>
              <p>All returned products are subject to inspection by our team.</p>
              <p>After inspection:</p>
              <ul class="hiq-policy-list mb-0">
                <li>If a manufacturing defect or incorrect supply is confirmed, an appropriate replacement or refund will be processed, as applicable.</li>
                <li>If the reported issue is caused by misuse, improper installation or unauthorised modification, the request may be declined under this policy, subject to applicable consumer rights.</li>
                <li>If additional technical diagnosis is required, our team will inform the customer about the next steps.</li>
              </ul>
            </section>

            <section id="section-8" class="hiq-policy-section">
              <h2><span class="hiq-sec-num">08</span> 8. Products Damaged During Transit</h2>
              <p>If your package arrives visibly damaged:</p>
              <ul class="hiq-policy-list mb-0">
                <li>Do not install or operate the product.</li>
                <li>Take clear photographs of the outer packaging and the product.</li>
                <li>Report the damage to HOMEIQ within <strong>48 hours of delivery</strong>.</li>
                <li>Retain the original packaging until the complaint is resolved.</li>
              </ul>
            </section>

            <section id="section-9" class="hiq-policy-section">
              <h2><span class="hiq-sec-num">09</span> 9. Order Cancellation</h2>
              <ul class="hiq-policy-list mb-0">
                <li>Customers may contact HOMEIQ to request cancellation before the order is dispatched or production begins.</li>
                <li>Orders involving customised products or products specifically manufactured or procured against customer requirements may be subject to cancellation restrictions communicated at the time of purchase.</li>
                <li>Cancellation and refund requests will be handled in accordance with the applicable order terms and consumer protection laws.</li>
              </ul>
            </section>

            <section id="section-10" class="hiq-policy-section">
              <h2><span class="hiq-sec-num">10</span> 10. Warranty and Replacement</h2>
              <p>Our Return &amp; Replacement Policy is separate from our Product Warranty Policy.</p>
              <p>Products may be eligible for warranty service, repair or replacement after the initial return period, depending on the product category and applicable warranty terms.</p>
              <p class="mb-0">Please refer to the respective product warranty details provided at the time of purchase.</p>
            </section>

            <section id="section-11" class="hiq-policy-section">
              <h2><span class="hiq-sec-num">11</span> 11. Refund Processing</h2>
              <p>Where a refund is approved:</p>
              <ul class="hiq-policy-list mb-0">
                <li>The refund will generally be processed through the original payment method, wherever possible.</li>
                <li>Processing timelines may depend on the payment provider or banking institution.</li>
                <li>Any applicable refund will be processed within the time required under applicable laws.</li>
              </ul>
            </section>

            <section id="section-12" class="hiq-policy-section">
              <h2><span class="hiq-sec-num">12</span> 12. Right to Reject Requests</h2>
              <p>HOMEIQ reserves the right to decline requests that do not satisfy the applicable eligibility requirements or where inspection establishes that the reported issue falls outside the scope of this policy.</p>
              <p class="mb-0">Nothing in this policy shall limit or exclude any rights available to customers under applicable Indian consumer protection laws.</p>
            </section>

            <section id="section-13" class="hiq-policy-section">
              <h2><span class="hiq-sec-num">13</span> 13. Customer Support &amp; Grievance Redressal</h2>
              <p>For return, replacement, warranty or product-related assistance, please contact us:</p>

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
