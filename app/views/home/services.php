<!-- Page Header with split-column photos like reference image -->
<div class="page-header overflow-hidden">
  <div class="row g-0 h-100 position-absolute top-0 start-0 w-100" style="z-index:0;opacity:0.2">
    <div class="col-4"><img src="https://images.unsplash.com/photo-1542744173-8e7e53415bb0?w=400&fit=crop" class="h-100 w-100" style="object-fit:cover"></div>
    <div class="col-4"><img src="https://images.unsplash.com/photo-1556742044-3c52d6e88c62?w=400&fit=crop" class="h-100 w-100" style="object-fit:cover"></div>
    <div class="col-4"><img src="https://images.unsplash.com/photo-1591605510006-895ee7ee0d60?w=400&fit=crop" class="h-100 w-100" style="object-fit:cover"></div>
  </div>
  <div class="container text-center position-relative" style="z-index:2">
    <div class="hero-badge mb-3"><i class="fas fa-concierge-bell"></i> <?= __('our_services') ?></div>
    <h1 class="page-header-title text-white mb-3"><?= __('our_products_and_services') ?></h1>
    <p class="lead text-white-50 mb-4"><?= __('products_services_desc') ?></p>
    <a href="<?= base_url ?>?p=contact" class="btn btn-bcps px-5"><?= __('get_in_touch') ?></a>
    <nav aria-label="breadcrumb" class="d-flex justify-content-center mt-4">
      <ol class="breadcrumb breadcrumb-bcps mb-0">
        <li class="breadcrumb-item"><a href="<?= base_url ?>"><?= __('home') ?></a></li>
        <li class="breadcrumb-item active"><?= __('services') ?></li>
      </ol>
    </nav>
  </div>
</div>

<!-- Icon Product Navigator -->
<section class="py-5 bg-white border-bottom shadow-sm">
  <div class="container">
    <div class="row g-0 justify-content-center text-center">
      <?php
      $displayProducts = !empty($products) ? $products : [];
      if(empty($displayProducts)){
          // Fallback if no products in DB
          $displayProducts = [
            ['name'=>'Savings','icon'=>'fas fa-piggy-bank','link'=>'?p=savings'],
            ['name'=>'Loans','icon'=>'fas fa-hand-holding-usd','link'=>'?p=loans'],
          ];
      }
      foreach($displayProducts as $p): ?>
      <div class="col-md-2 col-sm-4 col-6">
        <a href="<?= base_url . (!empty($p['link']) ? $p['link'] : '#') ?>" class="d-block p-4 text-decoration-none border-end service-nav-item hover-up h-100">
          <i class="<?= Security::e($p['icon']) ?> fs-2 text-primary mb-3 d-block"></i>
          <div class="fw-800 small text-primary-dark text-uppercase ls-1"><?= Security::e($p['name']) ?></div>
          <div class="small text-primary mt-2"><?= __('learn_more') ?> &rarr;</div>
        </a>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Agent Banking Feature -->
<section class="section-pad">
  <div class="container">
    <div class="row g-5 align-items-center">
      <div class="col-lg-5">
        <img src="https://images.unsplash.com/photo-1556742044-3c52d6e88c62?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" class="img-fluid rounded-5 shadow-lg" alt="Agent Banking">
      </div>
      <div class="col-lg-7">
        <div class="section-badge"><?= __('agent_banking') ?></div>
        <h2 class="section-title mb-4"><?= __('cente_agency_service') ?></h2>
        <div class="section-divider"></div>
        <p class="text-muted lead mb-4"><?= __('agent_banking_desc') ?></p>
        <ul class="list-unstyled">
          <li class="mb-3 d-flex gap-3"><i class="fas fa-check-circle text-success mt-1"></i><span><?= __('agent_deposit') ?></span></li>
          <li class="mb-3 d-flex gap-3"><i class="fas fa-check-circle text-success mt-1"></i><span><?= __('agent_repayment') ?></span></li>
        </ul>
        <a href="<?= base_url ?>?p=contact" class="btn btn-bcps px-5"><?= __('get_in_touch') ?></a>
      </div>
    </div>
  </div>
</section>

<!-- Buddu Msacco App Feature -->
<section class="section-pad section-light">
  <div class="container">
    <div class="row g-5 align-items-center">
      <div class="col-lg-7">
        <div class="section-badge"><?= __('mobile_banking') ?></div>
        <h2 class="section-title mb-4"><?= __('mobile_banking') ?></h2>
        <div class="section-divider"></div>
        <p class="text-muted lead mb-4"><?= __('mobile_banking_desc') ?></p>
        <div class="row g-3 mb-4">
          <div class="col-sm-6">
            <div class="d-flex gap-2 align-items-center"><i class="fas fa-check-circle text-primary"></i> <?= __('ussd_app_support') ?></div>
          </div>
          <div class="col-sm-6">
            <div class="d-flex gap-2 align-items-center"><i class="fas fa-check-circle text-primary"></i> <?= __('bill_payments') ?></div>
          </div>
          <div class="col-sm-6">
            <div class="d-flex gap-2 align-items-center"><i class="fas fa-check-circle text-primary"></i> <?= __('instant_transfers') ?></div>
          </div>
          <div class="col-sm-6">
            <div class="d-flex gap-2 align-items-center"><i class="fas fa-check-circle text-primary"></i> <?= __('agent_banking') ?></div>
          </div>
        </div>
        <div class="d-flex gap-3">
          <a href="<?= base_url ?>?p=mobile" class="btn btn-bcps px-4"><?= __('learn_more') ?></a>
          <a href="#" class="btn btn-bcps-outline px-4"><i class="fab fa-google-play me-2"></i>Play Store</a>
        </div>
      </div>
      <div class="col-lg-5">
        <img src="https://images.unsplash.com/photo-1563986768609-322da13575f3?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" class="img-fluid rounded-5 shadow-lg" alt="Buddu Msacco App">
      </div>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="section-pad bg-primary text-white text-center">
  <div class="container">
    <h2 class="fw-800 display-5 mb-4"><?= __('ready_to_start') ?></h2>
    <p class="lead mb-5 opacity-75"><?= __('join_thousands_desc') ?></p>
    <div class="d-flex justify-content-center gap-3 flex-wrap">
      <a href="<?= base_url ?>?p=register" class="btn btn-bcps px-5 py-3"><?= __('join_us_today') ?></a>
      <a href="<?= base_url ?>?p=contact" class="btn btn-bcps-outline px-5 py-3"><?= __('get_in_touch') ?></a>
    </div>
  </div>
</section>
