<?php
// Admin Loans View
$loans = $loans ?? [];
$status = $_GET['status'] ?? '';
$members = (new MemberModel())->getAll();
?>

<div class="admin-card">
  <div class="admin-card-header">
    <div class="d-flex align-items-center gap-3">
      <div class="fw-700">Loan Applications</div>
      <form class="d-flex gap-2" method="GET">
        <input type="hidden" name="page" value="loans">
        <select name="status" class="form-select form-select-sm" style="width:160px" onchange="this.form.submit()">
          <option value="">All Statuses</option>
          <option value="pending" <?= $status==='pending'?'selected':'' ?>>Pending Approval</option>
          <option value="approved" <?= $status==='approved'?'selected':'' ?>>Approved</option>
          <option value="active" <?= $status==='active'?'selected':'' ?>>Active (Disbursed)</option>
          <option value="paid" <?= $status==='paid'?'selected':'' ?>>Paid Off</option>
          <option value="rejected" <?= $status==='rejected'?'selected':'' ?>>Rejected</option>
        </select>
      </form>
    </div>
  </div>
  <div class="admin-card-body">
    <div class="table-responsive">
      <table class="table mb-0">
        <thead>
          <tr>
            <th>ID</th>
            <th>Member Details</th>
            <th>Loan Info</th>
            <th>Financials</th>
            <th>Status</th>
            <th>Applied</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if(empty($loans)): ?>
          <tr><td colspan="7" class="text-center py-5 text-muted">No loan applications found.</td></tr>
          <?php else: foreach($loans as $l): ?>
          <tr>
            <td class="small"><code><?= $l['application_no'] ?></code></td>
            <td>
              <div class="fw-700 small"><?= Security::e($l['firstname'].' '.$l['lastname']) ?></div>
              <div class="text-muted" style="font-size:11px"><?= Security::e($l['member_no']) ?> | <?= Security::e($l['phone']) ?></div>
            </td>
            <td>
              <div class="small">Period: <strong><?= $l['repayment_period'] ?> months</strong></div>
              <div class="small">Purpose: <span class="text-truncate d-inline-block" style="max-width:150px" title="<?= Security::e($l['purpose']) ?>"><?= Security::e($l['purpose']) ?></span></div>
              <?php if($l['guarantor_id']): ?>
                <div class="small text-muted">Guarantor: <?= Security::e($l['guarantor_firstname'] ?? '') ?></div>
              <?php endif; ?>
            </td>
            <td>
              <div class="small">Requested: <strong>UGX <?= number_format($l['amount_requested']) ?></strong></div>
              <div class="small">Monthly Pay: <strong>UGX <?= number_format($l['monthly_payment']) ?></strong></div>
              <div class="small text-muted">@ <?= $l['interest_rate'] ?>% p.a.</div>
            </td>
            <td>
              <span class="badge-status-<?= $l['status'] ?>"><?= ucfirst($l['status']) ?></span>
            </td>
            <td class="small text-muted"><?= date('M d, Y', strtotime($l['date_applied'])) ?></td>
            <td>
              <?php if($l['status'] === 'pending'): ?>
              <button class="btn btn-sm btn-success rounded-pill px-3" onclick="handleLoan(<?= $l['id'] ?>, 'approve')">Approve</button>
              <button class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="handleLoan(<?= $l['id'] ?>, 'reject')">Reject</button>
              <?php elseif($l['status'] === 'active'): ?>
              <button class="btn btn-sm btn-primary rounded-pill px-3" onclick="openRepaymentModal(<?= $l['id'] ?>, <?= $l['member_id'] ?>, '<?= Security::e($l['firstname'].' '.$l['lastname']) ?>', <?= $l['monthly_payment'] ?>)">Repay</button>
              <?php else: ?>
              <span class="text-muted small">No actions</span>
              <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Simple Loan Action Script -->
<script>
function handleLoan(id, action){
  var reason = '';
  if(action === 'reject'){
    reason = prompt('Reason for rejection:');
    if(!reason) return;
  }
  if(!confirm('Are you sure you want to '+action+' this loan?')) return;
  
  var fd = new FormData();
  fd.append('id', id);
  fd.append('csrf_token', '<?= Security::generateToken() ?>');
  if(reason) fd.append('reason', reason);

  fetch('<?= base_url ?>admin/?admin_action='+action+'_loan', { method: 'POST', body: fd })
    .then(r => r.json())
    .then(d => {
      if(d.status === 'success'){
        adminToast('Loan '+action+'ed successfully.', 'success');
        setTimeout(() => location.reload(), 1000);
      } else adminToast(d.msg || 'Error processing loan', 'error');
    });
}
</script>
