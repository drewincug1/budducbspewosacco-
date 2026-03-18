<?php
// Admin Users List View
$admins = $admins ?? [];
?>

<div class="admin-card">
  <div class="admin-card-header">
     <div class="fw-700">Administrator Accounts</div>
     <button class="btn btn-sm btn-primary rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#adminModal" onclick="clearAdminForm()">
       <i class="fas fa-user-plus me-1"></i> Add Admin
     </button>
  </div>
  <div class="admin-card-body">
    <div class="table-responsive">
      <table class="table mb-0">
        <thead>
          <tr>
            <th>Name</th>
            <th>Contact</th>
            <th>Role</th>
            <th>Status</th>
            <th>Last Login</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
           <?php foreach($admins as $a): ?>
           <tr>
             <td>
                <div class="d-flex align-items-center gap-2">
                  <div style="width:32px;height:32px;background:var(--primary);border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:12px">
                    <?= strtoupper(substr($a['firstname'],0,1)) ?>
                  </div>
                  <div>
                    <div class="fw-700 small"><?= Security::e($a['firstname'].' '.$a['lastname']) ?></div>
                    <div class="text-muted" style="font-size:10px"><?= Security::e($a['username']) ?></div>
                  </div>
                </div>
             </td>
             <td>
                <div class="small fw-600"><?= Security::e($a['email']) ?></div>
                <div class="text-muted" style="font-size:11px"><?= Security::e($a['phone'] ?? 'N/A') ?></div>
             </td>
             <td><span class="badge bg-light text-dark border px-2" style="font-size:10px"><?= strtoupper($a['role']) ?></span></td>
             <td>
                <span class="badge-status-<?= $a['status']?'active':'inactive' ?>"><?= $a['status']?'Active':'Suspended' ?></span>
             </td>
             <td class="small text-muted"><?= $a['last_login'] ? date('M d, H:i', strtotime($a['last_login'])) : 'Never' ?></td>
             <td>
                <?php if($a['role'] !== 'superadmin' || $_SESSION['admin_user']['role'] === 'superadmin'): ?>
                <button class="btn-action btn-edit me-1" onclick='editAdmin(<?= json_encode($a) ?>)'><i class="fas fa-edit"></i></button>
                <?php if($a['id'] != $_SESSION['admin_user']['id']): ?>
                <button class="btn-action btn-delete" onclick="confirmDelete('<?= base_url ?>admin/?admin_action=delete_admin', <?= $a['id'] ?>, 'Admin Account')"><i class="fas fa-trash-alt"></i></button>
                <?php endif; endif; ?>
             </td>
           </tr>
           <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Admin Modal -->
<div class="modal fade" id="adminModal" tabindex="-1">
  <div class="modal-dialog">
    <form class="modal-content" id="adminForm">
      <div class="modal-header">
        <h5 class="modal-title fw-700">Administrator Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-4">
        <input type="hidden" name="id" id="account_id" value="0">
        <input type="hidden" name="csrf_token" value="<?= Security::generateToken() ?>">
        <div class="row">
          <div class="col-6 mb-3">
             <label class="form-label">First Name</label>
             <input type="text" name="firstname" id="account_first" class="form-control" required>
          </div>
          <div class="col-6 mb-3">
             <label class="form-label">Last Name</label>
             <input type="text" name="lastname" id="account_last" class="form-control" required>
          </div>
        </div>
        <div class="mb-3">
           <label class="form-label">Username</label>
           <input type="text" name="username" id="account_user" class="form-control" required>
        </div>
        <div class="mb-3">
           <label class="form-label">Email</label>
           <input type="email" name="email" id="account_email" class="form-control" required>
        </div>
        <div class="mb-3">
           <label class="form-label">Password</label>
           <input type="password" name="password" id="account_pass" class="form-control" placeholder="Leave blank to keep current">
        </div>
        <div class="row">
           <div class="col-6 mb-3">
              <label class="form-label">Role</label>
              <select name="role" id="account_role" class="form-select">
                 <option value="admin">Admin</option>
                 <option value="superadmin">Super Admin</option>
              </select>
           </div>
           <div class="col-6 mb-3">
              <label class="form-label">Status</label>
              <select name="status" id="account_status" class="form-select">
                 <option value="1">Active</option>
                 <option value="0">Suspended</option>
              </select>
           </div>
        </div>
      </div>
      <div class="modal-footer bg-light border-0 px-4 py-3">
        <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary rounded-pill px-4 fw-700">Save Account</button>
      </div>
    </form>
  </div>
</div>

<script>
function clearAdminForm(){
  document.getElementById('adminForm').reset();
  document.getElementById('account_id').value = 0;
  document.getElementById('account_pass').placeholder = '';
}
function editAdmin(a){
  clearAdminForm();
  document.getElementById('account_id').value = a.id;
  document.getElementById('account_first').value = a.firstname;
  document.getElementById('account_last').value = a.lastname;
  document.getElementById('account_user').value = a.username;
  document.getElementById('account_email').value = a.email;
  document.getElementById('account_role').value = a.role;
  document.getElementById('account_status').value = a.status;
  document.getElementById('account_pass').placeholder = 'Change password';
  new bootstrap.Modal(document.getElementById('adminModal')).show();
}
document.getElementById('adminForm').addEventListener('submit', function(ev){
  ev.preventDefault();
  var fd = new FormData(this);
  var btn = this.querySelector('button[type="submit"]');
  btn.disabled = true; btn.textContent = 'Saving...';
  fetch('<?= base_url ?>admin/?admin_action=save_admin', { method: 'POST', body: fd })
    .then(r => r.json())
    .then(d => {
      btn.disabled = false; btn.textContent = 'Save Account';
      if(d.status === 'success'){ adminToast('Account updated!', 'success'); setTimeout(()=>location.reload(), 800); }
      else adminToast('Error saving account.', 'error');
    });
});
</script>
