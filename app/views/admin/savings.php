<?php
// Admin Savings Transactions View
$transactions = $transactions ?? [];
$memberId = $_GET['member_id'] ?? '';
$members = (new MemberModel())->getAll(); // For the filter dropdown
?>

<div class="row g-4 mb-4">
  <div class="col-lg-8">
    <div class="admin-card">
      <div class="admin-card-header">
        <div class="fw-700">Savings History</div>
        <form class="d-flex gap-2" method="GET">
           <input type="hidden" name="page" value="savings">
           <select name="member_id" class="form-select form-select-sm" style="width:200px" onchange="this.form.submit()">
             <option value="">All Members</option>
             <?php foreach($members as $m): ?>
             <option value="<?= $m['id'] ?>" <?= $memberId == $m['id'] ? 'selected' : '' ?>><?= Security::e($m['firstname'].' '.$m['lastname']) ?></option>
             <?php endforeach; ?>
           </select>
        </form>
      </div>
      <div class="admin-card-body">
        <div class="table-responsive">
          <table class="table mb-0">
            <thead>
              <tr>
                <th>Date</th>
                <th>Member</th>
                <th>Reference</th>
                <th>Type</th>
                <th>Amount</th>
                <th>Balance After</th>
                <th>Recorded By</th>
              </tr>
            </thead>
            <tbody>
              <?php if(empty($transactions)): ?>
              <tr><td colspan="7" class="text-center py-5 text-muted">No transactions recorded yet.</td></tr>
              <?php else: foreach($transactions as $t): ?>
              <tr>
                <td class="small"><?= date('M d, Y H:i', strtotime($t['date_added'])) ?></td>
                <td>
                  <div class="fw-600 small"><?= Security::e($t['firstname'].' '.$t['lastname']) ?></div>
                  <div class="text-muted" style="font-size:11px"><?= Security::e($t['member_no']) ?></div>
                </td>
                <td><code style="font-size:11px"><?= Security::e($t['transaction_ref']) ?></code></td>
                <td>
                  <span class="badge rounded-pill <?= $t['type']==='deposit' ? 'bg-success' : 'bg-danger' ?> px-2" style="font-size:10px">
                    <?= ucfirst($t['type']) ?>
                  </span>
                </td>
                <td class="fw-700 <?= $t['type']==='deposit' ? 'text-success' : 'text-danger' ?>">
                  <?= ($t['type']==='deposit' ? '+' : '-') ?> UGX <?= number_format($t['amount']) ?>
                </td>
                <td class="fw-600 small">UGX <?= number_format($t['balance_after']) ?></td>
                <td class="small text-muted"><?= Security::e($t['recorded_by_name'] ?? 'System') ?></td>
              </tr>
              <?php endforeach; endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="admin-card mb-4">
      <div class="admin-card-header bg-success text-white">
        <div class="fw-700"><i class="fas fa-piggy-bank me-2"></i>Record Transaction</div>
      </div>
      <div class="admin-card-body p-4">
        <form id="savingsForm">
          <input type="hidden" name="csrf_token" value="<?= Security::generateToken() ?>">
          <div class="mb-3">
            <label class="form-label">Member</label>
            <select name="member_id" class="form-select" required>
              <option value="">Select Member</option>
              <?php foreach($members as $m): ?>
              <option value="<?= $m['id'] ?>"><?= Security::e($m['firstname'].' '.$m['lastname'].' ('.$m['member_no'].')') ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Transaction Type</label>
            <div class="d-flex gap-3">
              <div class="form-check">
                <input class="form-check-input" type="radio" name="type" value="deposit" id="typeDep" checked>
                <label class="form-check-label" for="typeDep">Deposit</label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="radio" name="type" value="withdrawal" id="typeWdr">
                <label class="form-check-label" for="typeWdr">Withdrawal</label>
              </div>
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label">Amount (UGX)</label>
            <input type="number" name="amount" class="form-control" placeholder="e.g. 50000" min="500" required>
          </div>
          <div class="mb-4">
            <label class="form-label">Description / Remarks</label>
            <textarea name="description" class="form-control" rows="2" placeholder="Monthly savings contribution..."></textarea>
          </div>
          <button type="submit" class="btn btn-success w-100 fw-700">Submit Transaction</button>
        </form>
      </div>
    </div>
    
    <div class="alert alert-info border-0 rounded-4 px-4 py-4">
      <h6 class="fw-700"><i class="fas fa-info-circle me-2"></i>Savings Policy</h6>
      <ul class="small mb-0 ps-3">
        <li>Minimum balance for withdrawal: UGX 20,000</li>
        <li>Withdrawals require 14 days notice (as per SACCO bylaws)</li>
        <li>Savings are non-transferable but can be collateral for loans</li>
      </ul>
    </div>
  </div>
</div>

<script>
document.getElementById('savingsForm').addEventListener('submit', function(e){
  e.preventDefault();
  var type = this.querySelector('input[name="type"]:checked').value;
  var action = type === 'deposit' ? 'record_deposit' : 'record_withdrawal';
  var fd = new FormData(this);
  var btn = this.querySelector('button');
  btn.disabled = true; btn.textContent = 'Processing...';

  fetch('<?= base_url ?>admin/?admin_action='+action, { method: 'POST', body: fd })
    .then(r => r.json())
    .then(d => {
      btn.disabled = false; btn.textContent = 'Submit Transaction';
      if(d.status === 'success'){
        adminToast('Transaction recorded successfully!', 'success');
        setTimeout(() => location.reload(), 1000);
      } else {
        adminToast(d.msg || 'Error recording transaction', 'error');
      }
    });
});
</script>
