<!-- Page Header -->
<div class="page-header">
  <div class="container text-center">
    <div class="hero-badge mb-3"><i class="fas fa-envelope"></i> <?= __('contact_us') ?></div>
    <h1 class="page-header-title text-white mb-3"><?= __('get_in_touch') ?></h1>
    <p class="lead text-white-50 mb-4"><?= __('how_can_we_help') ?></p>
    <nav aria-label="breadcrumb" class="d-flex justify-content-center">
      <ol class="breadcrumb breadcrumb-bcps mb-0">
        <li class="breadcrumb-item"><a href="<?= base_url ?>"><?= __('home') ?></a></li>
        <li class="breadcrumb-item active"><?= __('contact') ?></li>
      </ol>
    </nav>
  </div>
</div>

<div class="section-pad">
   <div class="container">
      <div class="row g-5 align-items-center">
         <div class="col-lg-5">
            <div class="section-badge mb-3">Contact Information</div>
            <h2 class="section-title mb-4">We are here to help you grow.</h2>
            <p class="text-muted lead mb-5">Have a question about membership? Or need help with your loan application? Reach out to our team today.</p>
            
            <div class="contact-info-list">
               <div class="service-card p-3 mb-3 d-flex align-items-center gap-4 border-0 shadow-bcps hover-up">
                  <div class="icon-box-soft bg-primary text-primary"><i class="fas fa-map-marker-alt"></i></div>
                  <div>
                     <h6 class="fw-800 mb-1 text-primary-dark"><?= __('head_office') ?></h6>
                     <p class="small text-muted mb-0"><?= Security::e($_settings->info('address')) ?></p>
                  </div>
               </div>
               
               <div class="service-card p-3 mb-3 d-flex align-items-center gap-4 border-0 shadow-bcps hover-up">
                  <div class="icon-box-soft bg-success text-success"><i class="fas fa-phone-alt"></i></div>
                  <div>
                     <h6 class="fw-800 mb-1 text-primary-dark"><?= __('phone_numbers') ?></h6>
                     <p class="small text-muted mb-0"><?= Security::e($_settings->info('phone')) ?></p>
                  </div>
               </div>
               
               <div class="service-card p-3 mb-3 d-flex align-items-center gap-4 border-0 shadow-bcps hover-up">
                  <div class="icon-box-soft bg-warning text-warning"><i class="fas fa-envelope"></i></div>
                  <div>
                     <h6 class="fw-800 mb-1 text-primary-dark"><?= __('email_address') ?></h6>
                     <p class="small text-muted mb-0"><?= Security::e($_settings->info('email')) ?></p>
                  </div>
               </div>
            </div>
            
                <div class="mt-5 p-4 bg-light rounded-5 border-start border-4 border-primary shadow-sm">
                   <h6 class="fw-800 mb-3 text-primary-dark"><i class="fas fa-clock me-2"></i>Our Office Hours</h6>
                   <div class="list-unstyled">
                      <div class="d-flex justify-content-between mb-2 small border-bottom pb-2"><span class="text-muted"><?= __('mon_fri') ?></span><span class="fw-800"><?= date("g:i A", strtotime($_settings->info('opening_time'))) ?> - <?= date("g:i A", strtotime($_settings->info('closing_time'))) ?></span></div>
                      <div class="d-flex justify-content-between mb-2 small border-bottom pb-2"><span class="text-muted">Saturday</span><span class="fw-800">8:00 AM - 1:00 PM</span></div>
                  <div class="d-flex justify-content-between mb-0 small"><span class="text-muted">Sunday</span><span class="text-danger fw-800">Closed</span></div>
               </div>
            </div>
         </div>
         
         <div class="col-lg-7">
            <div class="glass-card p-4 p-md-5 rounded-5 shadow-lg border-0">
               <h3 class="fw-800 mb-3 text-primary-dark"><?= __('send_us_message') ?></h3>
               <p class="text-muted mb-4"><?= __('contact_info_desc') ?></p>
               
               <form id="contactForm">
                  <input type="hidden" name="csrf_token" value="<?= Security::generateToken() ?>">
                  <div class="row g-4">
                     <div class="col-md-6">
                        <label class="form-label small fw-800 text-primary-dark">Full Name</label>
                        <div class="input-group-bcps">
                           <input type="text" name="name" class="form-control" placeholder="John Doe" required>
                        </div>
                     </div>
                     <div class="col-md-6">
                        <label class="form-label small fw-800 text-primary-dark">Phone Number</label>
                        <div class="input-group-bcps">
                           <input type="text" name="phone" class="form-control" placeholder="+256..." required>
                        </div>
                     </div>
                     <div class="col-12">
                        <label class="form-label small fw-800 text-primary-dark">Email Address (Optional)</label>
                        <div class="input-group-bcps">
                           <input type="email" name="email" class="form-control" placeholder="john@example.com">
                        </div>
                     </div>
                     <div class="col-12">
                        <label class="form-label small fw-800 text-primary-dark">Subject</label>
                        <div class="input-group-bcps">
                           <select name="subject" class="form-select">
                              <option>Membership Inquiry</option>
                              <option>Loan Application Help</option>
                              <option>Savings Account Inquiry</option>
                              <option>Technical Issue</option>
                              <option>General Feedback</option>
                           </select>
                        </div>
                     </div>
                     <div class="col-12">
                        <label class="form-label small fw-800 text-primary-dark">Message</label>
                        <div class="input-group-bcps">
                           <textarea name="message" class="form-control" rows="5" placeholder="How can we help you?" required></textarea>
                        </div>
                     </div>
                     <div class="col-12 mt-4">
                        <button type="submit" class="btn btn-bcps w-100 py-3 fw-800 shadow-sm"><?= __('send_message_now') ?></button>
                     </div>
                  </div>
               </form>
            </div>
         </div>
      </div>
   </div>
</div>

<!-- Map -->
<div class="section-pad p-0">
   <div class="container-fluid p-0">
      <div class="ratio ratio-21x9 shadow-sm" style="max-height:450px; border-top: 5px solid var(--primary);">
         <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15959.032124584!2d31.731776!3d-0.341491!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x19d9735d481fec8b%3A0xc074747514a601!2sMasaka%2C%20Uganda!5e0!3m2!1sen!2ske!4v1700000000000!5m2!1sen!2ske" loading="lazy"></iframe>
      </div>
   </div>
</div>

<script>
document.getElementById('contactForm').addEventListener('submit', function(ev){
  ev.preventDefault();
  var fd = new FormData(this);
  var btn = this.querySelector('button[type="submit"]');
  var originalText = btn.textContent;
  btn.disabled = true; btn.textContent = '<?= __('sending') ?>...';
  
  fetch('<?= base_url ?>?action=submit_contact', { method: 'POST', body: fd })
    .then(r => r.json())
    .then(d => {
      btn.disabled = false; btn.textContent = originalText;
      if(d.status === 'success'){
        alert('Thank you! Your message has been sent. We will contact you soon.');
        this.reset();
      } else {
        alert(d.msg || 'Error sending message. Please try again.');
      }
    });
});
</script>
