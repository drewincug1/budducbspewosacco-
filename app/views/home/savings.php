<!-- Page Header -->
<div class="page-header">
  <div class="container text-center">
    <div class="hero-badge mb-3"><i class="fas fa-piggy-bank"></i> <?= __('savings_products') ?></div>
    <h1 class="page-header-title text-white mb-3"><?= __('savings_products') ?></h1>
    <nav aria-label="breadcrumb" class="d-flex justify-content-center">
      <ol class="breadcrumb breadcrumb-bcps mb-0">
        <li class="breadcrumb-item"><a href="<?= base_url ?>"><?= __('home') ?></a></li>
        <li class="breadcrumb-item"><a href="<?= base_url ?>?p=services"><?= __('services') ?></a></li>
        <li class="breadcrumb-item active"><?= __('savings_products') ?></li>
      </ol>
    </nav>
  </div>
</div>

<!-- Intro -->
<section class="section-pad">
  <div class="container">
    <div class="row g-5 align-items-center">
      <div class="col-lg-6">
        <div class="section-badge"><?= __('savings_products') ?></div>
        <h2 class="section-title mb-4"><?= __('grow_with_us') ?></h2>
        <div class="section-divider"></div>
        <p class="text-muted lead mb-4"><?= __('savings_intro_desc') ?></p>
        <a href="<?= base_url ?>?p=contact" class="btn btn-bcps px-5"><?= __('open_account') ?></a>
      </div>
      <div class="col-lg-6">
        <img src="https://images.unsplash.com/photo-1579621970795-87facc2f976d?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" class="img-fluid rounded-5 shadow-lg" alt="Savings">
      </div>
    </div>
  </div>
</section>

<!-- Products -->
<section class="section-pad section-light">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="section-title"><?= __('our_savings_products') ?></h2>
      <div class="section-divider mx-auto"></div>
    </div>
    <div class="row g-4">
      <?php
      $savingsProducts = array_filter($products ?? [], fn($p) => ($p['category'] ?? '') === 'Savings');
      if(empty($savingsProducts)){
          $savingsProducts = [
            ['name'=>__('group_savings'),'icon'=>'fas fa-users','description'=>__('group_savings_detail'),'color'=>'bg-success'],
            ['name'=>__('fixed_deposits'),'icon'=>'fas fa-lock','description'=>__('fixed_deposits_detail'),'color'=>'bg-primary'],
            ['name'=>__('individual_savings'),'icon'=>'fas fa-user','description'=>__('individual_savings_detail'),'color'=>'bg-info'],
            ['name'=>__('shares_buying'),'icon'=>'fas fa-chart-line','description'=>__('shares_buying_detail'),'color'=>'bg-warning'],
          ];
      }
      foreach($savingsProducts as $p): ?>
      <div class="col-md-6 col-lg-3">
        <div class="service-card text-center hover-up h-100">
          <div class="service-icon mx-auto <?= $p['color'] ?? 'bg-primary' ?> text-white mb-4"><i class="<?= Security::e($p['icon']) ?>"></i></div>
          <h5 class="fw-800 mb-2"><?= Security::e($p['name']) ?></h5>
          <p class="text-muted small"><?= Security::e($p['description'] ?? '') ?></p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="section-pad bg-success text-white text-center">
  <div class="container">
    <h2 class="fw-800 display-5 mb-4"><?= __('start_saving_today') ?></h2>
    <p class="lead mb-5 opacity-75"><?= __('open_account_today') ?></p>
    <a href="<?= base_url ?>?p=contact" class="btn btn-bcps px-5 py-3"><?= __('open_account') ?></a>
  </div>
</section>
