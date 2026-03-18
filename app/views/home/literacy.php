<!-- Page Header -->
<div class="page-header">
  <div class="container text-center">
    <div class="hero-badge mb-3"><i class="fas fa-chalkboard-teacher"></i> <?= __('financial_literacy') ?></div>
    <h1 class="page-header-title text-white mb-3"><?= __('financial_literacy') ?></h1>
    <nav aria-label="breadcrumb" class="d-flex justify-content-center">
      <ol class="breadcrumb breadcrumb-bcps mb-0">
        <li class="breadcrumb-item"><a href="<?= base_url ?>"><?= __('home') ?></a></li>
        <li class="breadcrumb-item"><a href="<?= base_url ?>?p=services"><?= __('services') ?></a></li>
        <li class="breadcrumb-item active"><?= __('financial_literacy') ?></li>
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
        <h2 class="section-title mb-4"><?= __('financial_literacy') ?></h2>
        <div class="section-divider"></div>
        <p class="text-muted lead mb-4"><?= __('financial_literacy_desc') ?></p>
        <div class="card border-0 bg-primary text-white p-4 rounded-4">
          <div class="d-flex gap-3">
            <i class="fas fa-quote-left display-6 opacity-25"></i>
            <p class="mb-0 lead italic"><?= __('literacy_quote') ?></p>
          </div>
        </div>
      </div>
      <div class="col-lg-6">
        <img src="https://images.unsplash.com/photo-1591605510006-895ee7ee0d60?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" class="img-fluid rounded-5 shadow-lg" alt="Financial Literacy">
      </div>
    </div>
  </div>
</section>

<!-- Programs -->
<section class="section-pad section-light">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="section-title"><?= __('our_programs') ?></h2>
      <div class="section-divider mx-auto"></div>
    </div>
    <div class="row g-4">
      <?php
      $literacyProducts = array_filter($products ?? [], fn($p) => ($p['category'] ?? '') === 'Literacy');
      if(empty($literacyProducts)){
          $literacyProducts = [
            ['name'=>__('financial_training'),'icon'=>'fas fa-chalkboard-teacher','description'=>__('financial_training_desc'),'color'=>'bg-primary'],
            ['name'=>__('agri_advisory'),'icon'=>'fas fa-tractor','description'=>__('agri_advisory_desc'),'color'=>'bg-success'],
            ['name'=>__('business_training'),'icon'=>'fas fa-chart-bar','description'=>__('business_training_desc'),'color'=>'bg-warning'],
            ['name'=>__('group_empowerment'),'icon'=>'fas fa-hands-helping','description'=>__('group_empowerment_desc'),'color'=>'bg-info'],
          ];
      }
      foreach($literacyProducts as $p): ?>
      <div class="col-md-6">
        <div class="service-card hover-up h-100">
          <div class="service-icon <?= $p['color'] ?? 'bg-primary' ?> text-white mb-4"><i class="<?= Security::e($p['icon']) ?>"></i></div>
          <h4 class="fw-800 mb-3"><?= Security::e($p['name']) ?></h4>
          <p class="text-muted"><?= Security::e($p['description'] ?? '') ?></p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="section-pad bg-primary text-white text-center">
  <div class="container">
    <h2 class="fw-800 display-5 mb-4"><?= __('join_next_training') ?></h2>
    <a href="<?= base_url ?>?p=events" class="btn btn-bcps px-5 py-3"><?= __('view_all_events') ?></a>
  </div>
</section>
