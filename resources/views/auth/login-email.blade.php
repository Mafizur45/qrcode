<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>QR Planet - Login</title>

  <!-- Laravel CSS asset -->
  <link rel="stylesheet" href="{{ asset('login.css') }}" />

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet" />
</head>
<body>
  <header class="navbar">
    <div class="logo">QR Planet</div>
    <div class="nav-right">
      <a href="{{ route('register') }}" class="btn register-btn">Register</a>
      <img src="https://flagcdn.com/us.svg" alt="EN" class="lang-flag" />
    </div>
  </header>

  <main class="login-container">
    <h1>Login</h1>

    <div class="login-box">
      <form method="POST" action="{{ route('login.email') }}">
        @csrf

        <label for="email">Your E-Mail</label>
        <input type="email" id="email" name="email" placeholder="you@example.com" required />

        <button type="submit" class="btn login-btn">Login</button>
      </form>

      <div class="divider">or</div>

      <button class="btn google-btn">
        <img src="https://developers.google.com/identity/images/g-logo.png" alt="G" />
        Continue with Google
      </button>

      <a href="{{ route('password.request') }}" class="other-options">Forgot Password?</a>
    </div>

    <section class="info-section">
      <h2>Find account holder of a free QR Code</h2>
      <p>
        If you forgot the email of your free account you can enter the URL of your QR Code to see from which email it has been registered.
      </p>
    </section>
  </main>
</body>
</html>
