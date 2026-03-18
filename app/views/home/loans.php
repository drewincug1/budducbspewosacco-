<!-- Page Header -->
<div class="page-header">
  <div class="container text-center">
    <div class="hero-badge mb-3"><i class="fas fa-hand-holding-usd"></i> <?= __('loan_products') ?></div>
    <h1 class="page-header-title text-white mb-3"><?= __('loan_products') ?></h1>
    <nav aria-label="breadcrumb" class="d-flex justify-content-center">
      <ol class="breadcrumb breadcrumb-bcps mb-0">
        <li class="breadcrumb-item"><a href="<?= base_url ?>"><?= __('home') ?></a></li>
        <li class="breadcrumb-item"><a href="<?= base_url ?>?p=services"><?= __('services') ?></a></li>
        <li class="breadcrumb-item active"><?= __('loan_products') ?></li>
      </ol>
    </nav>
  </div>
</div>

<!-- Intro -->
<section class="section-pad">
  <div class="container">
    <div class="row g-5 align-items-center">
      <div class="col-lg-6 order-lg-2">
        <img src="https://images.unsplash.com/photo-1434626881859-194d67b2b86f?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" class="img-fluid rounded-5 shadow-lg" alt="Loans">
      </div>
      <div class="col-lg-6 order-lg-1">
        <div class="section-badge"><?= __('loan_products') ?></div>
        <h2 class="section-title mb-4"><?= __('loans_for_growth') ?></h2>
        <div class="section-divider"></div>
        <p class="text-muted lead mb-4"><?= __('loans_desc') ?></p>
        <div class="d-flex gap-3 flex-wrap">
          <a href="<?= base_url ?>?p=apply" class="btn btn-bcps px-4"><?= __('loan_calculator') ?></a>
          <a href="<?= base_url ?>?p=contact" class="btn btn-bcps-outline px-4"><?= __('get_in_touch') ?></a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Loan Types -->
<section class="section-pad section-light">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="section-title"><?= __('our_loan_types') ?></h2>
      <div class="section-divider mx-auto"></div>
    </div>
    <div class="row g-4">
      <?php
      $loanProducts = array_filter($products ?? [], fn($p) => ($p['category'] ?? '') === 'Loans');
      if(empty($loanProducts)){
          $loanProducts = [
            ['name'=>__('business_loans'),'icon'=>'fas fa-store','description'=>__('business_loans_detail'),'color'=>'primary'],
            ['name'=>__('agricultural_loans'),'icon'=>'fas fa-tractor','description'=>__('agri_loans_detail'),'color'=>'success'],
            ['name'=>__('boda_boda_loans'),'icon'=>'fas fa-bicycle','description'=>__('boda_loans_detail'),'color'=>'warning'],
            ['name'=>__('school_fees_loans'),'icon'=>'fas fa-graduation-cap','description'=>__('school_loans_detail'),'color'=>'info'],
            ['name'=>__('individual_loans'),'icon'=>'fas fa-user','description'=>__('individual_loans_detail'),'color'=>'primary'],
            ['name'=>__('salary_loans'),'icon'=>'fas fa-briefcase','description'=>__('salary_loans_detail'),'color'=>'success'],
            ['name'=>__('cmmf_group_loans'),'icon'=>'fas fa-users','description'=>__('cmmf_loans_detail'),'color'=>'warning'],
          ];
      }
      foreach($loanProducts as $l): ?>
      <div class="col-md-6 col-lg-4">
        <div class="service-card hover-up h-100">
          <div class="d-flex align-items-center gap-3 mb-3">
            <div class="service-icon bg-<?= $l['color'] ?? 'primary' ?>-soft text-<?= $l['color'] ?? 'primary' ?>"><i class="<?= Security::e($l['icon']) ?>"></i></div>
            <h5 class="fw-800 mb-0"><?= Security::e($l['name']) ?></h5>
          </div>
          <p class="text-muted small mb-0"><?= Security::e($l['description'] ?? '') ?></p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Rates & Terms -->
<section class="section-pad">
  <div class="container">
    <div class="row g-4 justify-content-center">
      <div class="col-md-4 text-center">
        <div class="service-card hover-up">
          <div class="display-4 fw-900 text-primary mb-2">12%</div>
          <div class="fw-700"><?= __('annual_rate') ?></div>
          <p class="small text-muted mb-0"><?= __('monthly_interest_rate_note') ?></p>
        </div>
      </div>
      <div class="col-md-4 text-center">
        <div class="service-card hover-up">
          <div class="display-4 fw-900 text-success mb-2">3x</div>
          <div class="fw-700"><?= __('loans_feature_2') ?></div>
          <p class="small text-muted mb-0"><?= __('loans_desc') ?></p>
        </div>
      </div>
      <div class="col-md-4 text-center">
        <div class="service-card hover-up">
          <div class="display-4 fw-900 text-warning mb-2">48h</div>
          <div class="fw-700"><?= __('fast_processing') ?></div>
          <p class="small text-muted mb-0"><?= __('fast_processing_desc') ?></p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="section-pad bg-primary text-white text-center">
  <div class="container">
    <h2 class="fw-800 display-5 mb-4"><?= __('apply_for_loan') ?></h2>
    <a href="<?= base_url ?>?p=apply" class="btn btn-bcps px-5 py-3"><?= __('loan_calculator') ?></a>
  </div>
</section>
