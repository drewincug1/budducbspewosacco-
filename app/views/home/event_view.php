<?php
// Public Event View Detail
$e = $event ?? null;
if(!$e): ?>
<div class="container py-5 text-center">
   <div class="icon-box-soft bg-light mx-auto mb-4"><i class="fas fa-exclamation-triangle fs-2"></i></div>
   <h1 class="fw-800">Event Not Found</h1>
   <a href="<?= base_url ?>?p=events" class="btn btn-bcps-outline rounded-pill mt-3">Back to Events</a>
</div>
<?php return; endif; ?>

<!-- Page Header -->
<div class="page-header">
  <div class="container text-center">
    <div class="hero-badge mb-3"><i class="fas fa-calendar-check"></i> Event Details</div>
    <h1 class="page-header-title text-white mb-3"><?= Security::e($e['title']) ?></h1>
    <nav aria-label="breadcrumb" class="d-flex justify-content-center">
      <ol class="breadcrumb breadcrumb-bcps mb-0">
        <li class="breadcrumb-item"><a href="<?= base_url ?>"><?= __('home') ?></a></li>
        <li class="breadcrumb-item"><a href="<?= base_url ?>?p=events"><?= __('events') ?></a></li>
        <li class="breadcrumb-item active" aria-current="page">Details</li>
      </ol>
    </nav>
  </div>
</div>

<div class="section-pad">
   <div class="container">
      <div class="row g-5">
         <div class="col-lg-8">
            <div class="service-card p-0 overflow-hidden border-0 shadow-bcps rounded-5 mb-5">
               <img src="<?= !empty($e['img_path']) ? base_url . $e['img_path'] : 'https://images.unsplash.com/photo-1540317580384-e5d418f60e44?ixlib=rb-1.2.1&auto=format&fit=crop&w=1200&q=80' ?>" class="img-fluid w-100" style="max-height: 500px; object-fit: cover;" alt="<?= Security::e($e['title']) ?>">
            </div>
            
            <div class="event-body">
               <div class="section-badge mb-3">About the Event</div>
               <div class="event-content lead text-muted lh-lg mb-5">
                  <?= nl2br(Security::e($e['description'])) ?>
               </div>
            </div>
         </div>
         
         <div class="col-lg-4">
            <div class="sticky-top" style="top:120px">
               <div class="service-card p-4 border-0 shadow-bcps mb-4">
                  <h5 class="fw-800 text-primary-dark mb-4 border-bottom pb-2">Event Schedule</h5>
                  
                  <div class="d-flex align-items-center gap-3 mb-4">
                     <div class="icon-box-soft bg-primary text-primary"><i class="far fa-calendar-alt"></i></div>
                     <div>
                        <label class="small text-muted text-uppercase fw-800 d-block mb-1">Date</label>
                        <div class="fw-800 text-primary-dark"><?= date('l, F d, Y', strtotime($e['event_date'])) ?></div>
                     </div>
                  </div>
                  
                  <div class="d-flex align-items-center gap-3 mb-4">
                     <div class="icon-box-soft bg-success text-success"><i class="far fa-clock"></i></div>
                     <div>
                        <label class="small text-muted text-uppercase fw-800 d-block mb-1">Time</label>
                        <div class="fw-800 text-primary-dark"><?= date('h:i A', strtotime($e['event_time'])) ?></div>
                     </div>
                  </div>
                  
                  <div class="d-flex align-items-center gap-3 mb-0">
                     <div class="icon-box-soft bg-warning text-warning"><i class="fas fa-map-marker-alt"></i></div>
                     <div>
                        <label class="small text-muted text-uppercase fw-800 d-block mb-1">Venue</label>
                        <div class="fw-800 text-primary-dark"><?= Security::e($e['location']) ?></div>
                     </div>
                  </div>
               </div>
               
               <div class="glass-card p-4 rounded-5 shadow-bcps border-0">
                  <h6 class="fw-800 text-primary-dark mb-3">RSVP to Attend</h6>
                  <p class="small text-muted mb-4">Confirm your presence by filling out the form below.</p>
                  
                  <form id="rsvpForm">
                     <input type="hidden" name="event_id" value="<?= $e['id'] ?>">
                     <input type="hidden" name="csrf_token" value="<?= Security::generateToken() ?>">
                     <div class="mb-3">
                        <div class="input-group-bcps">
                           <input type="text" name="name" class="form-control" placeholder="Your Name" required>
                        </div>
                     </div>
                     <div class="mb-3">
                        <div class="input-group-bcps">
                           <input type="text" name="phone" class="form-control" placeholder="Phone Number" required>
                        </div>
                     </div>
                     <button type="submit" class="btn btn-bcps w-100 py-3 fw-800 shadow-sm" id="rsvpBtn">Reserve a Spot</button>
                  </form>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>

<script>
document.getElementById('rsvpForm').addEventListener('submit', function(ev){
  ev.preventDefault();
  const btn = document.getElementById('rsvpBtn');
  const oldText = btn.textContent;
  btn.disabled = true;
  btn.textContent = 'Processing...';

  const fd = new FormData(this);
  fetch('<?= base_url ?>?action=rsvp', {
    method: 'POST',
    body: fd
  })
  .then(r => r.json())
  .then(d => {
    btn.disabled = false;
    btn.textContent = oldText;
    if(d.status === 'success'){
      alert(d.msg);
      this.reset();
    } else {
      alert(d.msg || 'An error occurred. Please try again.');
    }
  })
  .catch(err => {
    btn.disabled = false;
    btn.textContent = oldText;
    alert('Failed to connect to server.');
  });
});
</script>
