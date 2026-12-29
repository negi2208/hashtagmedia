<?php
/* =====================================================================
   Book intro for the inner pages — the same book as the homepage.
   It shows when a page is opened fresh or refreshed (not when you click
   to it from another page of the site). Scroll to open it.
   Styles: assets/css/book.css · Script: assets/js/book.js
   (The homepage keeps its own copy inside index.php.)
   ===================================================================== */
?>
<div class="book-intro" id="book-intro" aria-label="Welcome to Hashtag Media and Entertainment India">
  <div class="bi-paper" aria-hidden="true"></div>
  <a class="bi-skip" href="#main" data-skip-intro>Skip intro <?= icon('arrow-right', 'ic ic-xs') ?></a>

  <div class="bi-scene">
    <div class="book" id="book">
      <!-- page edges / stack under the right page -->
      <span class="bk-stack s3"></span><span class="bk-stack s2"></span><span class="bk-stack s1"></span>

      <!-- RIGHT PAGE (first page, seen when the cover opens) -->
      <div class="bk-page bk-right">
        <span class="bk-tape" aria-hidden="true"></span>
        <span class="bk-tab" aria-hidden="true"></span>
        <div class="pg">
          <p class="pg-hand pg-top" data-bk-in>chapter one…</p>
          <div class="pg-big">
            <span class="pg-360" data-bk-in>Your <b>360°</b>
              <svg class="pg-orbit" viewBox="0 0 220 90" aria-hidden="true">
                <path d="M20 52c10-30 170-40 185-8 9 20-60 34-122 30C40 72 6 62 14 44 22 26 90 14 150 18" fill="none"
                  stroke="currentColor" stroke-width="2.6" stroke-linecap="round" data-draw />
              </svg>
            </span>
            <span class="pg-brush" data-bk-in>marketing partner</span>
          </div>
          <ul class="pg-tags" data-bk-in>
            <li>Social</li>
            <li>Ads</li>
            <li>SEO</li>
            <li>Websites</li>
            <li>Video</li>
            <li>Events</li>
            <li>Activations</li>
            <li>OOH</li>
          </ul>
          <p class="pg-hand pg-foot" data-bk-in>keep scrolling — step inside
            <svg viewBox="0 0 60 40" aria-hidden="true">
              <path d="M4 8c14 2 30 10 40 24m0 0l-1-11m1 11l-10-4" fill="none" stroke="currentColor"
                stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" data-draw />
            </svg>
          </p>
        </div>
      </div>

      <!-- spiral rings at the spine -->
      <div class="bk-rings" aria-hidden="true"><?php for ($i = 0; $i < 15; $i++): ?><i></i><?php endfor; ?></div>

      <!-- COVER: front = blue linen with the logo, back = left page -->
      <div class="bk-cover" id="bk-cover">
        <div class="bk-face bk-front">
          <span class="bk-linen" aria-hidden="true"></span>
          <div class="bk-logo">
            <?= file_get_contents(APP_ROOT . '/includes/logo-cube.svg') ?>
            <img class="bk-word" src="<?= e(img('logo-word.png')) ?>" alt="Hashtag Media &amp; Entertainment India"
              width="820" height="171">
          </div>
          <span class="bk-est">Est. <?= (int) config('since') ?> · Panchkula</span>
        </div>

        <div class="bk-face bk-back">
          <span class="bk-grid" aria-hidden="true"></span>
          <div class="pg">
            <p class="pg-label" data-bk-in>Page 01 — Hello there</p>
            <h2 class="pg-title" data-bk-in><span class="pg-w">Welcome to</span> <span class="pg-name">Hashtag
                Media</span> <span class="pg-sub">&amp; Entertainment India</span>
              <svg class="pg-under" viewBox="0 0 300 20" aria-hidden="true">
                <path d="M4 14c60-8 150-12 290-6" fill="none" stroke="currentColor" stroke-width="4"
                  stroke-linecap="round" data-draw />
              </svg>
            </h2>
            <ul class="pg-notes">
              <li data-bk-in><span>✳</span><span class="nt">Digital marketing that gets you <em
                    class="circled">found</em>, followed &amp; chosen.</span></li>
              <li data-bk-in><span>✳</span><span class="nt">Events &amp; activations people <u>actually
                    remember.</u></span></li>
              <li data-bk-in><span>✳</span><span class="nt">Two in-house teams. One roof. Since
                  <?= (int) config('since') ?>.</span></li>
            </ul>
            <div class="pg-label-card" data-bk-in><small><?= (int) config('since') ?> →
                <?= date('Y') ?></small><b>PANCHKULA</b><small>Sector 16 · Haryana · India</small></div>
            <span class="pg-seal" data-bk-in><svg viewBox="0 0 100 100" aria-hidden="true">
                <defs>
                  <path id="sealc" d="M50 50m-34 0a34 34 0 1 1 68 0a34 34 0 1 1-68 0" />
                </defs><text>
                  <textPath href="#sealc">RATED ON GOOGLE · <?= e(config('rating')) ?> STARS ·</textPath>
                </text>
              </svg><b><?= e(config('rating')) ?>★</b></span>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="bi-ui" aria-hidden="true">
    <div class="bi-steps"><span class="on">01</span>·<span>02</span>·<span>03</span>·<span>04</span>·<span>05</span>
    </div>
    <div class="bi-hint"><span class="bi-load">Loading <b data-book-count>0</b>%</span><span class="bi-scroll"><span
          class="mouse"><i></i></span>Scroll to open the book</span></div>
  </div>
</div>