<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>QR Planet - Password Login</title>

  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="{{ asset ('password.css') }}" />
</head>
<body>
  <header class="navbar">
    <div class="logo">QR Planet</div>
    <div class="nav-right">
      <a href="#" class="btn register-btn">Register</a>
      <img src="https://flagcdn.com/us.svg" alt="EN" class="lang-flag" />
    </div>
  </header>

  <main class="login-container">
    <h1>Login</h1>

    <div class="login-box">
      <form action="{{ route ('login.password') }}" method="POST">
        @csrf  

        <!-- Required: hidden email from session -->
        <input type="hidden" name="email" value="{{ session('email') }}" />
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required />

        <button type="submit" class="btn login-btn">Login</button>
      </form>

      <div class="forgot-section">
        <p><strong>Forgot Password?</strong></p>
        <p>
          If you forgot your password, just enter your username and click on
          <strong>One-Time-Login</strong>. We will send you a one time accessible login link.
        </p>
        <a href="#" class="one-time-login">One-Time Login ›</a>
      </div>
    </div>
  </main>
</body>
</html>
