<?php
// Admin dashboard view
$stats = $stats ?? [];
$recentMembers = $recentMembers ?? [];
?>

<div class="row g-4 mb-5">
  <?php
  $cards = [
    ['Total Members',   $stats['total_members']  ?? 0, 'fas fa-users',           '#3b82f6', 'rgba(59,130,246,.1)'],
    ['Active Loans',    $stats['active_loans']   ?? 0, 'fas fa-hand-holding-usd','#10b981', 'rgba(16,185,129,.1)'],
    ['Total Savings',   'UGX '.number_format($stats['total_savings'] ?? 0),  'fas fa-piggy-bank', '#f5a623', 'rgba(245,166,35,.1)'],
    ['Pending Loans',   $stats['pending_loans']  ?? 0, 'fas fa-clock',           '#ef4444', 'rgba(239,68,68,.1)'],
    ['Events This Month',$stats['events_month']  ?? 0, 'fas fa-calendar-alt',    '#8b5cf6', 'rgba(139,92,246,.1)'],
    ['Total Blog Posts',$stats['total_blogs']    ?? 0, 'fas fa-newspaper',       '#0ea5e9', 'rgba(14,165,233,.1)'],
  ];
  foreach($cards as $c): ?>
  <div class="col-xl-2 col-lg-4 col-md-6">
    <div class="stat-card">
      <div class="d-flex align-items-start justify-content-between">
        <div>
          <div class="stat-lbl mb-2"><?= $c[0] ?></div>
          <div class="stat-num"><?= $c[1] ?></div>
        </div>
        <div class="stat-icon-box" style="background:<?= $c[4] ?>;color:<?= $c[3] ?>"><i class="<?= $c[2] ?>"></i></div>
      </div>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<!-- Recent Members Table -->
<div class="admin-card">
  <div class="admin-card-header">
    <div class="fw-700">Recent Members</div>
    <a href="<?= base_url ?>admin/?page=members" class="btn btn-sm btn-light rounded-pill">View All <i class="fas fa-arrow-right ms-1"></i></a>
  </div>
  <div class="admin-card-body">
    <div class="table-responsive">
      <table class="table mb-0">
        <thead><tr>
          <th>#</th><th>Name</th><th>Member No.</th><th>Phone</th><th>Savings</th><th>Status</th><th>Action</th>
        </tr></thead>
        <tbody>
        <?php if(empty($recentMembers)): ?>
        <tr><td colspan="7" class="text-center text-muted py-4">No members yet</td></tr>
        <?php else: foreach($recentMembers as $i => $m): ?>
        <tr>
          <td><?= $i+1 ?></td>
          <td>
            <div class="d-flex align-items-center gap-2">
              <div style="width:34px;height:34px;background:linear-gradient(135deg,#1a3a6e,#2952a3);border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:12px;flex-shrink:0">
                <?= strtoupper(substr($m['firstname'],0,1)) ?>
              </div>
              <div>
                <div class="fw-600 small"><?= Security::e($m['firstname'].' '.$m['lastname']) ?></div>
                <div class="text-muted" style="font-size:11px"><?= Security::e($m['email'] ?? '') ?></div>
              </div>
            </div>
          </td>
          <td><code><?= Security::e($m['member_no'] ?? '') ?></code></td>
          <td><?= Security::e($m['phone'] ?? '') ?></td>
          <td>UGX <?= number_format($m['savings_balance'] ?? 0) ?></td>
          <td><span class="badge-status-<?= $m['status'] ?? 'active' ?>"><?= ucfirst($m['status'] ?? 'active') ?></span></td>
          <td>
            <a href="<?= base_url ?>admin/?page=member_form&id=<?= $m['id'] ?>" class="btn-action btn-edit" title="Edit"><i class="fas fa-edit"></i></a>
          </td>
        </tr>
        <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
