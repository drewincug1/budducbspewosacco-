<!-- Page Header -->
<div class="page-header">
  <div class="container text-center">
    <div class="hero-badge mb-3"><i class="fas fa-newspaper"></i> <?= __('news_and_updates') ?></div>
    <h1 class="page-header-title text-white mb-3"><?= __('our_latest_news') ?></h1>
    <p class="lead text-white-50 mb-4"><?= __('stay_updated_with_sacco') ?></p>
    <nav aria-label="breadcrumb" class="d-flex justify-content-center">
      <ol class="breadcrumb breadcrumb-bcps mb-0">
        <li class="breadcrumb-item"><a href="<?= base_url ?>"><?= __('home') ?></a></li>
        <li class="breadcrumb-item active"><?= __('news') ?></li>
      </ol>
    </nav>
  </div>
</div>

<div class="section-pad">
   <div class="container">
      <div class="row g-4">
         <?php if(empty($blogs)): ?>
         <div class="col-12 text-center py-5">
            <div class="icon-box-soft bg-light mx-auto mb-4"><i class="fas fa-book-open fs-2"></i></div>
            <h4 class="text-muted fw-700"><?= __('no_articles_found') ?></h4>
         </div>
         <?php else: foreach($blogs as $b): ?>
         <div class="col-md-6 col-lg-4">
            <article class="service-card p-0 hover-up h-100 border-0 shadow-bcps overflow-hidden d-flex flex-column">
               <div class="position-relative">
                  <img src="<?= !empty($b['banner_path']) ? base_url . $b['banner_path'] : 'https://images.unsplash.com/photo-1512428559083-a401c4c8bf8c?ixlib=rb-1.2.1&auto=format&fit=crop&w=400&q=80' ?>" class="card-img-top" style="height:240px;object-fit:cover" alt="<?= Security::e($b['title']) ?>">
                  <div class="position-absolute top-0 start-0 m-3">
                     <span class="badge bg-primary rounded-pill px-3 py-2 shadow-sm" style="font-size:11px"><?= Security::e($b['category']) ?></span>
                  </div>
               </div>
               <div class="card-body p-4 flex-grow-1 d-flex flex-column">
                  <div class="d-flex align-items-center gap-3 mb-3 small text-muted font-monospace text-uppercase">
                     <span><i class="far fa-calendar-alt text-primary me-1"></i><?= date('M d, Y', strtotime($b['date_created'])) ?></span>
                     <span><i class="far fa-eye text-primary me-1"></i><?= number_format($b['views']) ?></span>
                  </div>
                  <h4 class="fw-800 mb-3 h5"><a href="<?= base_url ?>?p=post&slug=<?= $b['slug'] ?>" class="text-primary-dark text-decoration-none transition"><?= Security::e($b['title']) ?></a></h4>
                  <p class="text-muted small mb-4 flex-grow-1"><?= Security::e($b['excerpt'] ?: substr(strip_tags($b['content']), 0, 100)) ?>...</p>
                  <a href="<?= base_url ?>?p=post&slug=<?= $b['slug'] ?>" class="btn btn-bcps-outline btn-sm w-100 py-2"><?= __('read_full_article') ?> <i class="fas fa-arrow-right ms-2 small"></i></a>
               </div>
            </article>
         </div>
         <?php endforeach; endif; ?>
      </div>
   </div>
</div>
