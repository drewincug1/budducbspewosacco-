<!-- Page Header -->
<div class="page-header">
  <div class="container text-center">
    <div class="hero-badge mb-3"><i class="fas fa-mobile-alt"></i> <?= __('mobile_banking') ?></div>
    <h1 class="page-header-title text-white mb-3"><?= __('mobile_banking') ?></h1>
    <nav aria-label="breadcrumb" class="d-flex justify-content-center">
      <ol class="breadcrumb breadcrumb-bcps mb-0">
        <li class="breadcrumb-item"><a href="<?= base_url ?>"><?= __('home') ?></a></li>
        <li class="breadcrumb-item"><a href="<?= base_url ?>?p=services"><?= __('services') ?></a></li>
        <li class="breadcrumb-item active"><?= __('mobile_banking') ?></li>
      </ol>
    </nav>
  </div>
</div>

<!-- Intro: Buddu Msacco App -->
<section class="section-pad">
  <div class="container">
    <div class="row g-5 align-items-center">
      <div class="col-lg-6 order-lg-2">
        <div class="position-relative">
          <img src="https://images.unsplash.com/photo-1563986768609-322da13575f3?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" class="img-fluid rounded-5 shadow-lg" alt="Buddu Msacco App">
          <div class="position-absolute bottom-0 start-0 m-4">
            <div class="glass-card p-3 rounded-4 shadow-lg d-flex align-items-center gap-3">
              <div class="icon-box-soft bg-primary text-white"><i class="fas fa-shield-alt"></i></div>
              <div class="fw-800 text-primary-dark small"><?= __('secure_banking') ?></div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-6 order-lg-1">
        <div class="section-badge"><?= __('mobile_banking') ?></div>
        <h2 class="section-title mb-4"><?= __('bank_on_the_go') ?></h2>
        <div class="section-divider"></div>
        <p class="text-muted lead mb-4"><?= __('mobile_banking_desc') ?></p>
        <div class="row g-3 mb-4">
          <?php
          $mobileFeatures = array_filter($products ?? [], fn($p) => in_array(($p['category'] ?? ''), ['Mobile', 'Other']));
          if(empty($mobileFeatures)){
              $mobileFeatures = [
                ['name'=>__('ussd_app_support'),'description'=>__('ussd_app_desc'),'color'=>'primary'],
                ['name'=>__('agent_banking'),'description'=>__('agent_banking_desc'),'color'=>'success'],
                ['name'=>__('instant_transfers'),'description'=>__('convenience_at_hand'),'color'=>'warning'],
                ['name'=>__('bill_payments'),'description'=>__('bill_payments_desc'),'color'=>'info'],
              ];
          }
          foreach($mobileFeatures as $f): ?>
          <div class="col-sm-6">
            <div class="p-3 bg-light rounded-4 hover-up border-start border-3 border-<?= $f['color'] ?? 'primary' ?>">
              <h6 class="fw-800 mb-1"><?= Security::e($f['name']) ?></h6>
              <p class="small text-muted mb-0"><?= Security::e($f['description'] ?? '') ?></p>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
        <div class="d-flex gap-3">
          <a href="#" class="btn btn-bcps px-4"><i class="fab fa-google-play me-2"></i>Play Store</a>
          <a href="#" class="btn btn-bcps-outline px-4"><i class="fab fa-apple me-2"></i>App Store</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Agent Banking -->
<section class="section-pad section-light">
  <div class="container">
    <div class="row g-5 align-items-center">
      <div class="col-lg-5">
        <img src="https://images.unsplash.com/photo-1556742044-3c52d6e88c62?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" class="img-fluid rounded-5 shadow-lg" alt="Agent Banking">
      </div>
      <div class="col-lg-7">
        <div class="section-badge"><?= __('agent_banking') ?></div>
        <h2 class="section-title mb-4"><?= __('agent_banking') ?></h2>
        <div class="section-divider"></div>
        <p class="text-muted lead mb-4"><?= __('agent_banking_desc') ?></p>
        <ul class="list-unstyled">
          <li class="mb-3 d-flex gap-3"><i class="fas fa-check-circle text-success mt-1"></i><span><?= __('agent_deposit') ?></span></li>
          <li class="mb-3 d-flex gap-3"><i class="fas fa-check-circle text-success mt-1"></i><span><?= __('agent_repayment') ?></span></li>
        </ul>
      </div>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="section-pad bg-primary text-white text-center">
  <div class="container">
    <h2 class="fw-800 display-5 mb-4"><?= __('bank_on_the_go') ?></h2>
    <a href="<?= base_url ?>?p=contact" class="btn btn-bcps px-5 py-3"><?= __('get_in_touch') ?></a>
  </div>
</section>
