<!-- Page Header -->
<div class="page-header">
  <div class="container text-center">
    <div class="hero-badge mb-3"><i class="fas fa-graduation-cap"></i> <?= __('school_pay') ?></div>
    <h1 class="page-header-title text-white mb-3"><?= __('school_pay') ?></h1>
    <nav aria-label="breadcrumb" class="d-flex justify-content-center">
      <ol class="breadcrumb breadcrumb-bcps mb-0">
        <li class="breadcrumb-item"><a href="<?= base_url ?>"><?= __('home') ?></a></li>
        <li class="breadcrumb-item"><a href="<?= base_url ?>?p=services"><?= __('services') ?></a></li>
        <li class="breadcrumb-item active"><?= __('school_pay') ?></li>
      </ol>
    </nav>
  </div>
</div>

<!-- Intro -->
<section class="section-pad">
  <div class="container">
    <div class="row g-5 align-items-center">
      <div class="col-lg-6">
        <div class="section-badge"><?= __('education') ?></div>
        <h2 class="section-title mb-4"><?= __('school_pay') ?></h2>
        <div class="section-divider"></div>
        <p class="text-muted lead mb-4"><?= __('school_pay_desc') ?></p>
        <ul class="list-unstyled mb-4">
          <li class="mb-3"><i class="fas fa-check-circle text-success me-2"></i><?= __('school_pay_feature_1') ?></li>
          <li class="mb-3"><i class="fas fa-check-circle text-success me-2"></i><?= __('school_pay_feature_2') ?></li>
          <li class="mb-3"><i class="fas fa-check-circle text-success me-2"></i><?= __('school_pay_feature_3') ?></li>
          <li class="mb-3"><i class="fas fa-check-circle text-success me-2"></i><?= __('school_pay_feature_4') ?></li>
        </ul>
        <a href="<?= base_url ?>?p=apply" class="btn btn-bcps px-5"><?= __('loan_calculator') ?></a>
      </div>
      <div class="col-lg-6">
        <img src="https://images.unsplash.com/photo-1580582932707-520aed937b7b?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" class="img-fluid rounded-5 shadow-lg" alt="School Fees">
      </div>
    </div>
  </div>
</section>

<!-- How It Works -->
<section class="section-pad section-light">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="section-title"><?= __('how_it_works') ?></h2>
      <div class="section-divider mx-auto"></div>
    </div>
    <div class="row g-4 text-center">
      <div class="col-md-4">
        <div class="service-card hover-up">
          <div class="display-4 fw-900 text-primary mb-3">1</div>
          <h5 class="fw-800"><?= __('step_1_title') ?></h5>
          <p class="text-muted small"><?= __('step_1_desc') ?></p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="service-card hover-up">
          <div class="display-4 fw-900 text-success mb-3">2</div>
          <h5 class="fw-800"><?= __('school_pay_step2') ?></h5>
          <p class="text-muted small"><?= __('school_pay_step2_desc') ?></p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="service-card hover-up">
          <div class="display-4 fw-900 text-warning mb-3">3</div>
          <h5 class="fw-800"><?= __('school_pay_step3') ?></h5>
          <p class="text-muted small"><?= __('school_pay_step3_desc') ?></p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="section-pad bg-primary text-white text-center">
  <div class="container">
    <h2 class="fw-800 display-5 mb-4"><?= __('secure_childs_education') ?></h2>
    <a href="<?= base_url ?>?p=contact" class="btn btn-bcps px-5 py-3"><?= __('get_in_touch') ?></a>
  </div>
</section>
