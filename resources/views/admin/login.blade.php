<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Azrar Admin — Login</title>
<style>
  body{margin:0;background:#06060b;color:#f1f1f8;font-family:system-ui,'Segoe UI',Roboto,sans-serif;display:grid;place-items:center;min-height:100vh}
  form{background:#0c0c16;border:1px solid #232338;border-radius:16px;padding:34px;width:340px}
  h1{font-size:20px;margin:0 0 6px;font-weight:600}
  .sub{color:#8c8ca6;font-size:13px;margin:0 0 20px}
  label{display:block;font-size:12px;color:#8c8ca6;margin:14px 0 6px;text-transform:uppercase;letter-spacing:.04em}
  input{width:100%;box-sizing:border-box;padding:12px 14px;border-radius:10px;border:1px solid #232338;background:#12121f;color:#fff;font-size:15px}
  .row{display:flex;align-items:center;gap:8px;margin-top:14px;color:#8c8ca6;font-size:13px}
  .row input{width:auto}
  button{width:100%;margin-top:18px;padding:12px;border:0;border-radius:10px;cursor:pointer;color:#fff;font-weight:600;font-size:15px;
    background:linear-gradient(120deg,#6c8cff,#a06cff)}
  .err{color:#ff8a8a;font-size:13px;margin-top:12px}
</style>
</head>
<body>
<form method="post" action="{{ route('admin.login.attempt') }}">
  @csrf
  <h1>Azrar Admin</h1>
  <p class="sub">Sign in to manage your portfolio.</p>

  <label>Email</label>
  <input type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" autofocus>

  <label>Password</label>
  <input type="password" name="password" placeholder="••••••••">

  <label class="row"><input type="checkbox" name="remember" value="1"> Remember me</label>

  <button type="submit">Sign in</button>

  @error('email')<div class="err">{{ $message }}</div>@enderror
</form>
</body>
</html>
