<?php
// Public Blog Post Detail View
$b = $post ?? null;
if(!$b): ?>
<div class="container py-5 text-center">
   <div class="icon-box-soft bg-light mx-auto mb-4"><i class="fas fa-search fs-2"></i></div>
   <h1 class="fw-800"><?= __('no_articles_found') ?></h1>
   <a href="<?= base_url ?>?p=blog" class="btn btn-bcps-outline rounded-pill mt-3"><?= __('back_to_blog') ?></a>
</div>
<?php return; endif; ?>

<!-- Page Header / Banner -->
<div class="page-header" style="background: linear-gradient(rgba(26,58,110,0.85), rgba(26,58,110,0.85)), url('<?= !empty($b['banner_path']) ? base_url . $b['banner_path'] : 'https://images.unsplash.com/photo-1512428559083-a401c4c8bf8c?ixlib=rb-1.2.1&auto=format&fit=crop&w=1200&q=80' ?>'); background-size: cover; background-position: center;">
  <div class="container text-center">
    <div class="hero-badge mb-3 shadow-sm"><i class="fas fa-newspaper"></i> <?= Security::e($b['category']) ?></div>
    <h1 class="page-header-title text-white mb-3"><?= Security::e($b['title']) ?></h1>
    <div class="d-flex justify-content-center gap-4 text-white-50 small mb-4 font-monospace">
       <span><i class="far fa-calendar-alt text-gold me-1"></i><?= date('F d, Y', strtotime($b['date_created'])) ?></span>
       <span><i class="far fa-user text-gold me-1"></i><?= Security::e($b['author_firstname'] ?? 'Admin') ?></span>
       <span><i class="far fa-eye text-gold me-1"></i><?= number_format($b['views']) ?> Reads</span>
    </div>
    <nav aria-label="breadcrumb" class="d-flex justify-content-center">
      <ol class="breadcrumb breadcrumb-bcps mb-0">
        <li class="breadcrumb-item"><a href="<?= base_url ?>"><?= __('home') ?></a></li>
        <li class="breadcrumb-item"><a href="<?= base_url ?>?p=blog"><?= __('news') ?></a></li>
        <li class="breadcrumb-item active" aria-current="page">Post</li>
      </ol>
    </nav>
  </div>
</div>

<div class="section-pad">
   <div class="container">
      <div class="row justify-content-center">
         <div class="col-lg-10 col-xl-8">
            <div class="blog-content lead text-muted lh-lg mb-5">
               <?= $b['content'] // Raw output as we expect HTML from admin editor ?>
            </div>
            
            <div class="service-card p-4 mt-5 bg-light border-0 shadow-bcps rounded-5 d-flex flex-column flex-md-row justify-content-between align-items-center gap-4">
               <div class="d-flex gap-3 align-items-center">
                  <div class="icon-box-soft bg-primary text-primary" style="width:60px;height:60px;">
                     <i class="fas fa-user-tie fs-4"></i>
                  </div>
                  <div>
                     <h6 class="mb-0 fw-800 text-primary-dark"><?= Security::e($b['author_firstname'].' '.$b['author_lastname']) ?></h6>
                     <p class="small text-muted mb-0">SACCO Communications Team</p>
                  </div>
               </div>
               
               <div class="d-flex flex-column align-items-center align-items-md-end">
                  <span class="text-muted small fw-800 text-uppercase ls-1 mb-2"><?= __('share_this_article') ?></span>
                  <div class="d-flex gap-2">
                     <a href="#" class="icon-box-soft bg-white text-primary shadow-sm hover-up border" style="width:40px;height:40px;"><i class="fab fa-facebook-f"></i></a>
                     <a href="#" class="icon-box-soft bg-white text-info shadow-sm hover-up border" style="width:40px;height:40px;"><i class="fab fa-twitter"></i></a>
                     <a href="#" class="icon-box-soft bg-white text-success shadow-sm hover-up border" style="width:40px;height:40px;"><i class="fab fa-whatsapp"></i></a>
                  </div>
               </div>
            </div>
            
            <div class="mt-5 text-center">
               <a href="<?= base_url ?>?p=blog" class="btn btn-bcps-outline px-5 py-3 rounded-pill fw-800"><i class="fas fa-chevron-left me-2"></i><?= __('back_to_blog') ?></a>
            </div>
         </div>
      </div>
   </div>
</div>
