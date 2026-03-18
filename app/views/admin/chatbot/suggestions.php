<?php
// Admin Chatbot Suggestions View
$suggestions = $suggestions ?? [];
?>

<div class="admin-card">
  <div class="admin-card-header">
    <div class="fw-700">Visitor Questions (Unanswered)</div>
  </div>
  <div class="admin-card-body">
    <div class="table-responsive">
      <table class="table mb-0">
        <thead>
          <tr>
            <th>Question from Visitor</th>
            <th>Frequency</th>
            <th>Last Asked</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if(empty($suggestions)): ?>
          <tr><td colspan="5" class="text-center py-5 text-muted">No unanswered questions. The chatbot is doing great!</td></tr>
          <?php else: foreach($suggestions as $s): ?>
          <tr>
            <td class="fw-600 small"><?= Security::e($s['question']) ?></td>
            <td><span class="badge rounded-pill bg-primary px-2" style="font-size:10px"><?= $s['frequency'] ?> times</span></td>
            <td class="small text-muted"><?= date('M d, Y', strtotime($s['date_added'])) ?></td>
            <td>
              <?php if($s['status'] === 'pending'): ?>
              <span class="badge bg-warning text-dark px-2" style="font-size:10px">NEEDS ANSWER</span>
              <?php else: ?>
              <span class="badge bg-success px-2" style="font-size:10px"><?= strtoupper($s['status']) ?></span>
              <?php endif; ?>
            </td>
            <td>
              <button class="btn btn-sm btn-success rounded-pill px-3" onclick='promoteSuggestion(<?= json_encode($s) ?>)'>Add to FAQ</button>
              <button class="btn btn-sm btn-outline-danger rounded-pill px-3 ms-1" onclick="dismissSuggestion(<?= $s['id'] ?>)">Dismiss</button>
            </td>
          </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Promote Modal -->
<div class="modal fade" id="promoteModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <form class="modal-content" id="promoteForm">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title fw-700">Promote to FAQ</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-4">
        <input type="hidden" name="id" id="suggest_id">
        <input type="hidden" name="csrf_token" value="<?= Security::generateToken() ?>">
        <div class="mb-3">
          <label class="form-label">Visitor's Question</label>
          <input type="text" id="suggest_question" class="form-control" readonly>
        </div>
        <div class="mb-3">
          <label class="form-label">Our Formal Answer</label>
          <textarea name="answer" class="form-control" rows="5" placeholder="Enter the official answer here..." required></textarea>
        </div>
        <div class="row">
          <div class="col-6 mb-3">
            <label class="form-label">Category</label>
            <select name="category" class="form-select">
               <option value="General">General</option><option value="Membership">Membership</option>
               <option value="Savings">Savings</option><option value="Loans">Loans</option>
            </select>
          </div>
          <div class="col-6 mb-3">
             <label class="form-label">Keywords</label>
             <input type="text" name="keywords" class="form-control" placeholder="tags for search">
          </div>
        </div>
      </div>
      <div class="modal-footer bg-light border-0 px-4 py-3">
        <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-success rounded-pill px-4 fw-700">Add to Knowledge Base</button>
      </div>
    </form>
  </div>
</div>

<script>
function promoteSuggestion(s){
  document.getElementById('suggest_id').value = s.id;
  document.getElementById('suggest_question').value = s.question;
  new bootstrap.Modal(document.getElementById('promoteModal')).show();
}
function dismissSuggestion(id){
  if(!confirm('Dismiss this question?')) return;
  var fd = new FormData(); fd.append('id', id); fd.append('csrf_token', '<?= Security::generateToken() ?>');
  fetch('<?= base_url ?>admin/?admin_action=dismiss_suggestion', { method: 'POST', body: fd })
    .then(r => r.json()).then(d => { if(d.status==='success') location.reload(); });
}
document.getElementById('promoteForm').addEventListener('submit', function(ev){
  ev.preventDefault();
  var fd = new FormData(this);
  var btn = this.querySelector('button[type="submit"]');
  btn.disabled = true; btn.textContent = 'Promoting...';
  fetch('<?= base_url ?>admin/?admin_action=promote_suggestion', { method: 'POST', body: fd })
    .then(r => r.json())
    .then(d => {
      btn.disabled = false; btn.textContent = 'Add to Knowledge Base';
      if(d.status === 'success'){ adminToast('FAQ created!', 'success'); setTimeout(()=>location.reload(), 800); }
      else adminToast('Error promoting suggestion.', 'error');
    });
});
</script>
