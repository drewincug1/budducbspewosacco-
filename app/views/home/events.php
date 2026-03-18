<?php
// Public Events List View
$events = $events ?? [];
?>

<!-- Page Header -->
<div class="page-header">
  <div class="container text-center">
    <div class="hero-badge mb-3"><i class="fas fa-calendar-alt"></i> <?= __('events_and_workshops') ?></div>
    <h1 class="page-header-title text-white mb-3"><?= __('events_and_workshops') ?></h1>
    <p class="lead text-white-50 mb-4"><?= __('join_us_community_growth') ?></p>
    <nav aria-label="breadcrumb" class="d-flex justify-content-center">
      <ol class="breadcrumb breadcrumb-bcps mb-0">
        <li class="breadcrumb-item"><a href="<?= base_url ?>"><?= __('home') ?></a></li>
        <li class="breadcrumb-item active"><?= __('events') ?></li>
      </ol>
    </nav>
  </div>
</div>

<div class="section-pad">
   <div class="container">
      <?php if(empty($events)): ?>
      <div class="text-center py-5">
         <div class="icon-box-soft bg-light mx-auto mb-4"><i class="fas fa-calendar-times fs-2"></i></div>
         <h4 class="text-muted fw-700"><?= __('no_upcoming_events') ?></h4>
      </div>
      <?php else: ?>
      <div class="row g-4">
         <?php foreach($events as $e): ?>
         <div class="col-lg-6">
            <div class="service-card p-0 hover-up h-100 d-flex flex-column flex-md-row overflow-hidden border-0 shadow-bcps">
               <div class="col-md-5 position-relative">
                  <img src="<?= !empty($e['img_path']) ? base_url . $e['img_path'] : 'https://images.unsplash.com/photo-1540317580384-e5d418f60e44?ixlib=rb-1.2.1&auto=format&fit=crop&w=400&q=80' ?>" class="h-100 w-100" style="object-fit:cover;min-height:250px">
                  <div class="position-absolute top-0 start-0 m-3">
                     <span class="badge bg-primary rounded-pill px-3 py-2 shadow-sm"><?= date('M d', strtotime($e['event_date'])) ?></span>
                  </div>
               </div>
               <div class="col-md-7 p-4 pt-md-5">
                  <div class="text-primary-dark fw-800 small text-uppercase ls-1 mb-2"><?= date('Y', strtotime($e['event_date'])) ?></div>
                  <h3 class="fw-800 h4 mb-3 text-primary-dark"><?= Security::e($e['title']) ?></h3>
                  <div class="d-flex flex-wrap gap-3 small text-muted mb-4">
                     <span class="d-flex align-items-center gap-1"><i class="far fa-clock text-primary"></i><?= date('h:i A', strtotime($e['event_time'])) ?></span>
                     <span class="d-flex align-items-center gap-1"><i class="fas fa-map-marker-alt text-primary"></i><?= Security::e($e['location']) ?></span>
                  </div>
                  <p class="small text-muted mb-4"><?= Security::e(substr(strip_tags($e['description']), 0, 100)) ?>...</p>
                  <a href="<?= base_url ?>?p=event&id=<?= $e['id'] ?>" class="btn btn-bcps btn-sm px-4"><?= __('rsvp_now') ?></a>
               </div>
            </div>
         </div>
         <?php endforeach; ?>
      </div>
      <?php endif; ?>
   </div>
</div>
