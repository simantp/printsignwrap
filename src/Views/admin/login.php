<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PrintSignWrap CMS - Admin Dashboard Login</title>
  <link rel="stylesheet" href="<?php echo $route($adminCssFile); ?>">
</head>
<body>

  <!-- Secure Login Modal View -->
  <div class="login-view" id="login-view" style="display: flex;">
    <div class="login-card">
      <div class="login-logo" style="justify-content: center; margin-bottom: 24px;">
        <img src="<?php echo $route('public/assets/images/logo.png'); ?>" alt="PrintSignWrap Logo" style="max-height: 48px; width: auto; object-fit: contain;">
      </div>
      <h2 class="login-title">Welcome Back</h2>
      <p class="login-subtitle">Please sign in to manage your website.</p>
      
      <!-- Login Error Alert -->
      <?php if (!empty($error)): ?>
      <div class="login-error" style="display: block;"><?php echo $escape($error); ?></div>
      <?php endif; ?>
      
      <form id="admin-login-form" class="login-form" method="POST" action="<?php echo $route('admin'); ?>">
        <!-- CSRF Token -->
        <input type="hidden" name="csrf_token" value="<?php echo \App\Core\Session::getCsrfToken(); ?>">

        <div class="login-input-group">
          <label for="admin-username">Administrator Username</label>
          <input type="text" id="admin-username" name="username" class="login-input" required placeholder="Enter username" style="margin-bottom:12px;">
        </div>

        <div class="login-input-group">
          <label for="admin-password">Administrator Password</label>
          <input type="password" id="admin-password" name="password" class="login-input" required placeholder="Enter password">
        </div>
        <button type="submit" class="login-btn" id="btn-login-submit" style="margin-top:20px;">Login Dashboard</button>
      </form>
    </div>
  </div>

  <?php if (!empty($error)): ?>
  <script>
    // Add shaking animation on validation error
    document.querySelector('.login-card').classList.add('shake');
    setTimeout(() => {
      document.querySelector('.login-card').classList.remove('shake');
    }, 400);
  </script>
  <?php endif; ?>

</body>
</html>
