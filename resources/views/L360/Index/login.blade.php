<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library 360 Login</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
    <style>
    </style>
</head>
<body>
    <div class="container">
      <video autoplay loop muted plays-inline class="background-clip">
        <source src="{{ asset('video/bgvid.mp4') }}" type="video/mp4">
      </video>

        <div class="logo">
            <div>
              <img src="{{ asset('images/main_logo.png') }}" alt="Company logo" width="400" height="400">
            </div>
        </div>
        <div class="form-container">
            <h1>Welcome Back</h1>
            <form>
                <input type="email" placeholder="Email Address" required>
                <input type="password" placeholder="Password" required>
                <button type="submit">Sign In</button>
            </form>
            <div class="links">
                <a href="#">Forgot Password?</a>
                <a href="#">Create Account</a>
            </div>
        </div>
    </div>
</body>
</html>
