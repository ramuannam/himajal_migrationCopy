<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta http-equiv="x-ua-compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Himajal | Employee Login</title>
  <link rel="icon" href="<?= base_url(); ?>assets/images/favicon.ico" type="image/x-icon">
  <link rel="stylesheet" href="<?= base_url(); ?>assets/plugins/bootstrap/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?= base_url(); ?>assets/plugins/font-awesome/css/font-awesome.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= base_url(); ?>assets/css/himajal-theme.css?v=<?= filemtime(FCPATH . 'assets/css/himajal-theme.css') ?>">
  <link rel="stylesheet" href="<?= base_url(); ?>assets/css/himajal-auth-exact.css?v=<?= filemtime(FCPATH . 'assets/css/himajal-auth-exact.css') ?>">
</head>
<body class="himajal-auth">
  <main class="container-fluid page-body-wrapper full-page-wrapper auth-page p-0">
    <section class="content-wrapper">
      <div class="auth-shell">
        <aside class="auth-brand-panel">
          <div class="auth-water-art" aria-hidden="true"><span></span><span></span><span></span></div>
          <div class="auth-brand-content">
            <div class="auth-logo-lockup"><img class="auth-logo" src="<?= base_url(); ?>assets/images/himajal-logo-login.webp" alt="Himajal"></div>
            <h1>Welcome back</h1>
            <p>Sign in to your Employee account</p>
            <span class="auth-role-badge"><i class="fa fa-users"></i> Employee portal</span>
          </div>
        </aside>
        <section class="auth-form-panel">
          <div class="auth-form">
            <h2>Sign in</h2>
            <p class="intro">Enter your account details to continue.</p>
            <?php if ($message = $this->session->flashdata('message')): ?>
              <div class="alert alert-danger text-center"><?= $message ?></div>
            <?php endif; ?>
            <?php if ($error = $this->session->flashdata('error')): ?>
              <div class="alert alert-danger text-center"><?= $error ?></div>
            <?php endif; ?>
            <?= form_open('logins/login', 'class="form-horizontal"') ?>
              <div class="form-group">
                <label for="username">Username</label>
                <div class="auth-field">
                  <i class="fa fa-user-o"></i>
                  <?= form_input(['name' => 'username', 'id' => 'username', 'type' => 'text', 'class' => 'form-control', 'required' => '', 'placeholder' => 'Enter your username', 'value' => set_value('username')]) ?>
                </div>
                <?= form_error('username') ?>
              </div>
              <div class="form-group">
                <label for="password">Password</label>
                <div class="auth-field">
                  <i class="fa fa-lock"></i>
                  <?= form_password(['name' => 'password', 'id' => 'password', 'class' => 'form-control', 'required' => '', 'placeholder' => 'Enter your password']) ?>
                  <button class="password-toggle" type="button" aria-label="Show password" aria-pressed="false"><i class="fa fa-eye" aria-hidden="true"></i></button>
                </div>
              </div>
              <?= form_submit(['name' => 'submit', 'class' => 'auth-submit', 'value' => 'Sign In']) ?>
            <?= form_close() ?>
            <div class="auth-links"><span>Need a different account?</span><a href="<?= base_url('logins/service_login') ?>"><i class="fa fa-wrench"></i> Service Provider Login</a></div>
            <p class="auth-copyright">&copy; <?= date('Y') ?> Divyank Industries Pvt. Ltd. &nbsp;·&nbsp; All rights reserved</p>
          </div>
        </section>
      </div>
    </section>
  </main>
  <script src="<?= base_url(); ?>assets/js/himajal-auth.js?v=<?= filemtime(FCPATH . 'assets/js/himajal-auth.js') ?>"></script>
</body>
</html>
