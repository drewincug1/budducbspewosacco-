<?php
// Homepage view - included by public layout
$s = $_settings;
?>

<!-- Hero Section -->
<section class="hero-section" style="background: linear-gradient(to right, rgba(26, 58, 110, 0.9), rgba(26, 58, 110, 0.7)), url('<?= base_url ?>assets/img/masaka/hero.png'); background-size: cover; background-position: center;">
  <div class="container py-5">
    <div class="row align-items-center g-5">
      <div class="col-lg-6 hero-content text-white">
        <div class="hero-badge mb-3">
          <i class="fas fa-shield-alt"></i> <?= __('hero_badge') ?>
        </div>
        <h1 class="hero-title mb-4">
          <?= __('hero_title') ?>
        </h1>
        <p class="hero-sub mb-4"><?= __('hero_sub') ?></p>
        <div class="d-flex flex-wrap gap-3 mb-5">
          <a href="<?= base_url ?>?p=register" class="btn btn-bcps btn-lg px-4"><i class="fas fa-user-plus me-2"></i><?= __('join_now') ?></a>
          <a href="<?= base_url ?>?p=apply" class="btn btn-bcps-outline btn-lg px-4"><i class="fas fa-calculator me-2"></i><?= __('loan_calculator') ?></a>
        </div>
          <div class="hero-stats">
            <div class="hero-stat">
              <div class="hero-stat-num" data-count="500">500+</div>
              <div class="hero-stat-label"><?= __('active_members') ?></div>
            </div>
            <div class="hero-stat">
              <div class="hero-stat-num">12%</div>
              <div class="hero-stat-label"><?= __('annual_rate') ?></div>
            </div>
            <div class="hero-stat">
              <div class="hero-stat-num"><?= __('years_of_service_val') ?></div>
              <div class="hero-stat-label"><?= __('years_of_service') ?></div>
            </div>
          </div>
      </div>
      <div class="col-lg-6 hero-content">
        <!-- Quick Loan Calculator -->
        <div class="hero-card">
          <div class="hero-card-title mb-3"><i class="fas fa-calculator me-2"></i><?= __('quick_loan_estimate') ?></div>
          <div class="mb-3">
            <label class="form-label text-white-50 small"><?= __('loan_amount') ?></label>
            <input type="number" class="form-control" id="hl-amount" placeholder="e.g. 1,000,000" min="100000">
          </div>
          <div class="mb-3">
            <label class="form-label text-white-50 small"><?= __('repayment_period') ?></label>
            <select class="form-select" id="hl-period">
              <option value="6"><?= sprintf(__('%d months'), 6) ?></option><option value="12" selected><?= sprintf(__('%d months'), 12) ?></option>
              <option value="18"><?= sprintf(__('%d months'), 18) ?></option><option value="24"><?= sprintf(__('%d months'), 24) ?></option><option value="36"><?= sprintf(__('%d months'), 36) ?></option>
            </select>
          </div>
          <div id="hl-result" class="alert rounded-3 d-none mb-3" style="background:rgba(245,166,35,.15);border:1px solid rgba(245,166,35,.3);color:#fff"></div>
          <button class="btn btn-bcps w-100" onclick="heroCalc()"><i class="fas fa-calculator me-2"></i><?= __('calculate') ?></button>
          <a href="<?= base_url ?>?p=apply" class="btn btn-link text-white-50 w-100 mt-2 small"><?= __('full_calculator_apply') ?> &rarr;</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Stats Strip -->
<section class="stats-section py-4">
  <div class="container">
    <div class="row text-center g-0">
      <div class="col-6 col-md-3">
        <div class="stat-box">
          <div class="stat-icon"><i class="fas fa-users"></i></div>
          <div class="stat-number counter" data-target="500">500+</div>
          <div class="stat-label"><?= __('active_members') ?></div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="stat-box">
          <div class="stat-icon"><i class="fas fa-hand-holding-usd"></i></div>
          <div class="stat-number">UGX 50M+</div>
          <div class="stat-label"><?= __('total_savings') ?></div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="stat-box">
          <div class="stat-icon"><i class="fas fa-percentage"></i></div>
          <div class="stat-number">12%</div>
          <div class="stat-label"><?= __('annual_rate') ?></div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="stat-box">
          <div class="stat-icon"><i class="fas fa-calendar-check"></i></div>
          <div class="stat-number"><?= __('years_of_service_val') ?></div>
          <div class="stat-label"><?= __('years_of_service') ?></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Why Choose Us -->
<section class="section-pad">
  <div class="container">
    <div class="text-center mb-5">
      <div class="section-badge"><i class="fas fa-star me-1"></i> <?= __('why_choose_us') ?></div>
      <h2 class="section-title"><?= __('makes_bcps_different') ?></h2>
      <div class="section-divider mx-auto"></div>
      <p class="text-muted mx-auto" style="max-width:560px"><?= __('community_of_trust') ?></p>
    </div>
    <div class="row g-4">
      <?php
      $why = [
        ['fas fa-shield-alt', __('fully_licensed'), __('fully_licensed_desc')],
        ['fas fa-piggy-bank', __('competitive_savings'), __('competitive_savings_desc')],
        ['fas fa-hand-holding-usd', __('affordable_loans'), __('affordable_loans_desc')],
        ['fas fa-users', __('community_owned'), __('community_owned_desc')],
        ['fas fa-headset', __('dedicated_support'), __('dedicated_support_desc')],
        ['fas fa-chart-line', __('financial_growth'), __('financial_growth_desc')],
      ];
      foreach($why as $w): ?>
      <div class="col-lg-4 col-md-6">
        <div class="service-card">
          <div class="service-icon"><i class="<?= $w[0] ?>"></i></div>
          <h5 class="mb-2"><?= $w[1] ?></h5>
          <p class="text-muted mb-0 small"><?= $w[2] ?></p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Our Services -->
<section class="section-pad section-light">
  <div class="container">
    <div class="text-center mb-5">
      <div class="section-badge"><i class="fas fa-cogs me-1"></i> <?= __('our_services') ?></div>
      <h2 class="section-title"><?= __('complete_financial_services') ?></h2>
      <div class="section-divider mx-auto"></div>
    </div>
    <div class="row g-4 align-items-center">
      <div class="col-lg-6">
        <div class="row g-4">
          <?php
          $displayProducts = !empty($products) ? array_slice($products, 0, 4) : [];
          if(empty($displayProducts)){
              $displayProducts = [
                ['name'=>__('savings_products'),'icon'=>'fas fa-piggy-bank','description'=>'Open a flexible savings account and earn competitive interest.','link'=>'?p=savings'],
                ['name'=>__('loan_products'),'icon'=>'fas fa-hand-holding-usd','description'=>'Borrow up to 3x your savings balance at 12% p.a.','link'=>'?p=loans'],
                ['name'=>__('shares'),'icon'=>'fas fa-chart-pie','description'=>'Purchase shares from UGX 10,000 each and earn annual dividends.','link'=>'?p=shares'],
                ['name'=>__('financial_literacy'),'icon'=>'fas fa-graduation-cap','description'=>'Free workshops, resources and guidance to help you grow.','link'=>'?p=literacy'],
              ];
          }
          foreach($displayProducts as $p): ?>
          <div class="col-6">
            <div class="service-card text-center py-4 h-100">
              <div class="service-icon mx-auto"><i class="<?= Security::e($p['icon']) ?>"></i></div>
              <h6 class="mb-1"><?= Security::e($p['name']) ?></h6>
              <p class="text-muted mb-2" style="font-size:12px"><?= Security::e($p['description'] ?? '') ?></p>
              <a href="<?= base_url . (!empty($p['link']) ? $p['link'] : '#') ?>" class="btn btn-bcps-primary btn-sm rounded-pill"><?= __('learn_more') ?></a>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="col-lg-6 ps-lg-5">
        <div class="section-badge"><i class="fas fa-clipboard-list me-1"></i> <?= __('how_to_join') ?></div>
        <h2 class="section-title mb-3"><?= __('simple_3_step') ?></h2>
        <div class="section-divider"></div>
        <?php
        $steps = [
          [__('step_1_title'), __('step_1_desc')],
          [__('step_2_title'), __('step_2_desc')],
          [__('step_3_title'), __('step_3_desc')],
        ];
        foreach(array_values($steps) as $i => $step): ?>
        <div class="d-flex gap-3 mb-4">
          <div class="step-circle flex-shrink-0" style="width:50px;height:50px;font-size:1.1rem;"><?= $i+1 ?></div>
          <div>
            <h6 class="mb-1"><?= $step[0] ?></h6>
            <p class="text-muted small mb-0"><?= $step[1] ?></p>
          </div>
        </div>
        <?php endforeach; ?>
        <a href="<?= base_url ?>?p=register" class="btn btn-bcps px-4 mt-2"><i class="fas fa-user-plus me-2"></i><?= __('join_now_free') ?></a>
      </div>
    </div>
  </div>
</section>

<!-- Upcoming Events -->
<?php if (!empty($featuredEvents)): ?>
<section class="section-pad">
  <div class="container">
    <div class="d-flex justify-content-between align-items-end mb-4 flex-wrap gap-2">
      <div>
        <div class="section-badge"><i class="fas fa-calendar-alt me-1"></i> <?= __('events') ?></div>
        <h2 class="section-title mb-0"><?= __('upcoming_events') ?></h2>
      </div>
      <a href="<?= base_url ?>?p=events" class="btn btn-bcps-primary btn-sm rounded-pill"><?= __('view_all_events') ?> <i class="fas fa-arrow-right ms-1"></i></a>
    </div>
    <div class="row g-4">
      <?php foreach($featuredEvents as $ev): ?>
      <div class="col-lg-4 col-md-6">
        <div class="event-card h-100">
          <?php if(!empty($ev['img_path'])): ?>
            <a href="<?= base_url ?>?p=event&id=<?= $ev['id'] ?>"><img src="<?= validate_image($ev['img_path']) ?>" class="event-card-img" alt="<?= Security::e($ev['title']) ?>"></a>
          <?php else: ?>
            <a href="<?= base_url ?>?p=event&id=<?= $ev['id'] ?>"><div class="event-card-img-placeholder"><i class="fas fa-calendar-star"></i></div></a>
          <?php endif; ?>
          <div class="p-4">
            <div class="d-flex gap-3 align-items-start">
              <div class="event-date-badge flex-shrink-0">
                <span class="day"><?= date('d', strtotime($ev['event_date'])) ?></span>
                <span class="month"><?= date('M', strtotime($ev['event_date'])) ?></span>
              </div>
              <div>
                <h6 class="mb-1"><a href="<?= base_url ?>?p=event&id=<?= $ev['id'] ?>" class="text-dark text-decoration-none"><?= Security::e($ev['title']) ?></a></h6>
                <div class="text-muted small"><i class="fas fa-map-marker-alt me-1"></i><?= Security::e($ev['location'] ?? 'TBA') ?></div>
              </div>
            </div>
            <p class="text-muted small mt-3 mb-0"><?= Security::e(substr($ev['description'] ?? '', 0, 100)) ?>...</p>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- Latest News -->
<?php if (!empty($latestBlogs)): ?>
<section class="section-pad section-light">
  <div class="container">
    <div class="d-flex justify-content-between align-items-end mb-4 flex-wrap gap-2">
      <div>
        <div class="section-badge"><i class="fas fa-newspaper me-1"></i> <?= __('news') ?></div>
        <h2 class="section-title mb-0"><?= __('latest_news') ?></h2>
      </div>
      <a href="<?= base_url ?>?p=blog" class="btn btn-bcps-primary btn-sm rounded-pill"><?= __('all_news') ?> <i class="fas fa-arrow-right ms-1"></i></a>
    </div>
    <div class="row g-4">
      <?php foreach($latestBlogs as $blog): ?>
      <div class="col-lg-4 col-md-6">
        <div class="blog-card h-100">
          <?php if(!empty($blog['banner_path'])): ?>
            <img src="<?= validate_image($blog['banner_path']) ?>" class="blog-card-img" alt="<?= Security::e($blog['title']) ?>">
          <?php else: ?>
            <div class="blog-card-img" style="background:linear-gradient(135deg,var(--primary),var(--primary-light));display:flex;align-items:center;justify-content:center;font-size:2.5rem;color:rgba(255,255,255,.3)"><i class="fas fa-newspaper"></i></div>
          <?php endif; ?>
          <div class="p-4">
            <span class="blog-category-badge mb-2 d-inline-block"><?= Security::e($blog['category'] ?? 'News') ?></span>
            <h6 class="mb-2"><?= Security::e($blog['title']) ?></h6>
            <p class="text-muted small mb-3"><?= Security::e(substr($blog['excerpt'] ?? '', 0, 100)) ?></p>
            <a href="<?= base_url ?>?p=post&slug=<?= Security::e($blog['slug']) ?>" class="btn btn-bcps-primary btn-sm rounded-pill"><?= __('read_more') ?> <i class="fas fa-arrow-right ms-1"></i></a>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- Testimonials -->
<section class="section-pad">
  <div class="container">
    <div class="text-center mb-5">
      <div class="section-badge"><i class="fas fa-quote-left me-1"></i> <?= __('testimonials') ?></div>
      <h2 class="section-title"><?= __('what_members_say') ?></h2>
      <div class="section-divider mx-auto"></div>
    </div>
    <div class="row g-4">
      <?php
      $testimonials = [
        [__('testimonial_1_name'), __('testimonial_1_role'), __('testimonial_1_text')],
        [__('testimonial_2_name'), __('testimonial_2_role'), __('testimonial_2_text')],
        [__('testimonial_3_name'), __('testimonial_3_role'), __('testimonial_3_text')],
      ];
      foreach($testimonials as $t): ?>
      <div class="col-lg-4 col-md-6">
        <div class="testimonial-card">
          <p class="text-muted mb-4 small">"<?= $t[2] ?>"</p>
          <div class="d-flex align-items-center gap-3">
            <div class="testimonial-avatar d-flex align-items-center justify-content-center bg-primary-dark text-white fw-700" style="width:48px;height:48px;border-radius:50%;border:3px solid var(--gold)"><?= strtoupper($t[0][0]) ?></div>
            <div>
              <div class="fw-700 small"><?= $t[0] ?></div>
              <div class="text-muted" style="font-size:12px"><?= $t[1] ?></div>
              <div class="text-gold" style="font-size:12px">★★★★★</div>
            </div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="section-pad section-light">
  <div class="container">
    <div class="cta-section">
      <div class="row align-items-center">
        <div class="col-lg-8">
          <div class="section-badge mb-3" style="background:rgba(245,166,35,.15);color:var(--gold)"><i class="fas fa-star me-1"></i> <?= __('ready_to_start') ?></div>
          <h2 class="text-white mb-2"><?= __('join_thousands') ?></h2>
          <p class="text-white-50 mb-0"><?= __('open_account_today') ?></p>
        </div>
        <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
          <a href="<?= base_url ?>?p=register" class="btn btn-bcps btn-lg px-5 me-2 mb-2"><i class="fas fa-user-plus me-2"></i><?= __('join_now') ?></a>
          <a href="<?= base_url ?>?p=contact" class="btn btn-bcps-outline btn-lg px-4 mb-2"><?= __('contact_us') ?></a>
        </div>
      </div>
    </div>
  </div>
</section>
