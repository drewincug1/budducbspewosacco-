<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Page Not Found | BCPS Sacco</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;700;800&display=swap" rel="stylesheet">
  <style>
    body{font-family:'Outfit',sans-serif;background:#f4f7fc;display:flex;align-items:center;justify-content:center;min-height:100vh;}
    .e-num{font-size:7rem;font-weight:800;background:linear-gradient(135deg,#1a3a6e,#2952a3);-webkit-background-clip:text;-webkit-text-fill-color:transparent;line-height:1;}
  </style>
</head>
<body>
  <div class="text-center p-4">
    <div class="e-num">404</div>
    <h3 class="mt-3 mb-2" style="color:#0f2347">Page Not Found</h3>
    <p class="text-muted mb-4">The page you are looking for doesn't exist or has been moved.</p>
    <a href="<?= defined('base_url') ? base_url : '/' ?>" class="btn btn-primary rounded-pill px-4">Go to Homepage</a>
  </div>
</body>
</html>
