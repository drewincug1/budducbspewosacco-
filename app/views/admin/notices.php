<?php
// Admin Notices View
$notices = $notices ?? [];
?>

<div class="admin-card">
  <div class="admin-card-header">
    <div class="fw-700">Public Notices & Announcements</div>
    <button class="btn btn-sm btn-primary rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#noticeModal" onclick="clearNoticeForm()">
      <i class="fas fa-plus me-1"></i> Add Notice
    </button>
  </div>
  <div class="admin-card-body">
    <div class="table-responsive">
      <table class="table mb-0">
        <thead>
          <tr>
            <th>Type</th>
            <th>Notice Content</th>
            <th>Expires</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if(empty($notices)): ?>
          <tr><td colspan="5" class="text-center py-5 text-muted">No active notices found.</td></tr>
          <?php else: foreach($notices as $n): ?>
          <tr>
            <td><span class="badge bg-<?= $n['type'] ?> px-2" style="width:70px;font-size:10px"><?= strtoupper($n['type']) ?></span></td>
            <td>
              <div class="fw-700 small"><?= Security::e($n['title']) ?></div>
              <div class="text-muted" style="font-size:11px"><?= Security::e($n['content']) ?></div>
            </td>
            <td class="small">
              <?= $n['date_expires'] ? date('M d, Y', strtotime($n['date_expires'])) : '<span class="text-muted">Never</span>' ?>
            </td>
            <td>
              <span class="badge-status-<?= $n['is_active']?'active':'inactive' ?>"><?= $n['is_active']?'Displayed':'Hidden' ?></span>
            </td>
            <td>
              <button class="btn-action btn-edit me-1" onclick='editNotice(<?= json_encode($n) ?>)'><i class="fas fa-edit"></i></button>
              <button class="btn-action btn-delete" onclick="confirmDelete('<?= base_url ?>admin/?admin_action=delete_notice', <?= $n['id'] ?>, 'Notice')"><i class="fas fa-trash-alt"></i></button>
            </td>
          </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<div class="modal fade" id="noticeModal" tabindex="-1">
  <div class="modal-dialog">
    <form class="modal-content" id="noticeForm">
      <div class="modal-header">
        <h5 class="modal-title fw-700">Notice Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-4">
        <input type="hidden" name="id" id="notice_id" value="0">
        <input type="hidden" name="csrf_token" value="<?= Security::generateToken() ?>">
        <div class="mb-3">
          <label class="form-label">Title</label>
          <input type="text" name="title" id="notice_title" class="form-control" required placeholder="Holiday Notice...">
        </div>
        <div class="mb-3">
          <label class="form-label">Content</label>
          <textarea name="content" id="notice_content" class="form-control" rows="3" required placeholder="The Sacco offices will be closed on..."></textarea>
        </div>
        <div class="row mb-3">
          <div class="col-6">
            <label class="form-label">Display Type</label>
            <select name="type" id="notice_type" class="form-select">
              <option value="info">Info (Blue)</option>
              <option value="warning">Warning (Yellow)</option>
              <option value="danger">Danger (Red)</option>
              <option value="success">Success (Green)</option>
            </select>
          </div>
          <div class="col-6">
            <label class="form-label">Expiry Date</label>
            <input type="datetime-local" name="date_expires" id="notice_expiry" class="form-control">
          </div>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="checkbox" name="is_active" value="1" id="noticeActive" checked>
          <label class="form-check-label fw-600 small" for="noticeActive">Visible on Website</label>
        </div>
      </div>
      <div class="modal-footer bg-light border-0 px-4 py-3">
        <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary rounded-pill px-4 fw-700">Save Notice</button>
      </div>
    </form>
  </div>
</div>

<script>
function clearNoticeForm(){
  document.getElementById('noticeForm').reset();
  document.getElementById('notice_id').value = 0;
}
function editNotice(n){
  clearNoticeForm();
  document.getElementById('notice_id').value = n.id;
  document.getElementById('notice_title').value = n.title;
  document.getElementById('notice_content').value = n.content;
  document.getElementById('notice_type').value = n.type;
  if(n.date_expires) document.getElementById('notice_expiry').value = n.date_expires.replace(' ', 'T');
  document.getElementById('noticeActive').checked = (n.is_active == 1);
  new bootstrap.Modal(document.getElementById('noticeModal')).show();
}
document.getElementById('noticeForm').addEventListener('submit', function(ev){
  ev.preventDefault();
  var fd = new FormData(this);
  var btn = this.querySelector('button[type="submit"]');
  btn.disabled = true; btn.textContent = 'Saving...';
  fetch('<?= base_url ?>admin/?admin_action=save_notice', { method: 'POST', body: fd })
    .then(r => r.json())
    .then(d => {
      btn.disabled = false; btn.textContent = 'Save Notice';
      if(d.status === 'success'){ adminToast('Notice updated!', 'success'); setTimeout(()=>location.reload(), 800); }
      else adminToast('Error saving notice.', 'error');
    });
});
</script>
