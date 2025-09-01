 @extends('auth.layouts.app')

@section('content')

<style>
/* Background gradient dengan animasi */
body {
    font-family: 'Nunito', sans-serif;
    margin: 0;
}
.bg-gradient {
    background: linear-gradient(135deg, #2563eb, #9333ea);
    background-size: 200% 200%;
    animation: gradientMove 10s ease infinite;
}
@keyframes gradientMove {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

/* Card Login Glassmorphism */
.login-card {
    background: rgba(255, 255, 255, 0.92);
    backdrop-filter: blur(12px);
    border-radius: 1.5rem;
    padding: 2.5rem;
    box-shadow: 0 8px 30px rgba(0,0,0,0.15);
    border: 2px solid rgba(255, 255, 255, 0.4);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    width: 100%;
}
.login-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 40px rgba(0,0,0,0.25);
}
.login-card h3 {
    font-weight: 700;
    color: #1e3a8a;
}
.login-subtitle {
    font-size: 0.95rem;
    color: #6b7280;
    margin-bottom: 1.5rem;
    text-align: center;
}

/* Input dengan ikon */
.input-group-text {
    background: transparent;
    border: none;
    font-size: 1rem;
    color: #6b7280;
    padding: 0.45rem 0.6rem;
    transition: transform 0.3s ease, color 0.3s ease;
}
.input-group:focus-within .input-group-text {
    transform: translateX(4px);
    color: #2563eb;
}
.form-control {
    border-radius: 0.75rem;
    padding-left: 0.75rem;
    transition: box-shadow 0.3s ease, border-color 0.3s ease;
}
.form-control:focus {
    box-shadow: 0 0 8px rgba(37, 99, 235, 0.35);
    border-color: #2563eb;
}

/* Tombol login */
.btn-login {
    background: linear-gradient(90deg, #2563eb, #1e3a8a);
    color: #fff;
    font-weight: 600;
    border: none;
    border-radius: 0.75rem;
    transition: 0.3s ease;
    box-shadow: 0 4px 15px rgba(30,58,138,0.25);
}
.btn-login:hover {
    background: linear-gradient(90deg, #1e3a8a, #2563eb);
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(30,58,138,0.4);
}

/* Toggle password */
.toggle-password {
    cursor: pointer;
    color: #6b7280;
    transition: color 0.3s ease;
}
.toggle-password:hover {
    color: #2563eb;
}

/* Logo */
.login-image {
    max-height: 280px;
    max-width: 100%;
    object-fit: contain;
    transition: transform 0.3s ease;
}
.login-image:hover {
    transform: scale(1.07);
}

/* Responsive design */
@media (max-width: 991.98px) {
    .login-card {
        padding: 2rem;
    }
}
@media (max-width: 767.98px) {
    .login-card {
        padding: 1.5rem;
    }
    .login-image {
        max-height: 150px;
        margin-bottom: 1.5rem;
    }
    .login-card h3 {
        font-size: 1.4rem;
    }
    .login-subtitle {
        font-size: 0.85rem;
    }
    .form-control {
        font-size: 0.9rem;
    }
    .btn-login {
        font-size: 0.95rem;
    }
}
@media (max-width: 480px) {
    .login-card {
        padding: 1.2rem;
        border-radius: 1rem;
    }
    .login-image {
        max-height: 120px;
    }
    .login-card h3 {
        font-size: 1.2rem;
    }
}
</style>

<section class="vh-100 bg-gradient d-flex align-items-center">
  <div class="container py-5 h-100">
    <div class="row d-flex align-items-center justify-content-center h-100">

      <!-- Logo -->
      <div class="col-12 col-md-6 d-flex justify-content-center mb-4 mb-md-0">
        <img src="{{ asset('image/logo_THC.PNG') }}" 
             class="img-fluid rounded shadow login-image" 
             alt="Login image" />
      </div>

      <!-- Form Login -->
      <div class="col-12 col-md-6 col-lg-5">
        <div class="login-card">
          <h3 class="text-center">Welcome Back</h3>
          <p class="login-subtitle">Silakan login untuk melanjutkan ke dashboard</p>

          <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email -->
            <div class="mb-3">
              <label for="email" class="form-label fw-semibold">Email address</label>
              <div class="input-group">
                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                <input id="email" type="email"
                       class="form-control @error('email') is-invalid @enderror"
                       name="email" value="{{ old('email') }}" required autocomplete="email" autofocus
                       placeholder="Enter your email" />
                @error('email')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>

            <!-- Password -->
            <div class="mb-3">
              <label for="password" class="form-label fw-semibold">Password</label>
              <div class="input-group">
                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                <input id="password" type="password"
                       class="form-control @error('password') is-invalid @enderror"
                       name="password" required autocomplete="current-password"
                       placeholder="Enter your password" />
                <span class="input-group-text toggle-password" onclick="togglePassword()">
                  <i class="fas fa-eye" id="toggleIcon"></i>
                </span>
                @error('password')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>

            <!-- Submit -->
            <button type="submit" class="btn btn-login w-100 py-2">
              <i class="fas fa-sign-in-alt me-2"></i> Sign In
            </button>
          </form>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- FontAwesome -->
<script src="https://kit.fontawesome.com/yourkit.js" crossorigin="anonymous"></script>
<script>
function togglePassword() {
  const password = document.getElementById("password");
  const toggleIcon = document.getElementById("toggleIcon");
  if (password.type === "password") {
    password.type = "text";
    toggleIcon.classList.remove("fa-eye");
    toggleIcon.classList.add("fa-eye-slash");
  } else {
    password.type = "password";
    toggleIcon.classList.remove("fa-eye-slash");
    toggleIcon.classList.add("fa-eye");
  }
}
</script>

@endsection
