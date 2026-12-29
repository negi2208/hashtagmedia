<?php
/* =====================================================================
   CAREERS — roles come from the admin panel (Jobs), the form still
   posts to handlers/apply.php as before.
   Styles: assets/css/pages.css · Animation: assets/js/pages.js
   ===================================================================== */
require __DIR__ . '/includes/bootstrap.php';
$jobs = active_jobs();
$depts = array_values(array_unique(array_filter(array_column($jobs, 'department'))));
$crumbs = [['Home', page_url()], ['Careers', page_url('careers')]];
$ok = flash('apply_ok');
$err = flash('apply_err');
$pre = (int) old('job_id', (string) ($_GET['job'] ?? '0'));

$jobSchemas = [];
foreach ($jobs as $j) {
    $jobSchemas[] = [
        '@context' => 'https://schema.org', '@type' => 'JobPosting',
        'title' => $j['title'],
        'description' => '<p>' . e($j['summary']) . '</p><p><strong>Responsibilities</strong></p><ul><li>' . implode('</li><li>', array_map('e', array_filter(array_map('trim', explode("\n", (string) $j['responsibilities']))))) . '</li></ul><p><strong>Requirements</strong></p><ul><li>' . implode('</li><li>', array_map('e', array_filter(array_map('trim', explode("\n", (string) $j['requirements']))))) . '</li></ul>',
        'datePosted' => substr((string) $j['created_at'], 0, 10),
        'employmentType' => stripos((string) $j['job_type'], 'part') !== false ? 'PART_TIME' : (stripos((string) $j['job_type'], 'intern') !== false ? 'INTERN' : 'FULL_TIME'),
        'hiringOrganization' => ['@type' => 'Organization', 'name' => config('legal_name'), 'sameAs' => rtrim(site_origin(), '/') . '/'],
        'jobLocation' => ['@type' => 'Place', 'address' => ['@type' => 'PostalAddress', 'streetAddress' => 'Sector 16', 'addressLocality' => 'Panchkula', 'addressRegion' => 'Haryana', 'postalCode' => '134109', 'addressCountry' => 'IN']],
        'directApply' => true,
    ];
}
$page = [
    'title' => 'Careers at Hashtag Media | Digital Marketing & Event Jobs in Panchkula',
    'description' => 'Join Hashtag Media and Entertainment India in Sector 16, Panchkula. Open roles in video editing, social media, performance marketing, design, influencer marketing and events. Apply online.',
    'active' => 'careers',
    'body_class' => 'ipg ip-careers',
    'styles' => ['css/pages.css'],
    'scripts' => ['js/pages.js'],
    'schema' => array_merge([breadcrumb_schema($crumbs)], $jobSchemas),
];
require __DIR__ . '/includes/header.php';
$lines = fn($t) => array_filter(array_map('trim', explode("\n", (string) $t)));
?>

<!-- ============ 1 · HERO — an ID card waiting for your name ============ -->
<section class="ip-hero" data-ip-hero>
  <div class="ip-hero-bg" aria-hidden="true"><i class="b1"></i><i class="b2"></i></div>
  <div class="container ip-c">
    <?= breadcrumbs($crumbs) ?>
    <div class="ip-hero-grid wide">
      <div>
        <p class="ip-pill" data-ip-in><b>#</b>We’re hiring · <?= count($jobs) ?> open position<?= count($jobs) === 1 ? '' : 's' ?></p>
        <h1 class="ip-h1">
          <span class="ln"><span>Build your career</span></span>
          <span class="ln"><span>where <em>digital</em></span></span>
          <span class="ln"><span><em>meets on-ground.</em></span></span>
        </h1>
        <p class="ip-lead" data-ip-in>Join the digital marketing and event management teams at Hashtag Media and Entertainment India, Sector 16, Panchkula. Work on real brands — from reels and ad campaigns to product launches and activations across India.</p>
        <div class="ip-ctas" data-ip-in>
          <a class="ip-btn lime magnetic" href="#openings">View open positions <?= icon('arrow-right', 'ic ic-sm') ?></a>
          <a class="ip-btn line" href="#apply-form">Send your CV</a>
        </div>
      </div>
      <div class="cr-badge-wrap" aria-hidden="true">
        <div class="cr-badge" data-cr-badge>
          <div class="cr-strap"></div>
          <div class="cr-clip"></div>
          <div class="cr-card">
            <div class="cr-hole"></div>
            <img class="cr-logo" src="<?= e(asset('img/Hashtag-Logo.png')) ?>" alt="" width="2158" height="472" loading="lazy">
            <div class="cr-ph">
              <svg viewBox="0 0 100 90"><circle cx="50" cy="34" r="20" fill="#17122b"/><path d="M12 90c2-22 18-34 38-34s36 12 38 34z" fill="#17122b"/></svg>
              <b>?</b>
            </div>
            <p class="cr-name">Your name here</p>
            <p class="cr-role">Our next teammate</p>
            <ul class="cr-teams"><li>Digital</li><li>Events</li></ul>
            <div class="cr-code"></div>
            <p class="cr-hint">Panchkula · Est. <?= (int) config('since') ?></p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ============ 2 · WHY WORK WITH US ============ -->
<section class="ip-sec ip-paper">
  <div class="container ip-c">
    <div class="ip-head">
      <div>
        <p class="ip-kick" data-ip-up><b>01</b>Life at Hashtag</p>
        <h2 class="ip-h2" data-ip-up>Why work <em>with us.</em></h2>
      </div>
      <p class="ip-lede" data-ip-up>A growing agency where you get to do real work, for real brands, from week one.</p>
    </div>
    <div class="cr-perks">
      <?php foreach ([
        ['layers', 'Two teams, real variety', 'Work across social media, ads, SEO, video and on-ground events — not the same task every day.'],
        ['book', 'Learn by doing', 'Hands-on work on live client accounts and events, with seniors who guide and review your work.'],
        ['palette', 'Creative freedom', 'Pitch ideas, try new formats and see your work go live for real brands.'],
        ['trending-up', 'Grow with us', 'Clear feedback and room to take on bigger accounts and responsibilities as you grow.'],
        ['smile', 'Friendly, close-knit team', 'A team where everyone knows each other, helps each other and shares the wins.'],
        ['award', 'Stable & trusted since ' . (int) config('since'), 'A Panchkula agency rated ' . config('rating') . '★ by ' . (int) config('reviews_count') . '+ clients on Google.'],
      ] as [$ic, $t, $d]): ?>
      <div class="cr-perk"><span class="ico"><?= icon($ic) ?></span><h3><?= e($t) ?></h3><p><?= e($d) ?></p></div>
      <?php endforeach; ?>
    </div>
    <div class="cr-depts" data-ip-up>
      <span>Teams we hire for</span>
      <?php foreach ([
        ['trending-up', 'Digital Marketing', 'Social, ads, SEO, influencer'],
        ['video', 'Creative & Video', 'Design, editing, UGC'],
        ['code', 'Web & Tech', 'Websites, e-commerce'],
        ['sparkles', 'Events & Activations', 'Launches, BTL, weddings'],
      ] as [$ic, $t, $d]): ?>
      <div class="cr-dept"><?= icon($ic, 'ic') ?><span><?= e($t) ?> <small>· <?= e($d) ?></small></span></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============ 3 · OPENINGS ============ -->
<section class="ip-sec ip-night" id="openings">
  <div class="container ip-c">
    <div class="ip-head">
      <div>
        <p class="ip-kick" data-ip-up><b>02</b>Open positions</p>
        <h2 class="ip-h2" data-ip-up>Current <em>openings.</em></h2>
      </div>
      <p class="ip-lede" data-ip-up>Click a role to see the details, then apply in two minutes.</p>
    </div>
    <?php if ($jobs): ?>
      <?php if (count($depts) > 1): ?>
      <div class="cr-tabs" role="toolbar" aria-label="Filter roles by team" data-ip-up>
        <button class="cr-tab on" type="button" data-ip-tab="all" aria-pressed="true">All roles</button>
        <?php foreach ($depts as $d): ?><button class="cr-tab" type="button" data-ip-tab="<?= e($d) ?>" aria-pressed="false"><?= e($d) ?></button><?php endforeach; ?>
      </div>
      <?php endif; ?>
      <div class="cr-jobs">
        <?php foreach ($jobs as $j): ?>
        <details class="cr-job" data-ip-dept="<?= e($j['department']) ?>" id="job-<?= (int) $j['id'] ?>" data-ip-up>
          <summary>
            <div>
              <h3><?= e($j['title']) ?></h3>
              <div class="cr-meta">
                <?php if ($j['department']): ?><span><?= e($j['department']) ?></span><?php endif; ?>
                <?php if ($j['location']): ?><span><?= icon('pin', 'ic') ?><?= e($j['location']) ?></span><?php endif; ?>
                <?php if ($j['job_type']): ?><span><?= icon('briefcase', 'ic') ?><?= e($j['job_type']) ?></span><?php endif; ?>
                <?php if ($j['work_mode']): ?><span><?= icon('home', 'ic') ?><?= e($j['work_mode']) ?></span><?php endif; ?>
                <?php if ($j['experience']): ?><span><?= icon('clock', 'ic') ?><?= e($j['experience']) ?></span><?php endif; ?>
              </div>
            </div>
            <span class="cr-plus" aria-hidden="true"><?= icon('plus', 'ic ic-sm') ?></span>
          </summary>
          <div class="cr-body">
            <?php if ($j['summary']): ?><p class="summary"><?= e($j['summary']) ?></p><?php endif; ?>
            <?php if ($l = $lines($j['responsibilities'])): ?><div><h4>What you’ll do</h4><ul><?php foreach ($l as $x): ?><li><?= e($x) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
            <?php if ($l = $lines($j['requirements'])): ?><div><h4>What we’re looking for</h4><ul><?php foreach ($l as $x): ?><li><?= e($x) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
            <div class="apply-row"><a class="ip-btn lime" href="#apply-form" data-apply="<?= (int) $j['id'] ?>">Apply for this role <?= icon('arrow-right', 'ic ic-sm') ?></a></div>
          </div>
        </details>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="cr-none" data-ip-up>
        <h3>No open positions right now</h3>
        <p>We’re always happy to meet talented people. Send your CV below and we’ll reach out when a role opens up.</p>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- ============ 4 · HOW WE HIRE ============ -->
<section class="ip-sec ip-paper">
  <div class="container ip-c">
    <div class="ip-head">
      <div>
        <p class="ip-kick" data-ip-up><b>03</b>Hiring process</p>
        <h2 class="ip-h2" data-ip-up>How we <em>hire.</em></h2>
      </div>
    </div>
    <ol class="cr-steps" data-cr-steps>
      <li class="cr-line" aria-hidden="true"><i></i></li>
      <?php foreach ([
        ['upload', 'Apply online', 'Send your CV and portfolio through the form.'],
        ['eye', 'Profile review', 'We review every application we receive.'],
        ['message', 'Interview', 'Meet the team lead — in person or on a call.'],
        ['palette', 'Task round', 'A short practical task for creative & marketing roles.'],
        ['rocket', 'Offer & onboarding', 'Welcome to the team!'],
      ] as $i => [$ic, $t, $d]): ?>
      <li class="cr-step" data-ip-up><span class="ico"><?= icon($ic) ?></span><b><?= sprintf('%02d', $i + 1) ?></b><strong><?= e($t) ?></strong><span><?= e($d) ?></span></li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>

<!-- ============ 5 · APPLY ============ -->
<section class="ip-sec ip-night ip-last" id="apply">
  <div class="container ip-c cr-apply">
    <div>
      <p class="ip-kick" data-ip-up><b>04</b>Apply now</p>
      <h2 class="ip-h2" data-ip-up>Send us your <em>application.</em></h2>
      <p class="ip-lede" data-ip-up>Choose a role — or pick “General application” if you don’t see the right one. Attach your CV and, for creative roles, a link to your portfolio or showreel.</p>
      <ul data-ip-up>
        <li><?= icon('pin', 'ic ic-sm') ?> Office: <?= e(config('address')) ?></li>
        <li><?= icon('file', 'ic ic-sm') ?> CV in PDF, DOC or DOCX (max 5 MB)</li>
        <?php if (config('careers_email')): ?><li><?= icon('mail', 'ic ic-sm') ?> <span>Or email: <a href="mailto:<?= e(config('careers_email')) ?>"><?= e(config('careers_email')) ?></a></span></li><?php endif; ?>
      </ul>
    </div>
    <div class="ip-form-card" data-ip-up>
      <h3 class="ip-form-h">Job <em>application</em></h3>
      <p class="ip-form-sub">Takes about two minutes.</p>
      <form class="form card-form" id="apply-form" method="post" action="<?= e(url('handlers/apply.php')) ?>" enctype="multipart/form-data" novalidate>
        <?= csrf_field() ?>
        <input type="hidden" name="_return" value="<?= e(strtok($_SERVER['REQUEST_URI'] ?? '/', '?')) ?>">
        <div class="hp" aria-hidden="true"><label>Leave empty <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
        <?php if ($ok): ?><div class="alert ok" role="status"><?= icon('check-circle', 'ic ic-sm') ?> <?= e($ok) ?></div><?php endif; ?>
        <?php if ($err): ?><div class="alert err" role="alert"><?= icon('x-circle', 'ic ic-sm') ?> <?= e($err) ?></div><?php endif; ?>
        <label class="field"><span>Position *</span>
          <select name="job_id" required>
            <?php foreach ($jobs as $j): ?><option value="<?= (int) $j['id'] ?>" <?= $pre === (int) $j['id'] ? 'selected' : '' ?>><?= e($j['title']) ?></option><?php endforeach; ?>
            <option value="0" <?= $pre === 0 ? 'selected' : '' ?>>General application</option>
          </select>
        </label>
        <div class="grid-2">
          <label class="field"><span>Full name *</span><input type="text" name="name" required maxlength="120" value="<?= e(old('name')) ?>" autocomplete="name"></label>
          <label class="field"><span>Phone *</span><input type="tel" name="phone" required maxlength="20" value="<?= e(old('phone')) ?>" autocomplete="tel" inputmode="tel"></label>
          <label class="field"><span>Email *</span><input type="email" name="email" required maxlength="150" value="<?= e(old('email')) ?>" autocomplete="email"></label>
          <label class="field"><span>Current city</span><input type="text" name="city" maxlength="100" value="<?= e(old('city')) ?>" autocomplete="address-level2"></label>
          <label class="field"><span>Experience</span>
            <select name="experience">
              <?php foreach (['Fresher', 'Less than 1 year', '1–2 years', '2–4 years', '4+ years'] as $x): ?><option <?= old('experience') === $x ? 'selected' : '' ?>><?= e($x) ?></option><?php endforeach; ?>
            </select>
          </label>
          <label class="field"><span>Portfolio / LinkedIn link</span><input type="url" name="portfolio" maxlength="250" placeholder="https://" value="<?= e(old('portfolio')) ?>"></label>
        </div>
        <label class="file-drop">
          <?= icon('upload') ?>
          <span><b>Upload your CV *</b><small class="muted">PDF, DOC or DOCX · max 5 MB</small></span>
          <input type="file" name="resume" accept=".pdf,.doc,.docx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document" required>
        </label>
        <label class="field"><span>Why do you want to join Hashtag Media?</span><textarea name="note" rows="3" maxlength="2000"><?= e(old('note')) ?></textarea></label>
        <button class="btn btn-primary btn-block" type="submit">Submit application <?= icon('arrow-right', 'ic ic-sm') ?></button>
        <p class="form-note">We review every application and will contact shortlisted candidates.</p>
      </form>
      <?php unset($_SESSION['old']); ?>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
