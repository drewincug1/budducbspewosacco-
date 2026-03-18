<?php
// Admin Appointments / Contacts View
$appointments = $appointments ?? [];
?>

<div class="admin-card">
  <div class="admin-card-header">
    <div class="fw-700">Appointments & Contact Inquiries</div>
  </div>
  <div class="admin-card-body">
    <div class="table-responsive">
      <table class="table mb-0">
        <thead>
          <tr>
            <th>Visitor</th>
            <th>Subject & Message</th>
            <th>Preferred Date</th>
            <th>Status</th>
            <th>Received</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if(empty($appointments)): ?>
          <tr><td colspan="6" class="text-center py-5 text-muted">No inquiries received yet.</td></tr>
          <?php else: foreach($appointments as $a): ?>
          <tr>
            <td>
              <div class="fw-700 small"><?= Security::e($a['fullname']) ?></div>
              <div class="text-muted" style="font-size:11px"><i class="fas fa-phone me-1"></i><?= Security::e($a['phone']) ?></div>
              <div class="text-muted" style="font-size:11px"><i class="fas fa-envelope me-1"></i><?= Security::e($a['email'] ?? 'N/A') ?></div>
            </td>
            <td>
              <div class="fw-600 small"><?= Security::e($a['subject'] ?? 'Contact Inquiry') ?></div>
              <div class="text-muted small" style="max-width:300px"><?= Security::e($a['message']) ?></div>
              <?php if($a['notes']): ?>
              <div class="bg-light p-2 mt-2 rounded border-start border-primary border-4 small">
                <strong>Admin Notes:</strong> <?= Security::e($a['notes']) ?>
              </div>
              <?php endif; ?>
            </td>
            <td>
              <?php if($a['preferred_date']): ?>
              <div class="small fw-600"><?= date('M d, Y', strtotime($a['preferred_date'])) ?></div>
              <div class="small text-muted"><?= $a['preferred_time'] ? date('h:i A', strtotime($a['preferred_time'])) : 'Any time' ?></div>
              <?php else: ?>
              <span class="text-muted small">Inquiry Only</span>
              <?php endif; ?>
            </td>
            <td>
              <span class="badge-status-<?= $a['status'] ?>"><?= ucfirst($a['status']) ?></span>
            </td>
            <td class="small text-muted"><?= date('M d, H:i', strtotime($a['date_added'])) ?></td>
            <td>
              <button class="btn-action btn-edit" onclick='openApptModal(<?= json_encode($a) ?>)' title="Update Status"><i class="fas fa-edit"></i></button>
            </td>
          </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Appointment Modal -->
<div class="modal fade" id="apptModal" tabindex="-1">
  <div class="modal-dialog">
    <form class="modal-content" id="apptForm">
      <div class="modal-header">
        <h5 class="modal-title fw-700">Update Inquiry Status</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-4">
        <input type="hidden" name="id" id="appt_id">
        <input type="hidden" name="csrf_token" value="<?= Security::generateToken() ?>">
        <div class="mb-3">
          <label class="form-label">Status</label>
          <select name="status" id="appt_status" class="form-select">
            <option value="pending">Pending</option>
            <option value="scheduled">Scheduled</option>
            <option value="completed">Completed / Handled</option>
            <option value="cancelled">Cancelled</option>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label">Internal Admin Notes</label>
          <textarea name="notes" id="appt_notes" class="form-control" rows="4" placeholder="Followed up via phone on Monday..."></textarea>
        </div>
      </div>
      <div class="modal-footer bg-light border-0 px-4 py-3">
        <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary rounded-pill px-4 fw-700">Update Status</button>
      </div>
    </form>
  </div>
</div>

<script>
function openApptModal(a){
  document.getElementById('appt_id').value = a.id;
  document.getElementById('appt_status').value = a.status;
  document.getElementById('appt_notes').value = a.notes || '';
  new bootstrap.Modal(document.getElementById('apptModal')).show();
}
document.getElementById('apptForm').addEventListener('submit', function(ev){
  ev.preventDefault();
  var fd = new FormData(this);
  var btn = this.querySelector('button[type="submit"]');
  btn.disabled = true; btn.textContent = 'Updating...';
  fetch('<?= base_url ?>admin/?admin_action=update_appointment', { method: 'POST', body: fd })
    .then(r => r.json())
    .then(d => {
      btn.disabled = false; btn.textContent = 'Update Status';
      if(d.status === 'success'){ adminToast('Status updated!', 'success'); setTimeout(()=>location.reload(), 800); }
      else adminToast('Error updating status.', 'error');
    });
});
</script>
