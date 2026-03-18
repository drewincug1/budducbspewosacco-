<?php
// Admin Events View
$events = $events ?? [];
?>

<div class="admin-card">
  <div class="admin-card-header">
    <div class="fw-700">Events Management</div>
    <button class="btn btn-sm btn-primary rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#eventModal" onclick="clearEventForm()">
      <i class="fas fa-plus me-1"></i> Add Event
    </button>
  </div>
  <div class="admin-card-body">
    <div class="table-responsive">
      <table class="table mb-0">
        <thead>
          <tr>
            <th>Image</th>
            <th>Event Details</th>
            <th>Date & Time</th>
            <th>Location</th>
            <th>Featured</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if(empty($events)): ?>
          <tr><td colspan="7" class="text-center py-5 text-muted">No events scheduled.</td></tr>
          <?php else: foreach($events as $e): ?>
          <tr>
            <td>
              <?php if(!empty($e['img_path'])): ?>
              <img src="<?= base_url . $e['img_path'] ?>" style="width:50px;height:50px;object-fit:cover;border-radius:8px">
              <?php else: ?>
              <div style="width:50px;height:50px;background:#f1f5f9;border-radius:8px;display:flex;align-items:center;justify-content:center;color:#cbd5e1"><i class="fas fa-calendar-alt"></i></div>
              <?php endif; ?>
            </td>
            <td>
              <div class="fw-700 small"><?= Security::e($e['title']) ?></div>
              <div class="text-muted" style="font-size:11px"><?= Security::e(substr($e['description']??'',0,60)) ?>...</div>
            </td>
            <td>
              <div class="small fw-600"><?= date('M d, Y', strtotime($e['event_date'])) ?></div>
              <div class="small text-muted"><?= date('h:i A', strtotime($e['event_time'])) ?></div>
            </td>
            <td><div class="small"><?= Security::e($e['location']) ?></div></td>
            <td>
              <?php if($e['is_featured']): ?>
              <span class="badge bg-warning text-dark px-2" style="font-size:10px">Featured</span>
              <?php else: ?>
              <span class="text-muted small">No</span>
              <?php endif; ?>
            </td>
            <td>
              <span class="badge-status-<?= $e['status']?'active':'inactive' ?>"><?= $e['status']?'Active':'Private' ?></span>
            </td>
            <td>
              <button class="btn-action btn-edit me-1" onclick='editEvent(<?= json_encode($e) ?>)'><i class="fas fa-edit"></i></button>
              <button class="btn-action btn-delete" onclick="confirmDelete('<?= base_url ?>admin/?admin_action=delete_event', <?= $e['id'] ?>, 'Event')"><i class="fas fa-trash-alt"></i></button>
            </td>
          </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Event Modal -->
<div class="modal fade" id="eventModal" tabindex="-1">
  <div class="modal-dialog">
    <form class="modal-content" id="eventForm" enctype="multipart/form-data">
      <div class="modal-header">
        <h5 class="modal-title fw-700">Event Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-4">
        <input type="hidden" name="id" id="event_id" value="0">
        <input type="hidden" name="csrf_token" value="<?= Security::generateToken() ?>">
        <div class="mb-3">
          <label class="form-label">Event Title</label>
          <input type="text" name="title" id="event_title" class="form-control" placeholder="Annual General Meeting..." required>
        </div>
        <div class="mb-3">
          <label class="form-label">Description</label>
          <textarea name="description" id="event_description" class="form-control" rows="3"></textarea>
        </div>
        <div class="row mb-3">
          <div class="col-6">
            <label class="form-label">Date</label>
            <input type="date" name="event_date" id="event_date" class="form-control" required>
          </div>
          <div class="col-6">
            <label class="form-label">Time</label>
            <input type="time" name="event_time" id="event_time" class="form-control">
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label">Location</label>
          <input type="text" name="location" id="event_location" class="form-control" placeholder="Buddu Community Hall...">
        </div>
        <div class="mb-3">
          <label class="form-label">Event Banner/Image</label>
          <input type="file" name="img" class="form-control" accept="image/*">
          <div class="small text-muted mt-1">Leave blank to keep existing image.</div>
        </div>
        <div class="d-flex gap-4 mb-2">
          <div class="form-check">
            <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="eventFeatured">
            <label class="form-check-label small fw-600" for="eventFeatured">Feature on Homepage</label>
          </div>
          <div class="form-check">
            <input class="form-check-input" type="checkbox" name="status" value="1" id="eventStatus" checked>
            <label class="form-check-label small fw-600" for="eventStatus">Published</label>
          </div>
        </div>
      </div>
      <div class="modal-footer bg-light border-0 px-4 py-3">
        <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary rounded-pill px-4 fw-700">Save Event</button>
      </div>
    </form>
  </div>
</div>

<script>
function clearEventForm(){
  document.getElementById('eventForm').reset();
  document.getElementById('event_id').value = 0;
}
function editEvent(e){
  clearEventForm();
  document.getElementById('event_id').value = e.id;
  document.getElementById('event_title').value = e.title;
  document.getElementById('event_description').value = e.description || '';
  document.getElementById('event_date').value = e.event_date;
  document.getElementById('event_time').value = e.event_time;
  document.getElementById('event_location').value = e.location || '';
  document.getElementById('eventFeatured').checked = (e.is_featured == 1);
  document.getElementById('eventStatus').checked = (e.status == 1);
  new bootstrap.Modal(document.getElementById('eventModal')).show();
}
document.getElementById('eventForm').addEventListener('submit', function(ev){
  ev.preventDefault();
  var fd = new FormData(this);
  var btn = this.querySelector('button[type="submit"]');
  btn.disabled = true; btn.textContent = 'Saving...';
  fetch('<?= base_url ?>admin/?admin_action=save_event', { method: 'POST', body: fd })
    .then(r => r.json())
    .then(d => {
      btn.disabled = false; btn.textContent = 'Save Event';
      if(d.status === 'success'){ adminToast('Event saved!', 'success'); setTimeout(()=>location.reload(), 800); }
      else adminToast('Error saving event.', 'error');
    });
});
</script>
