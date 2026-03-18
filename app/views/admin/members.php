<?php
// Admin Members List View
$members = $members ?? [];
$status = $_GET['status'] ?? '';
$search = $_GET['search'] ?? '';
?>

<div class="admin-card">
  <div class="admin-card-header">
    <div class="d-flex align-items-center gap-3">
      <div class="fw-700">Manage Members</div>
      <form class="d-flex gap-2" method="GET">
        <input type="hidden" name="page" value="members">
        <select name="status" class="form-select form-select-sm" style="width:140px" onchange="this.form.submit()">
          <option value="">All Status</option>
          <option value="active" <?= $status==='active'?'selected':'' ?>>Active</option>
          <option value="inactive" <?= $status==='inactive'?'selected':'' ?>>Inactive</option>
          <option value="pending" <?= $status==='pending'?'selected':'' ?>>Pending</option>
        </select>
        <div class="input-group input-group-sm" style="width:200px">
          <input type="text" name="search" class="form-control" placeholder="Search..." value="<?= Security::e($search) ?>">
          <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i></button>
        </div>
      </form>
    </div>
    <a href="<?= base_url ?>admin/?page=member_form" class="btn btn-sm btn-primary rounded-pill px-3">
      <i class="fas fa-plus me-1"></i> Add Member
    </a>
  </div>
  <div class="admin-card-body">
    <div class="table-responsive">
      <table class="table mb-0">
        <thead>
          <tr>
            <th>#</th>
            <th>Member Details</th>
            <th>Member No.</th>
            <th>Contact</th>
            <th>Financials</th>
            <th>Status</th>
            <th>Joined</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if(empty($members)): ?>
          <tr><td colspan="8" class="text-center py-5 text-muted">No members found matching your criteria.</td></tr>
          <?php else: foreach($members as $i => $m): ?>
          <tr>
            <td><?= $i+1 ?></td>
            <td>
              <div class="d-flex align-items-center gap-3">
                <div style="width:40px;height:40px;background:linear-gradient(135deg,#1a3a6e,#2952a3);border-radius:10px;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700">
                  <?= strtoupper(substr($m['firstname'],0,1)) ?>
                </div>
                <div>
                  <div class="fw-700"><?= Security::e($m['firstname'].' '.$m['lastname']) ?></div>
                  <div class="text-muted" style="font-size:12px"><?= Security::e($m['email'] ?? 'No email') ?></div>
                </div>
              </div>
            </td>
            <td><code><?= Security::e($m['member_no']) ?></code></td>
            <td>
              <div class="small"><i class="fas fa-phone me-1 text-muted"></i><?= Security::e($m['phone']) ?></div>
              <div class="small"><i class="fas fa-venus-mars me-1 text-muted"></i><?= ucfirst($m['gender']) ?></div>
            </td>
            <td>
              <div class="small">Shares: <strong><?= number_format($m['shares']) ?></strong></div>
              <div class="small">Savings: <strong class="text-success">UGX <?= number_format($m['savings_balance']) ?></strong></div>
              <div class="small">Loans: <strong class="text-danger">UGX <?= number_format($m['loan_balance']) ?></strong></div>
            </td>
            <td>
              <span class="badge-status-<?= $m['status'] ?>"><?= ucfirst($m['status']) ?></span>
            </td>
            <td><div class="small text-muted"><?= date('M d, Y', strtotime($m['date_joined'])) ?></div></td>
            <td>
              <div class="dropdown">
                <button class="btn-action btn-edit" data-bs-toggle="dropdown"><i class="fas fa-ellipsis-v"></i></button>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0" style="border-radius:12px">
                  <li><a class="dropdown-item py-2" href="<?= base_url ?>admin/?page=member_form&id=<?= $m['id'] ?>"><i class="fas fa-edit me-2 text-primary"></i>Edit Profile</a></li>
                  <li><a class="dropdown-item py-2" href="<?= base_url ?>admin/?page=savings&member_id=<?= $m['id'] ?>"><i class="fas fa-piggy-bank me-2 text-success"></i>Savings History</a></li>
                  <li><a class="dropdown-item py-2" href="<?= base_url ?>admin/?page=loans&member_id=<?= $m['id'] ?>"><i class="fas fa-hand-holding-usd me-2 text-warning"></i>Loan History</a></li>
                  <li><hr class="dropdown-divider"></li>
                  <li><a class="dropdown-item py-2 text-danger" href="javascript:void(0)" onclick="confirmDelete('<?= base_url ?>admin/?admin_action=delete_member', <?= $m['id'] ?>, 'Member')"><i class="fas fa-trash-alt me-2"></i>Delete</a></li>
                </ul>
              </div>
            </td>
          </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
