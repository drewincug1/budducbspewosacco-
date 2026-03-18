<?php
// Admin Profile / My Account View
$a = $admin ?? [];
?>

<div class="row justify-content-center">
  <div class="col-lg-8">
    <div class="admin-card overflow-hidden">
      <div class="p-5 text-center text-white" style="background: linear-gradient(135deg, #1a3a6e, #2952a3)">
        <div style="width:100px;height:100px;background:rgba(255,255,255,0.2);border-radius:30px;display:flex;align-items:center;justify-content:center;font-size:40px;font-weight:700;margin:0 auto 1.5rem;border:3px solid #fff">
          <?= strtoupper(substr($a['firstname'],0,1)) ?>
        </div>
        <h3 class="fw-700 mb-1"><?= Security::e($a['firstname'].' '.$a['lastname']) ?></h3>
        <div class="badge bg-gold text-dark rounded-pill px-3 py-2 fw-700" style="font-size:12px"><?= strtoupper($a['role']) ?></div>
      </div>
      <div class="admin-card-body p-4 p-md-5">
        <form id="profileForm">
          <input type="hidden" name="id" value="<?= $a['id'] ?>">
          <input type="hidden" name="csrf_token" value="<?= Security::generateToken() ?>">
          <input type="hidden" name="role" value="<?= $a['role'] ?>">
          <input type="hidden" name="status" value="<?= $a['status'] ?>">

          <div class="row g-3 mb-4">
            <div class="col-md-6">
              <label class="form-label fw-600">First Name</label>
              <input type="text" name="firstname" class="form-control" value="<?= Security::e($a['firstname']) ?>" required>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-600">Last Name</label>
              <input type="text" name="lastname" class="form-control" value="<?= Security::e($a['lastname']) ?>" required>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-600">Username</label>
              <input type="text" name="username" class="form-control" value="<?= Security::e($a['username']) ?>" required>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-600">Email Address</label>
              <input type="email" name="email" class="form-control" value="<?= Security::e($a['email']) ?>" required>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-600">Phone</label>
              <input type="text" name="phone" class="form-control" value="<?= Security::e($a['phone'] ?? '') ?>">
            </div>
          </div>

          <div class="bg-light p-4 rounded-4 mb-4">
             <h6 class="fw-700 mb-3"><i class="fas fa-lock me-2 text-warning"></i>Change Password</h6>
             <div class="mb-3">
                <label class="form-label small">New Password</label>
                <input type="password" name="password" class="form-control" placeholder="Leave blank to keep current password">
                <div class="form-text small">Use a strong password with at least 8 characters.</div>
             </div>
          </div>

          <div class="d-flex justify-content-between align-items-center mt-4">
             <button type="submit" class="btn btn-primary rounded-pill px-5 fw-700">Update Profile</button>
             <div class="small text-muted">Last Login: <?= $a['last_login'] ? date('M d, Y H:i', strtotime($a['last_login'])) : 'Never' ?></div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
document.getElementById('profileForm').addEventListener('submit', function(ev){
  ev.preventDefault();
  var fd = new FormData(this);
  var btn = this.querySelector('button[type="submit"]');
  btn.disabled = true; btn.textContent = 'Updating...';
  fetch('<?= base_url ?>admin/?admin_action=save_admin', { method: 'POST', body: fd })
    .then(r => r.json())
    .then(d => {
      btn.disabled = false; btn.textContent = 'Update Profile';
      if(d.status === 'success'){
        adminToast('Profile updated successfully!', 'success');
        setTimeout(() => location.reload(), 1000);
      } else {
        adminToast(d.msg || 'Error updating profile.', 'error');
      }
    });
});
</script>
