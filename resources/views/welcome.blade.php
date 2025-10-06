<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR Planet - QR Code Generator</title>
    <link rel="stylesheet" href="{{ asset ('style.css') }}">
</head>
<body>

  <header class="navbar">
    <div class="logo">QR Planet</div>
    <nav class="nav-links">
    <div class="dropdown">
        <span class="dropbtn">Solutions</span>
        <div class="dropdown-content">
            <a href="#">Marketing</a>
            <a href="#">Sales</a>
            <a href="#">Analytics</a>
        </div>
    </div>

    <div class="dropdown">
        <span class="dropbtn">Resources</span>
        <div class="dropdown-content">
            <a href="#">Blog</a>
            <a href="#">Guides</a>
            <a href="#">Support</a>
        </div>
    </div>

    <div class="dropdown">
        <span class="dropbtn">Features</span>
        <div class="dropdown-content">
            <a href="#">Feature A</a>
            <a href="#">Feature B</a>
            <a href="#">Feature C</a>
        </div>
    </div>

    <div class="dropdown">
        <span class="dropbtn">Pricing</span>
        <div class="dropdown-content">
            <a href="#">Basic</a>
            <a href="#">Pro</a>
            <a href="#">Enterprise</a>
        </div>
    </div>
</nav>

    <div class="auth-buttons">
        <a href="{{ route('login')}}" class="login">Login</a>
        <a href="{{ route('register')}}" class="register">Register</a>
    </div>
</header>


    <main class="container">
        <section class="left-panel">
            <h1>Your professional all-in-one QR Code solution</h1>
            <div class="tabs">
                <button class="tab active">Link</button>
                <button class="tab">Text</button>
                <button class="tab">V-card</button>
                <button class="tab">PDF</button>
                <button class="tab">More</button>
            </div>
            <input type="text" class="url-input" placeholder="https://qrplanet.com">
            <div class="options">
                <button>Design Templates</button>
                <button>Your Logo</button>
                <button>Your Colors</button>
                <button>Custom Frames</button>
                <button>Patterns</button>
            </div>
        </section>

        <section class="right-panel">
            <div class="qr-placeholder"></div>
            <button class="create-btn">Create your dynamic QR Code</button>
        </section>
    </main>

</body>
</html>
