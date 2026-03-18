<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login | Buddu CBS PEWOSA Sacco</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    body{font-family:'Outfit',sans-serif;background:linear-gradient(135deg,#0f2347 0%,#1a3a6e 50%,#2952a3 100%);min-height:100vh;display:flex;align-items:center;justify-content:center;}
    .login-card{background:#fff;border-radius:20px;padding:48px 40px;width:100%;max-width:420px;box-shadow:0 24px 64px rgba(0,0,0,.3);}
    .login-logo-circle{width:72px;height:72px;background:linear-gradient(135deg,#f5a623,#d4881a);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;box-shadow:0 4px 16px rgba(245,166,35,.4);}
    .form-control{border:1.5px solid #e2e8f0;border-radius:10px;padding:11px 14px;font-size:14.5px;}
    .form-control:focus{border-color:#1a3a6e;box-shadow:0 0 0 3px rgba(26,58,110,.12);}
    .btn-login{background:linear-gradient(135deg,#1a3a6e,#2952a3);color:#fff;border:none;border-radius:50px;padding:12px;font-weight:700;font-size:15px;transition:all .3s;}
    .btn-login:hover{transform:translateY(-2px);box-shadow:0 8px 24px rgba(26,58,110,.35);}
    .input-group-text{background:#f4f7fc;border-right:0;border-radius:10px 0 0 10px;border:1.5px solid #e2e8f0;border-right:none;color:#1a3a6e;}
    .input-group .form-control{border-left:0;border-radius:0 10px 10px 0;}
    .alert{border-radius:10px;font-size:14px;display:none;}
    .attempts-bar{height:4px;background:#fee;border-radius:2px;transition:.3s;}
    .attempts-bar-fill{height:100%;background:#dc3545;border-radius:2px;transition:.3s;}
  </style>
</head>
<body>
<div class="login-card">
  <div class="text-center mb-4">
    <div class="login-logo-circle"><span style="color:#0f2347;font-weight:800;font-size:22px">BC</span></div>
    <h4 class="fw-800 mb-1" style="color:#0f2347">Admin Portal</h4>
    <p class="text-muted small mb-0">Buddu CBS PEWOSA Sacco Limited</p>
  </div>

  <div class="alert alert-danger" id="loginAlert" role="alert"></div>
  <div class="alert alert-warning" id="lockedAlert" role="alert"></div>

  <form id="adminLoginForm">
    <input type="hidden" name="csrf_token" value="<?= Security::generateToken() ?>">
    <div class="mb-3">
      <label class="form-label fw-600 small text-muted">USERNAME</label>
      <div class="input-group">
        <span class="input-group-text"><i class="fas fa-user"></i></span>
        <input type="text" class="form-control" name="username" id="username" placeholder="Enter username" required autocomplete="username">
      </div>
    </div>
    <div class="mb-4">
      <label class="form-label fw-600 small text-muted">PASSWORD</label>
      <div class="input-group">
        <span class="input-group-text"><i class="fas fa-lock"></i></span>
        <input type="password" class="form-control" name="password" id="password" placeholder="Enter password" required autocomplete="current-password">
        <button class="btn border" type="button" onclick="togglePwd()" style="border-radius:0 10px 10px 0;border-left:none!important"><i class="fas fa-eye" id="pwdEyeIcon"></i></button>
      </div>
    </div>
    <button type="submit" class="btn btn-login w-100" id="loginBtn"><i class="fas fa-sign-in-alt me-2"></i>Sign In</button>
  </form>

  <div class="text-center mt-4">
    <a href="<?= base_url ?>" class="text-muted small text-decoration-none"><i class="fas fa-arrow-left me-1"></i>Back to Website</a>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
function togglePwd(){
  var f=document.getElementById('password'),i=document.getElementById('pwdEyeIcon');
  f.type=f.type==='password'?'text':'password';
  i.className=f.type==='password'?'fas fa-eye':'fas fa-eye-slash';
}

document.getElementById('adminLoginForm').addEventListener('submit',function(e){
  e.preventDefault();
  var btn=document.getElementById('loginBtn');
  btn.disabled=true;btn.innerHTML='<i class="fas fa-spinner fa-spin me-2"></i>Signing in...';
  document.getElementById('loginAlert').style.display='none';
  document.getElementById('lockedAlert').style.display='none';

  var fd=new FormData(this);
  fetch('<?= base_url ?>admin/?page=do_login',{method:'POST',body:fd})
    .then(function(r){return r.json();})
    .then(function(d){
      btn.disabled=false;btn.innerHTML='<i class="fas fa-sign-in-alt me-2"></i>Sign In';
      if(d.status==='success'){window.location.href='<?= base_url ?>admin/';}
      else if(d.status==='locked'){
        document.getElementById('lockedAlert').textContent=d.msg;
        document.getElementById('lockedAlert').style.display='block';
      } else {
        document.getElementById('loginAlert').textContent=d.msg||'Invalid credentials.';
        document.getElementById('loginAlert').style.display='block';
      }
    })
    .catch(function(){
      btn.disabled=false;btn.innerHTML='<i class="fas fa-sign-in-alt me-2"></i>Sign In';
      document.getElementById('loginAlert').textContent='Server error. Please try again.';
      document.getElementById('loginAlert').style.display='block';
    });
});
</script>
</body>
</html>
