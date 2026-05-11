<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Admin Login</title>
  <style>
    body { font-family: sans-serif; display:flex; justify-content:center; align-items:center;
      min-height:100vh; background:#f0f4ff; }
    .card { background:#fff; padding:2rem; border-radius:16px; width:360px; box-shadow:0 8px 32px rgba(0,0,0,.1); }
    h2 { color:#1a3a6b; margin-bottom:1.5rem; }
    input { width:100%; padding:12px; border:2px solid #e5e7eb; border-radius:10px;
      margin-bottom:1rem; font-size:14px; }
    button { width:100%; padding:12px; background:#1a3a6b; color:#fff;
      border:none; border-radius:10px; font-size:15px; cursor:pointer; }
  </style>
</head>
<body>
  <div class="card">
    <h2>🔐 Admin Login</h2>
    @if($errors->any())
      <p style="color:red;margin-bottom:1rem;">{{ $errors->first() }}</p>
    @endif
    <form method="POST" action="/admin/login">
      @csrf
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit">Masuk</button>
    </form>
  </div>
</body>
</html>