<!-- Page Header -->
<div class="page-header">
  <div class="container">
    <div class="text-center">
      <div class="hero-badge mb-3"><i class="fas fa-info-circle"></i> <?= __('about_us') ?></div>
      <h1 class="page-header-title text-white mb-3"><?= __('empowering_buddu') ?></h1>
      <nav aria-label="breadcrumb" class="d-flex justify-content-center">
        <ol class="breadcrumb breadcrumb-bcps mb-0">
          <li class="breadcrumb-item"><a href="<?= base_url ?>"><?= __('home') ?></a></li>
          <li class="breadcrumb-item active" aria-current="page"><?= __('about_us') ?></li>
        </ol>
      </nav>
    </div>
  </div>
</div>

<!-- Corporate Background & Purpose -->
<section class="section-pad">
  <div class="container">
    <div class="row g-5 align-items-center">
      <div class="col-lg-6">
        <div class="section-badge"><?= __('since_2018') ?></div>
        <h2 class="section-title mb-4"><?= __('corporate_background') ?></h2>
        <div class="section-divider"></div>
        <p class="text-muted lead mb-4"><?= __('corporate_background_desc') ?></p>
        
        <div class="p-4 bg-light rounded-4 border-start border-4 border-primary">
          <h4 class="fw-700 mb-2"><?= __('our_purpose') ?></h4>
          <p class="text-muted mb-0 small"><?= __('our_purpose_desc') ?></p>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="position-relative">
          <div class="card border-0 shadow-lg rounded-5 overflow-hidden rotate-3-hover transition-all">
            <img src="<?= base_url ?>assets/img/masaka/community.png" class="img-fluid" alt="Masaka Community">
          </div>
          <div class="position-absolute -bottom-10 -left-10 bg-gold p-4 rounded-4 shadow-lg d-none d-md-block counter-box" style="z-index:10">
             <div class="h2 fw-800 text-primary-dark mb-0"><?= __('years_of_service_val') ?></div>
             <div class="small fw-700 text-uppercase letter-spacing-1"><?= __('years_of_service') ?></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Strategic Direction -->
<section class="section-pad section-light">
  <div class="container">
    <div class="text-center mb-5">
      <div class="section-badge"><?= __('strategic_direction') ?></div>
      <h2 class="section-title"><?= __('vision') ?> & <?= __('mission') ?></h2>
      <div class="section-divider mx-auto"></div>
    </div>
    <div class="row g-4">
      <div class="col-md-6">
        <div class="service-card text-center">
          <div class="service-icon mx-auto bg-primary text-white"><i class="fas fa-eye"></i></div>
          <h3 class="fw-800 mb-3"><?= __('vision') ?></h3>
          <p class="text-muted"><?= __('vision_desc') ?></p>
        </div>
      </div>
      <div class="col-md-6">
        <div class="service-card text-center">
          <div class="service-icon mx-auto bg-primary text-white"><i class="fas fa-bullseye"></i></div>
          <h3 class="fw-800 mb-3"><?= __('mission') ?></h3>
          <p class="text-muted"><?= __('mission_desc') ?></p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Core Values -->
<section class="section-pad">
  <div class="container">
    <div class="text-center mb-5">
      <div class="section-badge"><?= __('core_values') ?></div>
      <h2 class="section-title"><?= __('core_values_desc') ?></h2>
      <div class="section-divider mx-auto"></div>
    </div>
    <div class="row g-4">
      <?php
      $values = [
        ['fas fa-users-cog', 'self_help', 'self_help_desc'],
        ['fas fa-user-shield', 'self_responsibility', 'self_responsibility_desc'],
        ['fas fa-door-open', 'openness', 'openness_desc'],
        ['fas fa-handshake', 'solidarity', 'solidarity_desc'],
        ['fas fa-equals', 'equality', 'equality_desc'],
        ['fas fa-balance-scale', 'equity', 'equity_desc'],
      ];
      foreach($values as $v): ?>
      <div class="col-lg-4 col-md-6">
        <div class="service-card">
          <div class="service-icon bg-primary-soft text-primary"><i class="<?= $v[0] ?>"></i></div>
          <h5 class="fw-800 mb-2"><?= __($v[1]) ?></h5>
          <p class="text-muted small mb-0"><?= __($v[2]) ?></p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Impact & Affiliates -->
<section class="section-pad section-light">
  <div class="container">
    <div class="cta-section mb-5">
      <div class="row align-items-center g-5">
        <div class="col-lg-8">
          <h2 class="text-white fw-800 mb-4"><?= __('impact_and_strategic_direction') ?></h2>
          <p class="lead text-white-50 mb-0"><?= __('impact_desc') ?></p>
        </div>
        <div class="col-lg-4 text-center">
          <img src="<?= base_url ?>assets/img/masaka/market.png" class="img-fluid rounded-4 shadow-lg rotate-3-hover transition-all" alt="Masaka Market">
        </div>
      </div>
    </div>

    <div class="text-center mb-5 mt-5">
      <div class="section-badge"><?= __('our_affiliates') ?></div>
      <h2 class="section-title"><?= __('affiliates_desc') ?></h2>
      <div class="section-divider mx-auto"></div>
    </div>
    <div class="row g-4 justify-content-center">
      <?php
      $affiliates = [
        'Buganda Kingdom', 'CBS FM', 'BBS Terefayina', 'CBS PEWOSA NGO', 'Abeeterekera Union', 'CBS PEWOSA Eyeeterekera Sacco'
      ];
      foreach($affiliates as $aff): ?>
      <div class="col-6 col-md-4 col-lg-2">
        <div class="affiliate-card grayscale-hover">
          <div class="fw-800 small text-primary-dark text-uppercase"><?= $aff ?></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Branch Network -->
<section class="section-pad" id="branches">
  <div class="container">
    <div class="text-center mb-5">
      <div class="section-badge"><?= __('our_branch_network') ?></div>
      <h2 class="section-title"><?= __('our_branch_network') ?></h2>
      <div class="section-divider mx-auto"></div>
      <p class="text-muted lead max-w-800 mx-auto"><?= __('branch_network_desc') ?></p>
    </div>
    
    <div class="row g-4">
      <?php
      $branches = [
        ['masaka_branch', 'masaka_branch_desc', 'fas fa-landmark'],
        ['kalisizo_branch', 'kalisizo_branch_desc', 'fas fa-building'],
        ['lukaya_branch', 'lukaya_branch_desc', 'fas fa-building'],
        ['bukomansimbi_branch', 'bukomansimbi_branch_desc', 'fas fa-building'],
        ['mbirizi_branch', 'mbirizi_branch_desc', 'fas fa-building'],
        ['bunaddu_branch', 'bunaddu_branch_desc', 'fas fa-building'],
        ['sanje_branch', 'sanje_branch_desc', 'fas fa-building'],
        ['kyamulibwa_branch', 'kyamulibwa_branch_desc', 'fas fa-building'],
        ['kiwangala_branch', 'kiwangala_branch_desc', 'fas fa-building'],
      ];
      foreach($branches as $b): ?>
      <div class="col-lg-4 col-md-6">
        <div class="service-card hover-up">
          <div class="d-flex align-items-center gap-3 mb-3">
            <div class="icon-box-soft bg-primary-soft text-primary"><i class="<?= $b[2] ?>"></i></div>
            <h5 class="fw-800 mb-0"><?= __($b[0]) ?></h5>
          </div>
          <p class="text-muted small mb-0"><?= __($b[1]) ?></p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Contact Info -->
<section class="section-pad">
  <div class="container">
     <div class="row justify-content-center">
        <div class="col-lg-10">
           <div class="bg-primary-dark text-white p-5 rounded-5 shadow-lg text-center position-relative overflow-hidden">
              <div class="position-relative z-index-2">
                <h2 class="fw-800 h1 mb-4"><?= __('visit_head_office') ?></h2>
                <p class="lead mb-2"><?= Security::e($_settings->info('address')) ?></p>
                <p class="mb-4 fw-bold text-gold"><?= __('sacco_reg_no') ?></p>
                <div class="d-flex flex-wrap justify-content-center gap-4">
                   <div class="d-flex align-items-center gap-2"><i class="fas fa-phone-alt text-gold"></i> <?= Security::e($_settings->info('phone')) ?></div>
                   <div class="d-flex align-items-center gap-2"><i class="fas fa-envelope text-gold"></i> <?= Security::e($_settings->info('email')) ?></div>
                </div>
              </div>
              <div class="position-absolute top-0 right-0 p-5 opacity-10">
                <i class="fas fa-map-marked-alt display-1"></i>
              </div>
           </div>
        </div>
     </div>
  </div>
</section>
