<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Simple Blue Login</title>
  <style>
    body {
      display: flex; justify-content: center; align-items: center;
      height: 100vh; background: #e3f2fd; font-family: sans-serif;
    }
    .login-box {
      background: white; padding: 2rem; border-radius: 10px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1); width: 320px;
    }
    h2 { text-align: center; margin-bottom: 1rem; color: #1565c0; }
    input { width: 100%; padding: 10px; margin: 8px 0;
      border: 1px solid #ccc; border-radius: 6px; }
    button { width: 100%; padding: 10px; border: none; border-radius: 6px;
      background: #1565c0; color: white; font-weight: bold; cursor: pointer; }
    button:hover { background: #0d47a1; }
  </style>
</head>
<body>
  <div class="login-box">
    <h2>Login</h2>
    <form action="{{ url('login') }}" method="post">
        @csrf
    <input type="text" name="email" placeholder="Email or Phone" />
    <input type="password" name="password" placeholder="Password" />
    <button type="submit">Login</button>
    </form>
  </div>
</body>
</html>
