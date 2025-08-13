<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Login</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap 5 CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(135deg, #667eea, #764ba2);
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .login-card {
      background: #fff;
      padding: 40px;
      border-radius: 20px;
      box-shadow: 0 15px 30px rgba(0,0,0,0.1);
      width: 100%;
      max-width: 400px;
      animation: fadeIn 1s ease;
    }

    .form-floating input:focus ~ label,
    .form-floating input:not(:placeholder-shown) ~ label {
      color: #667eea;
    }

    .form-control{
      border: 2px solid darkgrey;
    }

    .form-control:focus {
      border-color: #667eea;
      box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    }

    .login-btn {
      background-color: #667eea;
      border: none;
      transition: background-color 0.3s ease;
    }

    .login-btn:hover {
      background-color: #5a67d8;
    }

    .forgot-link {
      font-size: 14px;
      text-align: right;
    }

    .forgot-link a {
      color: #667eea;
      text-decoration: none;
    }

    .forgot-link a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

<div class="login-card">
  <h2 class="text-center mb-4">Login</h2>

  <!-- General Login Error -->
  <?php if ($this->session->flashdata('login_error')): ?>
    <div class="alert alert-danger">
      <?= $this->session->flashdata('login_error'); ?>
    </div>
  <?php endif; ?>

  <form method="post" action="<?= base_url('admin/login_user'); ?>">
    <div class="form-floating mb-3">
      <input type="email" class="form-control" name="email" id="email" placeholder="Email ID" value="<?= set_value('email'); ?>">
      <label for="email">Email ID</label>
      <?= form_error('email', '<small class="text-danger">', '</small>'); ?>
    </div>

    <div class="form-floating mb-2 position-relative">
  <input type="password" class="form-control" name="password" id="password" placeholder="Password">
  <label for="password">Password</label>
  <?= form_error('password', '<small class="text-danger">', '</small>'); ?>
<!-- 
    <div class="forgot-link mb-3">
      <a href="<?= base_url('admin/forget')?>">Forgot Password?</a>
    </div> -->
    <div class="mb-3"></div>
    <input type="submit" name="login" value="Login" class="btn login-btn w-100 py-2 text-white"/>
     </div>
  </form>
</div>

  <!-- Bootstrap JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
