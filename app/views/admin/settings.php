<?php
// Admin System Settings View
$s = $settings ?? [];
?>

<div class="row g-4">
  <div class="col-lg-8">
    <div class="admin-card">
      <div class="admin-card-header">
        <div class="fw-700">Site Information & Branding</div>
      </div>
      <div class="admin-card-body p-4">
        <form id="settingsForm">
          <input type="hidden" name="csrf_token" value="<?= Security::generateToken() ?>">
          <div class="row mb-3">
            <div class="col-md-7">
              <label class="form-label">Full Organization Name</label>
              <input type="text" name="name" class="form-control" value="<?= Security::e($s['name']) ?>" required>
            </div>
            <div class="col-md-5">
              <label class="form-label">Short Name / Initials</label>
              <input type="text" name="short_name" class="form-control" value="<?= Security::e($s['short_name']) ?>" required>
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label">Site Title (SEO)</label>
            <input type="text" name="title" class="form-control" value="<?= Security::e($s['title']) ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Slogan / Tagline</label>
            <input type="text" name="tagline" class="form-control" value="<?= Security::e($s['tagline']) ?>">
          </div>
          <div class="row mb-3">
            <div class="col-md-6">
              <label class="form-label">Official Email</label>
              <input type="email" name="email" class="form-control" value="<?= Security::e($s['email']) ?>" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Official Phone</label>
              <input type="text" name="phone" class="form-control" value="<?= Security::e($s['phone']) ?>" required>
            </div>
          </div>
          <div class="mb-4">
            <label class="form-label">Head Office Address</label>
            <textarea name="address" class="form-control" rows="3"><?= Security::e($s['address']) ?></textarea>
          </div>
          
          <h6 class="fw-700 mb-3 text-primary border-bottom pb-2">Social Media & Links</h6>
          <div class="row mb-3">
            <div class="col-md-6 mb-3">
              <label class="form-label">Facebook URL</label>
              <input type="text" name="facebook" class="form-control" value="<?= Security::e($s['facebook']) ?>">
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Twitter/X URL</label>
              <input type="text" name="twitter" class="form-control" value="<?= Security::e($s['twitter']) ?>">
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Instagram URL</label>
              <input type="text" name="instagram" class="form-control" value="<?= Security::e($s['instagram']) ?>">
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">WhatsApp Number</label>
              <input type="text" name="whatsapp" class="form-control" value="<?= Security::e($s['whatsapp']) ?>">
            </div>
          </div>

          <h6 class="fw-700 mb-3 text-primary border-bottom pb-2">SACCO Financial Parameters</h6>
          <div class="row mb-4">
            <div class="col-md-3 mb-3">
              <label class="form-label">Reg. Fee (UGX)</label>
              <input type="number" name="registration_fee" class="form-control" value="<?= $s['registration_fee'] ?>" required>
            </div>
            <div class="col-md-3 mb-3">
              <label class="form-label">Share Value (UGX)</label>
              <input type="number" name="share_value" class="form-control" value="<?= $s['share_value'] ?>" required>
            </div>
            <div class="col-md-3 mb-3">
              <label class="form-label">Loan Interest (%)</label>
              <input type="number" name="interest_rate" class="form-control" step="0.01" value="<?= $s['interest_rate'] ?>" required>
            </div>
            <div class="col-md-3 mb-3">
              <label class="form-label">Loan Multiplier</label>
              <input type="number" name="max_loan_multiplier" class="form-control" value="<?= $s['max_loan_multiplier'] ?>" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Branch Opening Time</label>
              <input type="time" name="opening_time" class="form-control" value="<?= Security::e($s['opening_time'] ?? '08:00') ?>" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Branch Closing Time</label>
              <input type="time" name="closing_time" class="form-control" value="<?= Security::e($s['closing_time'] ?? '17:00') ?>" required>
            </div>
          </div>
          <button type="submit" class="btn btn-primary px-5 rounded-pill fw-700 mt-2">Update Settings</button>
        </form>
      </div>
    </div>
  </div>
  
  <div class="col-lg-4">
    <div class="admin-card mb-4" style="background:#f8fafc">
      <div class="p-4">
        <h6 class="fw-700 mb-3">System Information</h6>
        <div class="d-flex justify-content-between mb-2 pb-2 border-bottom">
           <span class="text-muted small">PHP Version</span>
           <span class="fw-700 small"><?= PHP_VERSION ?></span>
        </div>
        <div class="d-flex justify-content-between mb-2 pb-2 border-bottom">
           <span class="text-muted small">Database</span>
           <span class="fw-700 small">MySQL (PDO)</span>
        </div>
        <div class="d-flex justify-content-between mb-2 pb-2 border-bottom">
           <span class="text-muted small">Server Time</span>
           <span class="fw-700 small"><?= date('H:i:s') ?></span>
        </div>
        <div class="d-flex justify-content-between mb-2 pb-2 border-bottom">
           <span class="text-muted small">Timezone</span>
           <span class="fw-700 small"><?= date_default_timezone_get() ?></span>
        </div>
      </div>
    </div>
    <div class="alert alert-warning border-0 rounded-4 px-4 py-4">
       <div class="fw-700 mb-2"><i class="fas fa-exclamation-triangle me-2"></i>Security Note</div>
       <p class="small mb-0">Changes to financial parameters (Interest Rate, Share Value) will only affect NEW records created after the update. Existing loans and transactions keep their original rates.</p>
    </div>
  </div>
</div>

<script>
document.getElementById('settingsForm').addEventListener('submit', function(ev){
  ev.preventDefault();
  var fd = new FormData(this);
  var btn = this.querySelector('button[type="submit"]');
  btn.disabled = true; btn.textContent = 'Updating...';
  fetch('<?= base_url ?>admin/?admin_action=save_settings', { method: 'POST', body: fd })
    .then(r => r.json())
    .then(d => {
      btn.disabled = false; btn.textContent = 'Update Settings';
      if(d.status === 'success'){ adminToast('Settings saved successfully!', 'success'); }
      else adminToast('Error saving settings.', 'error');
    });
});
</script>
