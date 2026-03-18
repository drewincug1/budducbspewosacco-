<!-- Page Header -->
<div class="page-header">
  <div class="container text-center">
    <div class="hero-badge mb-3"><i class="fas fa-map-marker-alt"></i> <?= __('our_offices') ?></div>
    <h1 class="page-header-title text-white mb-3"><?= __('our_branch_network') ?></h1>
    <nav aria-label="breadcrumb" class="d-flex justify-content-center">
      <ol class="breadcrumb breadcrumb-bcps mb-0">
        <li class="breadcrumb-item"><a href="<?= base_url ?>"><?= __('home') ?></a></li>
        <li class="breadcrumb-item active" aria-current="page"><?= __('our_offices') ?></li>
      </ol>
    </nav>
  </div>
</div>

<!-- Intro -->
<section class="section-pad section-light">
  <div class="container">
    <div class="row g-5 align-items-center">
      <div class="col-lg-6">
        <div class="section-badge"><?= __('our_branch_network') ?></div>
        <h2 class="section-title mb-4"><?= __('our_offices') ?></h2>
        <div class="section-divider"></div>
        <p class="text-muted lead mb-4"><?= __('branch_network_desc') ?></p>
        <div class="d-flex gap-4 mb-3">
          <div class="d-flex align-items-center gap-2">
            <div class="icon-box-soft bg-primary-soft text-primary"><i class="fas fa-code-branch"></i></div>
            <div><span class="fw-800 display-6 text-primary">9</span><br><span class="small text-muted"><?= __('our_offices') ?></span></div>
          </div>
          <div class="d-flex align-items-center gap-2">
            <div class="icon-box-soft bg-success-soft text-success"><i class="fas fa-map"></i></div>
            <div><span class="fw-800 display-6 text-success">5+</span><br><span class="small text-muted">Districts</span></div>
          </div>
        </div>
        <a href="<?= base_url ?>?p=contact" class="btn btn-bcps px-4"><?= __('get_in_touch') ?></a>
      </div>
      <div class="col-lg-6">
        <img src="https://images.unsplash.com/photo-1497366811353-6870744d04b2?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" class="img-fluid rounded-5 shadow-lg" alt="Our Offices">
      </div>
    </div>
  </div>
</section>

<!-- Branch Cards -->
<section class="section-pad">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="section-title"><?= __('our_branch_network') ?></h2>
      <div class="section-divider mx-auto"></div>
    </div>

    <div class="row g-4">
      <?php
      $branches = [
        [
          'name_key' => 'masaka_branch',
          'desc_key' => 'masaka_branch_desc',
          'icon'     => 'fas fa-landmark',
          'color'    => 'primary',
          'extra'    => [
            'Email: info@buddupewosacco.com',
            'Tel: +256 708 882 921',
            'www.buddupewosacco.com',
          ],
          'social'   => true,
        ],
        ['name_key' => 'kalisizo_branch',     'desc_key' => 'kalisizo_branch_desc',     'icon' => 'fas fa-building', 'color' => 'success', 'extra' => [], 'social' => false],
        ['name_key' => 'lukaya_branch',        'desc_key' => 'lukaya_branch_desc',        'icon' => 'fas fa-building', 'color' => 'info',    'extra' => [], 'social' => false],
        ['name_key' => 'bukomansimbi_branch',  'desc_key' => 'bukomansimbi_branch_desc',  'icon' => 'fas fa-building', 'color' => 'warning', 'extra' => [], 'social' => false],
        ['name_key' => 'mbirizi_branch',       'desc_key' => 'mbirizi_branch_desc',       'icon' => 'fas fa-building', 'color' => 'success', 'extra' => [], 'social' => false],
        ['name_key' => 'bunaddu_branch',       'desc_key' => 'bunaddu_branch_desc',       'icon' => 'fas fa-building', 'color' => 'primary', 'extra' => [], 'social' => false],
        ['name_key' => 'sanje_branch',         'desc_key' => 'sanje_branch_desc',         'icon' => 'fas fa-building', 'color' => 'info',    'extra' => [], 'social' => false],
        ['name_key' => 'kyamulibwa_branch',    'desc_key' => 'kyamulibwa_branch_desc',    'icon' => 'fas fa-building', 'color' => 'warning', 'extra' => [], 'social' => false],
        ['name_key' => 'kiwangala_branch',     'desc_key' => 'kiwangala_branch_desc',     'icon' => 'fas fa-building', 'color' => 'success', 'extra' => [], 'social' => false],
      ];
      foreach($branches as $b): ?>
      <div class="col-lg-4 col-md-6">
        <div class="service-card hover-up h-100 border-top border-<?= $b['color'] ?> border-4">
          <div class="d-flex align-items-center gap-3 mb-3">
            <div class="service-icon bg-<?= $b['color'] ?>-soft text-<?= $b['color'] ?>">
              <i class="<?= $b['icon'] ?>"></i>
            </div>
            <h5 class="fw-800 mb-0"><?= __($b['name_key']) ?></h5>
          </div>
          <p class="text-muted small mb-3"><?= __($b['desc_key']) ?></p>
          <?php if (!empty($b['extra'])): ?>
          <ul class="list-unstyled small border-top pt-3">
            <?php foreach($b['extra'] as $info): ?>
            <li class="mb-1 text-muted"><i class="fas fa-chevron-right text-primary me-1 small"></i><?= $info ?></li>
            <?php endforeach; ?>
          </ul>
          <?php endif; ?>
          <?php if ($b['social']): ?>
          <div class="d-flex gap-2 mt-3 flex-wrap">
            <a href="#" class="social-icon social-icon--sm"><i class="fab fa-facebook-f"></i></a>
            <a href="#" class="social-icon social-icon--sm"><i class="fab fa-instagram"></i></a>
            <a href="#" class="social-icon social-icon--sm"><i class="fab fa-twitter"></i></a>
            <a href="#" class="social-icon social-icon--sm"><i class="fab fa-linkedin-in"></i></a>
            <a href="#" class="social-icon social-icon--sm"><i class="fab fa-tiktok"></i></a>
          </div>
          <?php endif; ?>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="section-pad bg-primary text-white text-center">
  <div class="container">
    <h2 class="fw-800 display-5 mb-4"><?= __('visit_head_office') ?></h2>
    <p class="lead mb-5 opacity-75"><?= __('meeru_building') ?> &bull; <?= __('po_box') ?></p>
    <div class="d-flex justify-content-center gap-3 flex-wrap">
      <a href="tel:+256708882921" class="btn btn-bcps px-5 py-3"><i class="fas fa-phone-alt me-2"></i>+256 708 882 921</a>
      <a href="<?= base_url ?>?p=contact" class="btn btn-bcps-outline px-5 py-3"><?= __('get_in_touch') ?></a>
    </div>
  </div>
</section>
