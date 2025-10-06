<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>QR Planet - Register</title>

  <!-- Laravel CSS asset -->
  <link rel="stylesheet" href="{{ asset('register.css') }}" />

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet" />
</head>
<body>
     <header class="navbar">
    <div class="logo">QR Planet</div>
    <div class="nav-right">
        <a class="price "href="#">Pricing</a>
        <a class="log" href="{{ route('login') }}">Login</a>
      <a href="{{ route('register') }}" class="btn register-btn">Register</a>
      <img src="https://flagcdn.com/us.svg" alt="EN" class="lang-flag" />
    </div>
  </header>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header"><h1>Register Starter Plan</h1></div>
                <div class="hum"><p>30-days free trial. No credit card required.</p></div>

                <div class="card-body">
                    <div class="card">
                    <form method="POST" action="{{ route('register') }}">
                        @csrf
                                <p class="data">Your Contact Data</p>
                        <div class="row mb-3">
                            <label for="fastname" class="col-md-4 col-form-label text-md-end">Frist Name</label>

                            <div class="col-md-6">
                                <input id="fastname" type="text" class="form-control @error('fastname') is-invalid @enderror" name="fastname" value="{{ old('fastname') }}" required autocomplete="fastname" autofocus>

                                @error('fastname')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="lastname" class="col-md-4 col-form-label text-md-end">Last name</label>

                            <div class="col-md-6">
                                <input id="lastname" type="text" class="form-control @error('lastname') is-invalid @enderror" name="lastname" value="{{ old('lastname') }}" required autocomplete="lastname" autofocus>

                                @error('lastname')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="email" class="col-md-4 col-form-label text-md-end">{{ __('Email Address') }}</label>

                            <div class="col-md-6">
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email">

                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="country" class="col-md-4 col-form-label text-md-end">Country</label>

                            <div class="col-md-6">
                                <input id="country" type="text" class="form-control @error('country') is-invalid @enderror" name="country" value="{{ old('country') }}" required autocomplete="country" autofocus>

                                @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                         <!-- Account -->
                     <div class="section-title" style="margin-top: 30px;">Your Account</div>

                         <div class="row mb-3">
                            <label for="username" class="col-md-4 col-form-label text-md-end">Username</label>

                            <div class="col-md-6">
                                <input id="username" type="text" class="form-control @error('username') is-invalid @enderror" name="username" value="{{ old('username') }}" required autocomplete="username" autofocus>

                                @error('username')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                              <p class="note"><strong>https://</strong><em>qrplanet.com</em><br>
                                      This will be the subdomain under which you will login and the URL under which your trackable QR Codes will be encoded.</p>



                        <div class="row mb-3">
                            <label for="password" class="col-md-4 col-form-label text-md-end">{{ __('Password') }}</label>

                            <div class="col-md-6">
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="password-confirm" class="col-md-4 col-form-label text-md-end">{{ __('Confirm Password') }}</label>

                            <div class="col-md-6">
                                <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
                            </div>
                        </div>
                     </div>

                     <div class="checkbox">
                      <input type="checkbox" id="agree" required>
                       <label for="agree">I agree to the <a href="#">Privacy Policy</a> and the <a href="#">Terms of Service</a>.</label>
                          </div>

                         <div class="checkbox">
                          <input type="checkbox" id="newsletter">
                              <label for="newsletter">Yes, I want to receive your newsletter and be the first to discover cool new features on your platform.</label>
                                   </div>

                        <div class="row mb-0">
                            <div class="col-md-6 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                    {{ __('Register') }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>

