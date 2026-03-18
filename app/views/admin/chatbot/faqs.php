<?php
// Admin Chatbot FAQ View
$faqs = $faqs ?? [];
?>

<div class="admin-card">
  <div class="admin-card-header">
    <div class="fw-700">FAQ Knowledge Base</div>
    <button class="btn btn-sm btn-primary rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#faqModal" onclick="clearFaqForm()">
      <i class="fas fa-plus me-1"></i> Add FAQ
    </button>
  </div>
  <div class="admin-card-body">
    <div class="table-responsive">
      <table class="table mb-0">
        <thead>
          <tr>
            <th>Question</th>
            <th>Answer Snippet</th>
            <th>Category</th>
            <th>Hits</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if(empty($faqs)): ?>
          <tr><td colspan="6" class="text-center py-5 text-muted">No FAQs added yet.</td></tr>
          <?php else: foreach($faqs as $f): ?>
          <tr>
            <td class="fw-600 small"><?= Security::e($f['question']) ?></td>
            <td class="text-muted small" title="<?= Security::e($f['answer']) ?>">
              <?= Security::e(substr($f['answer'],0,80)) ?>...
            </td>
            <td><span class="badge bg-light text-primary border px-2" style="font-size:10px"><?= Security::e($f['category']) ?></span></td>
            <td><div class="small fw-700"><?= number_format($f['hits']) ?></div></td>
            <td>
              <span class="badge-status-<?= $f['status']?'active':'inactive' ?>"><?= $f['status']?'Live':'Private' ?></span>
            </td>
            <td>
              <button class="btn-action btn-edit me-1" onclick='editFaq(<?= json_encode($f) ?>)'><i class="fas fa-edit"></i></button>
              <button class="btn-action btn-delete" onclick="confirmDelete('<?= base_url ?>admin/?admin_action=delete_faq', <?= $f['id'] ?>, 'FAQ')"><i class="fas fa-trash-alt"></i></button>
            </td>
          </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- FAQ Modal -->
<div class="modal fade" id="faqModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <form class="modal-content" id="faqForm">
      <div class="modal-header">
        <h5 class="modal-title fw-700">FAQ Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-4">
        <input type="hidden" name="id" id="faq_id" value="0">
        <input type="hidden" name="csrf_token" value="<?= Security::generateToken() ?>">
        <div class="mb-3">
          <label class="form-label">Question</label>
          <input type="text" name="question" id="faq_question" class="form-control" placeholder="How do I apply for a loan?" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Answer (Markdown/Text)</label>
          <textarea name="answer" id="faq_answer" class="form-control" rows="6" placeholder="To apply for a loan, you need to..." required></textarea>
        </div>
        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label">Category</label>
            <select name="category" id="faq_category" class="form-select">
              <option value="General">General</option>
              <option value="Membership">Membership</option>
              <option value="Savings">Savings</option>
              <option value="Loans">Loans</option>
              <option value="Shares">Shares</option>
              <option value="Contact">Contact</option>
            </select>
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label">Search Keywords (Comma separated)</label>
            <input type="text" name="keywords" id="faq_keywords" class="form-control" placeholder="loan, borrow, credit, apply">
          </div>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="checkbox" name="status" value="1" id="faqStatus" checked>
          <label class="form-check-label fw-600 small" for="faqStatus">Published (Visible to Chatbot)</label>
        </div>
      </div>
      <div class="modal-footer bg-light border-0 px-4 py-3">
        <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary rounded-pill px-4 fw-700">Save FAQ</button>
      </div>
    </form>
  </div>
</div>

<script>
function clearFaqForm(){
  document.getElementById('faqForm').reset();
  document.getElementById('faq_id').value = 0;
}
function editFaq(f){
  clearFaqForm();
  document.getElementById('faq_id').value = f.id;
  document.getElementById('faq_question').value = f.question;
  document.getElementById('faq_answer').value = f.answer;
  document.getElementById('faq_category').value = f.category;
  document.getElementById('faq_keywords').value = f.keywords || '';
  document.getElementById('faqStatus').checked = (f.status == 1);
  new bootstrap.Modal(document.getElementById('faqModal')).show();
}
document.getElementById('faqForm').addEventListener('submit', function(ev){
  ev.preventDefault();
  var fd = new FormData(this);
  var btn = this.querySelector('button[type="submit"]');
  btn.disabled = true; btn.textContent = 'Saving...';
  fetch('<?= base_url ?>admin/?admin_action=save_faq', { method: 'POST', body: fd })
    .then(r => r.json())
    .then(d => {
      btn.disabled = false; btn.textContent = 'Save FAQ';
      if(d.status === 'success'){ adminToast('FAQ updated!', 'success'); setTimeout(()=>location.reload(), 800); }
      else adminToast('Error saving FAQ.', 'error');
    });
});
</script>
