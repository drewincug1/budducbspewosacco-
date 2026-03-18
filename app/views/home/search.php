<div class="py-5 bg-light">
   <div class="container py-lg-4">
      <div class="mb-5">
         <h1 class="fw-800">Search Results for "<span class="text-primary"><?= Security::e($term) ?></span>"</h1>
         <p class="text-muted">We found the following records matching your query.</p>
      </div>

      <?php if(empty($results['events']) && empty($results['blogs'])): ?>
      <div class="text-center py-5">
         <img src="https://cdn-icons-png.flaticon.com/512/6134/6134065.png" style="width:150px;opacity:0.2" class="mb-4">
         <h3 class="text-muted">No matches found.</h3>
         <p>Try searching for different keywords or categories.</p>
         <a href="<?= base_url ?>" class="btn btn-primary rounded-pill px-4">Back to Home</a>
      </div>
      <?php else: ?>
         
         <?php if(!empty($results['blogs'])): ?>
         <h4 class="fw-800 mb-4 border-bottom pb-2">In News & Blog</h4>
         <div class="row g-4 mb-5">
            <?php foreach($results['blogs'] as $b): ?>
            <div class="col-md-6 col-lg-4">
               <div class="card border-0 shadow-sm h-100 p-3 rounded-4">
                  <h6 class="fw-700 mb-2"><a href="<?= base_url ?>?page=blog_post&slug=<?= $b['slug'] ?>" class="text-dark"><?= Security::e($b['title']) ?></a></h6>
                  <p class="small text-muted mb-0"><?= Security::e(substr(strip_tags($b['content']), 0, 80)) ?>...</p>
               </div>
            </div>
            <?php endforeach; ?>
         </div>
         <?php endif; ?>

         <?php if(!empty($results['events'])): ?>
         <h4 class="fw-800 mb-4 border-bottom pb-2">In Events</h4>
         <div class="row g-4 mb-5">
            <?php foreach($results['events'] as $e): ?>
            <div class="col-md-6 col-lg-4">
               <div class="card border-0 shadow-sm h-100 p-3 rounded-4 bg-primary text-white">
                  <h6 class="fw-700 mb-2 text-white"><a href="<?= base_url ?>?page=event&id=<?= $e['id'] ?>" class="text-white"><?= Security::e($e['title']) ?></a></h6>
                  <p class="small mb-0 opacity-75"><?= date('M d, Y', strtotime($e['event_date'])) ?> | <?= Security::e($e['location']) ?></p>
               </div>
            </div>
            <?php endforeach; ?>
         </div>
         <?php endif; ?>

      <?php endif; ?>
   </div>
</div>
