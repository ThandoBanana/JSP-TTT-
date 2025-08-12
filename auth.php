<?php $pageTitle = 'Sign In'; include __DIR__ . '/includes/header.php'; ?>
<section class="page-hero" style="background-image: linear-gradient(180deg, rgba(2,6,23,0.6), rgba(2,6,23,0.6)), url('https://images.unsplash.com/photo-1483412033650-1015ddeb83d1?q=80&w=1920&auto=format&fit=crop');">
  <div class="page-hero-inner">
    <h2>Welcome back</h2>
    <p>Sign in or create an account</p>
  </div>
</section>
<section class="auth-section">
  <form class="auth-form" id="authForm" onsubmit="return false;">
    <div class="form-row two-col">
      <div class="form-field">
        <label for="firstName">First Name</label>
        <input type="text" id="firstName" placeholder="Jane" required />
      </div>
      <div class="form-field">
        <label for="lastName">Surname</label>
        <input type="text" id="lastName" placeholder="Doe" required />
      </div>
    </div>
    <div class="form-row">
      <div class="form-field">
        <label for="email">Email</label>
        <input type="email" id="email" placeholder="jane@example.com" required />
      </div>
    </div>
    <div class="form-row two-col">
      <div class="form-field">
        <label for="phone">Phone Number</label>
        <input type="tel" id="phone" placeholder="+1 555 123 4567" />
      </div>
      <div class="form-field">
        <label for="password">Password</label>
        <input type="password" id="password" placeholder="••••••••" required />
      </div>
    </div>
    <div class="form-row">
      <button class="btn btn-primary" type="submit">Sign In</button>
      <button class="btn btn-ghost" type="button">Create Account</button>
    </div>
    <div class="divider"><span>OR</span></div>
    <div class="social-buttons">
      <button class="btn social google" type="button">Continue with Google</button>
      <button class="btn social apple" type="button">Continue with Apple</button>
      <button class="btn social facebook" type="button">Continue with Facebook</button>
    </div>
  </form>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>