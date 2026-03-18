<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= Security::e($pageTitle ?? 'Dashboard') ?> | BCPS Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    :root{--primary:#1a3a6e;--primary-dark:#0f2347;--gold:#f5a623;--sidebar-w:260px;}
    body{font-family:'Outfit',sans-serif;background:#f4f7fc;color:#1c2b3a;min-height:100vh;}
    /* Sidebar */
    .admin-sidebar{position:fixed;top:0;left:0;bottom:0;width:var(--sidebar-w);background:linear-gradient(180deg,var(--primary-dark) 0%,var(--primary) 100%);z-index:1040;overflow-y:auto;transition:.3s;}
    .sidebar-header{padding:20px;border-bottom:1px solid rgba(255,255,255,.05);background:rgba(0,0,0,.15);}
    .sidebar-brand{color:#fff;font-weight:800;font-size:15px;line-height:1.2;}
    .sidebar-sub{color:rgba(255,166,35,.8);font-size:10px;text-transform:uppercase;letter-spacing:1.2px;font-weight:700;}
    .sidebar-logo-circle{width:42px;height:42px;background:linear-gradient(135deg,var(--gold),#d4881a);border-radius:10px;display:flex;align-items:center;justify-content:center;font-weight:800;color:var(--primary-dark);font-size:16px;flex-shrink:0;}
    .logo-img--admin{width:42px;height:42px;object-fit:contain;background:#fff;border-radius:10px;padding:3px;box-shadow:0 4px 12px rgba(0,0,0,.2);transition:.3s;}
    .logo-img--admin:hover{transform:scale(1.05);}
    .nav-section-label{color:rgba(255,255,255,.35);font-size:10.5px;font-weight:700;text-transform:uppercase;letter-spacing:1.5px;padding:18px 20px 6px;}
    .sidebar-link{display:flex;align-items:center;gap:10px;padding:10px 20px;color:rgba(255,255,255,.72);text-decoration:none;border-radius:8px;margin:1px 8px;font-size:14px;font-weight:500;transition:.2s;}
    .sidebar-link i{width:20px;text-align:center;font-size:15px;}
    .sidebar-link:hover,.sidebar-link.active{background:rgba(255,255,255,.1);color:#fff;}
    .sidebar-link.active{border-left:3px solid var(--gold);background:rgba(245,166,35,.1);color:var(--gold);}
    /* Main */
    .admin-main{margin-left:var(--sidebar-w);min-height:100vh;display:flex;flex-direction:column;}
    .admin-topbar{background:#fff;border-bottom:1px solid #e2e8f0;padding:14px 28px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:100;box-shadow:0 2px 8px rgba(26,58,110,.06);}
    .admin-content{flex:1;padding:32px 28px;}
    .page-title-bar{margin-bottom:28px;}
    .page-title-bar h1{font-size:1.6rem;font-weight:800;color:var(--primary-dark);margin:0;}
    .page-title-bar .breadcrumb{font-size:13px;}
    /* Cards */
    .stat-card{background:#fff;border-radius:16px;padding:24px;border:1px solid #e2e8f0;transition:.3s;}
    .stat-card:hover{box-shadow:0 8px 30px rgba(26,58,110,.12);}
    .stat-icon-box{width:52px;height:52px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:22px;}
    .stat-num{font-size:1.9rem;font-weight:800;color:var(--primary-dark);}
    .stat-lbl{font-size:13px;color:#6b7c93;text-transform:uppercase;letter-spacing:.5px;}
    .admin-card{background:#fff;border-radius:16px;border:1px solid #e2e8f0;overflow:hidden;}
    .admin-card-header{padding:18px 24px;border-bottom:1px solid #e2e8f0;display:flex;align-items:center;justify-content:space-between;}
    .admin-card-body{padding:0;}
    /* Tables */
    .table{font-size:14px;}
    .table th{background:#f8fafc;font-weight:700;color:#6b7c93;font-size:12px;text-transform:uppercase;letter-spacing:.5px;border-bottom:2px solid #e2e8f0;padding:12px 16px;}
    .table td{padding:12px 16px;vertical-align:middle;border-color:#f0f4f8;}
    .badge-status-active{background:rgba(25,135,84,.1);color:#198754;border-radius:50px;padding:3px 12px;font-size:12px;font-weight:600;}
    .badge-status-inactive{background:rgba(220,53,69,.1);color:#dc3545;border-radius:50px;padding:3px 12px;font-size:12px;font-weight:600;}
    .badge-status-pending{background:rgba(255,193,7,.1);color:#856404;border-radius:50px;padding:3px 12px;font-size:12px;font-weight:600;}
    .btn-action{width:32px;height:32px;border-radius:8px;border:none;display:inline-flex;align-items:center;justify-content:center;font-size:13px;cursor:pointer;transition:.2s;}
    .btn-edit{background:rgba(26,58,110,.08);color:var(--primary);}
    .btn-delete{background:rgba(220,53,69,.08);color:#dc3545;}
    .btn-edit:hover{background:var(--primary);color:#fff;}
    .btn-delete:hover{background:#dc3545;color:#fff;}
    /* Forms */
    .modal-content{border-radius:16px;border:none;}
    .modal-header{background:linear-gradient(135deg,var(--primary-dark),var(--primary));color:#fff;border-radius:16px 16px 0 0;}
    .modal-header .btn-close{filter:invert(1);}
    .form-label{font-weight:600;font-size:13px;color:#6b7c93;text-transform:uppercase;letter-spacing:.5px;}
    .form-control,.form-select{border:1.5px solid #e2e8f0;border-radius:10px;padding:10px 14px;font-size:14.5px;font-family:'Outfit',sans-serif;}
    .form-control:focus,.form-select:focus{border-color:var(--primary);box-shadow:0 0 0 3px rgba(26,58,110,.12);}
    /* Toast */
    .admin-toast{position:fixed;top:24px;right:24px;z-index:9999;padding:14px 22px;border-radius:12px;color:#fff;font-weight:600;font-size:14px;box-shadow:0 8px 30px rgba(0,0,0,.2);display:none;animation:slideInRight .3s ease;}
    @keyframes slideInRight{from{transform:translateX(100%);opacity:0}to{transform:translateX(0);opacity:1}}
    /* Responsive */
    @media(max-width:992px){.admin-sidebar{transform:translateX(-100%)}.admin-main{margin-left:0}.admin-sidebar.open{transform:translateX(0)}}
    ::-webkit-scrollbar{width:5px}::-webkit-scrollbar-track{background:#f1f1f1}::-webkit-scrollbar-thumb{background:var(--primary);border-radius:3px}
  </style>
</head>
<body>

<!-- Sidebar -->
<aside class="admin-sidebar" id="adminSidebar">
  <div class="sidebar-header d-flex align-items-center gap-3">
    <div class="sidebar-logo">
      <?php if($_settings->info('logo')): ?>
        <img src="<?= base_url . $_settings->info('logo') ?>" alt="Logo" class="logo-img--admin">
      <?php else: ?>
        <div class="sidebar-logo-circle">BC</div>
      <?php endif; ?>
    </div>
    <div class="sidebar-brand-wrapper">
      <div class="sidebar-brand">Buddu CBS</div>
      <div class="sidebar-sub">Admin Panel</div>
    </div>
  </div>

  <nav class="pt-2 pb-4">
    <div class="nav-section-label">Main</div>
    <a href="<?= base_url ?>admin/" class="sidebar-link <?= ($pageTitle==='Dashboard')?'active':'' ?>"><i class="fas fa-tachometer-alt"></i> Dashboard</a>

    <div class="nav-section-label">Members</div>
    <a href="<?= base_url ?>admin/?page=members" class="sidebar-link <?= str_contains($pageTitle??'','Member')?'active':'' ?>"><i class="fas fa-users"></i> All Members</a>
    <a href="<?= base_url ?>admin/?page=member_form" class="sidebar-link"><i class="fas fa-user-plus"></i> Add Member</a>
    <a href="<?= base_url ?>admin/?page=savings" class="sidebar-link <?= ($pageTitle==='Savings Transactions')?'active':'' ?>"><i class="fas fa-piggy-bank"></i> Savings</a>
    <a href="<?= base_url ?>admin/?page=loans" class="sidebar-link <?= ($pageTitle==='Loan Applications')?'active':'' ?>"><i class="fas fa-hand-holding-usd"></i> Loans</a>
    <a href="<?= base_url ?>admin/?page=products" class="sidebar-link <?= ($pageTitle==='Sacco Products')?'active':'' ?>"><i class="fas fa-box"></i> Sacco Products</a>

    <div class="nav-section-label">Content</div>
    <a href="<?= base_url ?>admin/?page=events" class="sidebar-link <?= ($pageTitle==='Events')?'active':'' ?>"><i class="fas fa-calendar-alt"></i> Events</a>
    <a href="<?= base_url ?>admin/?page=blogs" class="sidebar-link <?= ($pageTitle==='Blog / News')?'active':'' ?>"><i class="fas fa-newspaper"></i> Blog / News</a>
    <a href="<?= base_url ?>admin/?page=notices" class="sidebar-link <?= ($pageTitle==='Notices')?'active':'' ?>"><i class="fas fa-bullhorn"></i> Notices</a>
    <a href="<?= base_url ?>admin/?page=appointments" class="sidebar-link <?= ($pageTitle==='Appointments')?'active':'' ?>"><i class="fas fa-calendar-check"></i> Appointments</a>

    <div class="nav-section-label">Chatbot</div>
    <a href="<?= base_url ?>admin/?page=chatbot_faqs" class="sidebar-link <?= str_contains($pageTitle??'','FAQ')?'active':'' ?>"><i class="fas fa-robot"></i> FAQ Knowledge Base</a>
    <a href="<?= base_url ?>admin/?page=chatbot_suggestions" class="sidebar-link <?= str_contains($pageTitle??'','Visitor')?'active':'' ?>"><i class="fas fa-question-circle"></i> Visitor Questions</a>

    <div class="nav-section-label">System</div>
    <a href="<?= base_url ?>admin/?page=admins" class="sidebar-link <?= ($pageTitle==='Admin Users')?'active':'' ?>"><i class="fas fa-user-shield"></i> Admin Users</a>
    <a href="<?= base_url ?>admin/?page=language" class="sidebar-link <?= ($pageTitle==='Language Editor')?'active':'' ?>"><i class="fas fa-language"></i> Language Editor</a>
    <a href="<?= base_url ?>admin/?page=exports" class="sidebar-link <?= ($pageTitle==='System Exports')?'active':'' ?>"><i class="fas fa-file-export"></i> Data Exports</a>
    <a href="<?= base_url ?>admin/?page=settings" class="sidebar-link <?= ($pageTitle==='System Settings')?'active':'' ?>"><i class="fas fa-cog"></i> Settings</a>
    <a href="<?= base_url ?>admin/?page=profile" class="sidebar-link"><i class="fas fa-user-circle"></i> My Profile</a>
    <a href="<?= base_url ?>admin/?admin_action=admin_logout" class="sidebar-link text-danger" onclick="return confirm('Log out?')"><i class="fas fa-sign-out-alt"></i> Logout</a>
  </nav>
</aside>

<!-- Main Area -->
<div class="admin-main">
  <!-- Top Bar -->
  <div class="admin-topbar">
    <div class="d-flex align-items-center gap-3">
      <button class="btn btn-sm border-0" onclick="document.getElementById('adminSidebar').classList.toggle('open')">
        <i class="fas fa-bars text-muted"></i>
      </button>
      <h6 class="mb-0 fw-700"><?= Security::e($pageTitle ?? 'Dashboard') ?></h6>
    </div>
    <div class="d-flex align-items-center gap-3">
      <a href="<?= base_url ?>" class="btn btn-sm text-muted border-0" target="_blank"><i class="fas fa-external-link-alt me-1"></i>View Site</a>
      <div class="dropdown">
        <button class="btn btn-sm btn-light rounded-pill d-flex align-items-center gap-2" data-bs-toggle="dropdown">
          <div style="width:32px;height:32px;background:linear-gradient(135deg,#1a3a6e,#2952a3);border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:13px">
            <?= strtoupper(substr(($_SESSION['admin_user']['name'] ?? 'A'), 0, 1)) ?>
          </div>
          <span style="font-size:13px;font-weight:600"><?= Security::e($_SESSION['admin_user']['name'] ?? 'Admin') ?></span>
          <i class="fas fa-chevron-down" style="font-size:11px"></i>
        </button>
        <ul class="dropdown-menu dropdown-menu-end" style="border-radius:12px;min-width:200px;border:1px solid #e2e8f0;box-shadow:0 8px 30px rgba(0,0,0,.1)">
          <li><a class="dropdown-item" href="<?= base_url ?>admin/?page=profile"><i class="fas fa-user me-2 text-primary"></i>My Profile</a></li>
          <li><a class="dropdown-item" href="<?= base_url ?>admin/?page=settings"><i class="fas fa-cog me-2 text-primary"></i>Settings</a></li>
          <li><hr class="dropdown-divider"></li>
          <li><a class="dropdown-item text-danger" href="<?= base_url ?>admin/?admin_action=admin_logout" onclick="return confirm('Log out?')"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
        </ul>
      </div>
    </div>
  </div>

  <!-- Content -->
  <div class="admin-content">
    <div class="page-title-bar">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-1">
          <li class="breadcrumb-item"><a href="<?= base_url ?>admin/">Home</a></li>
          <li class="breadcrumb-item active"><?= Security::e($pageTitle ?? '') ?></li>
        </ol>
      </nav>
      <h1><?= Security::e($pageTitle ?? 'Dashboard') ?></h1>
    </div>

    <?php
    $viewFile = base_app . 'app/views/' . ($bodyView ?? 'admin/dashboard') . '.php';
    if (file_exists($viewFile)) include $viewFile;
    ?>
  </div>
</div>

<!-- Toast -->
<div class="admin-toast" id="adminToast"></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
var _adminBaseUrl = '<?= base_url ?>';
var _adminCsrf = '<?= Security::generateToken() ?>';

function adminToast(msg, type){
  var t=document.getElementById('adminToast');
  var colors={success:'#198754',error:'#dc3545',warning:'#856404',info:'#0d6efd'};
  t.style.background=colors[type]||colors.info;
  t.textContent=msg; t.style.display='block';
  setTimeout(function(){t.style.display='none';},4000);
}

function confirmDelete(url, id, label){
  if(!confirm('Delete this '+label+'? This cannot be undone.')) return;
  var fd=new FormData(); fd.append('id',id); fd.append('csrf_token',_adminCsrf);
  fetch(url,{method:'POST',body:fd}).then(r=>r.json()).then(d=>{
    if(d.status==='success'){adminToast(label+' deleted.','success');setTimeout(()=>location.reload(),800);}
    else adminToast('Delete failed.','error');
  });
}
</script>
</body>
</html>
