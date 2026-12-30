</main>

<!-- =====================================================================
     FOOTER (every page) — simple and compact, in the site colours:
     purple-black, cream text, lime · pink · sun · violet accents.
     1. One line: "Have a project in mind?" + buttons
     2. Links — about us, digital marketing, event management,
        company + reach us
     3. © line + back to top
     Styles: assets/css/footer.css   ·   Animation: assets/js/footer.js
     ===================================================================== -->
<footer class="hf" data-hf>
  <div class="container">

    <!-- 1 · let's talk -->
    <div class="hf-talk">
      <p class="hf-ask">Have a project in mind? <em>Let’s talk.</em></p>
      <div class="hf-cta">
        <a class="hf-btn lime" href="<?= e(page_url('contact')) ?>#proposal">Get a free proposal <?= icon('arrow-up-right', 'ic ic-sm') ?></a>
        <?php if ($wa = whatsapp_link('Hi Hashtag Media, I would like to know more about your services.')): ?>
          <a class="hf-btn line" href="<?= e($wa) ?>" target="_blank" rel="noopener"><?= icon('whatsapp', 'ic ic-sm') ?> WhatsApp us</a>
        <?php elseif (config('phone')): ?>
          <a class="hf-btn line" href="<?= e(tel_link()) ?>"><?= icon('phone', 'ic ic-sm') ?> <?= e(config('phone')) ?></a>
        <?php endif; ?>
      </div>
    </div>

    <!-- 2 · links -->
    <div class="hf-grid">
      <div class="hf-about" data-hf-col>
        <a class="hf-logo" href="<?= e(page_url()) ?>"><img src="<?= e(asset('img/Hashtag-white-logo.png')) ?>" alt="Hashtag Media &amp; Entertainment India" width="2158" height="472" loading="lazy"></a>
        <p>Your 360° marketing partner — digital marketing and event management from Panchkula, serving the Tricity, pan India and international clients since <?= (int) config('since') ?>.</p>
        <?php if (config('rating')): ?>
          <a class="hf-rate" href="<?= e(config('google_reviews_url')) ?>" target="_blank" rel="noopener">
            <span class="hf-stars"><?= str_repeat(icon('star', 'ic ic-xs'), 5) ?></span>
            <span><b><?= e(config('rating')) ?></b> from <?= (int) config('reviews_count') ?> Google reviews</span>
          </a>
        <?php endif; ?>
        <?php /* follow us on Instagram (link from config.php → social → instagram, else the agency profile) */
        $hfIg = (config('social', [])['instagram'] ?? '') ?: 'https://www.instagram.com/hashtag_media_n_entertainment/';
        $hfIgHandle = trim((string) parse_url($hfIg, PHP_URL_PATH), '/') ?: 'hashtag_media_n_entertainment'; ?>
        <a class="hf-ig" href="<?= e($hfIg) ?>" target="_blank" rel="noopener">
          <span class="hf-ig-top">
            <span class="hf-ig-icon" aria-hidden="true"><?= icon('instagram') ?></span>
            <span class="hf-ig-txt">
              <b class="hf-ig-t">Be our <em>Insta fam</em></b>
              <span class="hf-ig-h">@<?= e($hfIgHandle) ?></span>
            </span>
          </span>
          <span class="hf-ig-p">Reels, behind-the-scenes and event-day moments, straight from our team.</span>
          <span class="hf-ig-btn">Follow us on Instagram <?= icon('arrow-up-right', 'ic ic-xs') ?></span>
        </a>
        <?php $soc = array_filter(config('social', []));
        if ($soc): ?>
          <div class="hf-social">
            <?php foreach ($soc as $net => $link): ?><a href="<?= e($link) ?>" target="_blank" rel="noopener" aria-label="<?= e(ucfirst($net)) ?>"><?= icon($net) ?></a><?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>

      <nav class="hf-col" aria-label="Digital marketing services" data-hf-col>
        <h4 class="hf-h">Digital Marketing</h4>
        <ul class="hf-links"><?php foreach (services('digital') as $navSlug => $navS): ?>
          <li><a href="<?= e(service_url($navSlug)) ?>"><?= e($navS['name']) ?></a></li><?php endforeach; ?>
        </ul>
      </nav>

      <nav class="hf-col" aria-label="Event management services" data-hf-col>
        <h4 class="hf-h pink">Event Management</h4>
        <ul class="hf-links"><?php foreach (services('events') as $navSlug => $navS): ?>
          <li><a href="<?= e(service_url($navSlug)) ?>"><?= e($navS['name']) ?></a></li><?php endforeach; ?>
        </ul>
      </nav>

      <div class="hf-col hf-co" data-hf-col>
        <div>
          <h4 class="hf-h sun">Company</h4>
          <ul class="hf-links">
            <li><a href="<?= e(page_url('about')) ?>">About Us</a></li>
            <li><a href="<?= e(page_url('services')) ?>">All Services</a></li>
            <li><a href="<?= e(page_url('careers')) ?>">Careers</a></li>
            <li><a href="<?= e(page_url('contact')) ?>">Contact</a></li>
          </ul>
        </div>
        <div>
          <h4 class="hf-h violet">Reach us</h4>
          <ul class="hf-contact">
            <li><?= icon('pin', 'ic ic-sm') ?><span><?= e(config('address')) ?></span></li>
            <?php if (config('phone')): ?>
              <li><?= icon('phone', 'ic ic-sm') ?><a href="<?= e(tel_link()) ?>"><?= e(config('phone')) ?></a></li>
            <?php endif; ?>
            <?php if (config('email')): ?>
              <li><?= icon('mail', 'ic ic-sm') ?><a href="mailto:<?= e(config('email')) ?>"><?= e(config('email')) ?></a></li>
            <?php endif; ?>
            <?php if (config('hours')): ?>
              <li><?= icon('clock', 'ic ic-sm') ?><span><?= e(config('hours')) ?></span></li>
            <?php endif; ?>
          </ul>
        </div>
        <?php /* small map of the office (the Contact page already has a big map, so it is left out there) */
        $hfMapQ = (string) (config('map_query') ?: config('address'));
        if ($hfMapQ && ($page['active'] ?? '') !== 'contact'): ?>
          <div class="hf-map">
            <div class="hf-map-frame">
              <iframe title="Hashtag Media on Google Maps — Sector 16, Panchkula" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                src="https://www.google.com/maps?q=<?= e(rawurlencode($hfMapQ)) ?>&amp;output=embed"></iframe>
            </div>
            <a class="hf-dir" href="https://www.google.com/maps/search/?api=1&amp;query=<?= e(rawurlencode($hfMapQ)) ?>" target="_blank" rel="noopener">Get directions <?= icon('arrow-up-right', 'ic ic-xs') ?></a>
          </div>
        <?php endif; ?>
      </div>
    </div>

    <!-- 3 · © + back to top -->
    <div class="hf-bottom">
      <p>© <?= max(2027, (int) date('Y')) ?> <?= e(config('legal_name')) ?>. All rights reserved.</p>
      
    </div>
  </div>
</footer>

<?php if ($wa = whatsapp_link('Hi Hashtag Media, I would like to know more about your services.')): ?>
  <a class="wa-float" href="<?= e($wa) ?>" target="_blank" rel="noopener"
    aria-label="Chat on WhatsApp"><?= icon('whatsapp') ?></a>
<?php endif; ?>

<?php require __DIR__ . '/rope.php'; /* back-to-top rope girl, every page */ ?>

<script src="<?= e(asset('vendor/gsap/gsap.min.js')) ?>" defer></script>
<script src="<?= e(asset('vendor/gsap/ScrollTrigger.min.js')) ?>" defer></script>
<script src="<?= e(asset('vendor/gsap/Draggable.min.js')) ?>" defer></script>
<script src="<?= e(asset('vendor/gsap/InertiaPlugin.min.js')) ?>" defer></script>
<script src="<?= e(asset('vendor/gsap/SplitText.min.js')) ?>" defer></script>
<script src="<?= e(asset('vendor/lenis/lenis.min.js')) ?>" defer></script>
<script src="<?= e(asset('js/main.js')) ?>" defer></script>
<script src="<?= e(asset('js/site.js')) ?>" defer></script>
<script src="<?= e(asset('js/rope.js')) ?>" defer></script>
<?php if (!empty($page['home'])): ?>
  <script src="<?= e(asset('js/home.js')) ?>" defer></script><?php else: ?>
  <script src="<?= e(asset('js/book.js')) ?>" defer></script><?php endif; ?>
<?php foreach ($page['scripts'] ?? [] as $sc): ?>
  <script src="<?= e(asset($sc)) ?>" defer></script><?php endforeach; ?>
<script src="<?= e(asset('js/footer.js')) ?>" defer></script>
</body>

</html>
