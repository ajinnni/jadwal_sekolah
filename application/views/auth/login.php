<?php
defined('BASEPATH') or exit('No direct script access allowed');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Jadwal Sekolah</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Nunito', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: linear-gradient(180deg, #4e73df 10%, #224abe 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-card {
            max-width: 500px;
            width: 100%;
        }

        .card {
            border: none;
            border-radius: 0.35rem;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(33, 40, 50, 0.15);
        }

        .card-header {
            background-color: #fff;
            border-bottom: 1px solid #e3e6f0;
            padding: 1.5rem 1.5rem 0.5rem;
        }

        .card-body {
            padding: 1.5rem;
        }

        .form-control {
            border-radius: 0.35rem;
            border: 1px solid #d1d3e2;
            padding: 0.75rem 1rem;
            font-size: 0.85rem;
        }

        .form-control:focus {
            border-color: #bac8f3;
            box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
        }

        .btn-primary {
            background-color: #4e73df;
            border-color: #4e73df;
            padding: 0.75rem 1rem;
            font-size: 0.85rem;
            border-radius: 0.35rem;
        }

        .btn-primary:hover {
            background-color: #2e59d9;
            border-color: #2653d4;
        }

        .text-primary {
            color: #4e73df !important;
        }

        .small {
            font-size: 0.875rem;
        }

        .form-label {
            font-size: 0.85rem;
            font-weight: 600;
            color: #5a5c69;
            margin-bottom: 0.5rem;
        }

        .alert {
            border-radius: 0.35rem;
            font-size: 0.85rem;
        }

        .logo-text {
            font-size: 1.5rem;
            font-weight: 700;
            color: #5a5c69;
        }

        .logo-icon {
            color: #4e73df;
            font-size: 2rem;
        }

        hr {
            border-top: 1px solid #e3e6f0;
        }

        .register-link {
            text-decoration: none;
            color: #4e73df;
            font-size: 0.85rem;
        }

        .register-link:hover {
            color: #2e59d9;
            text-decoration: underline;
        }

        .hint-box {
            background-color: #f8f9fc;
            border-left: 3px solid #4e73df;
            padding: 0.75rem 1rem;
            border-radius: 0.35rem;
            font-size: 0.8rem;
            color: #5a5c69;
        }

        .hint-box ul {
            margin-bottom: 0;
            padding-left: 1.5rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-10 col-lg-12 col-md-9">
                <div class="card o-hidden border-0 shadow-lg my-5 login-card">
                    <div class="card-body p-0">
                        <div class="p-5">
                            <!-- Logo & Title -->
                            <div class="text-center mb-4">
                                <i class="fas fa-school logo-icon mb-2"></i>
                                <h1 class="h4 text-gray-900 mb-1">Jadwal Sekolah</h1>
                                <p class="small text-muted">Sistem Manajemen Jadwal Pelajaran</p>
                            </div>

                            <!-- Flash Messages -->
                            <?php if ($this->session->flashdata('message')): ?>
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    <i class="fas fa-check-circle"></i>
                                    <?php echo $this->session->flashdata('message'); ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            <?php endif; ?>

                            <?php if ($this->session->flashdata('error')): ?>
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <i class="fas fa-exclamation-circle"></i>
                                    <?php echo $this->session->flashdata('error'); ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            <?php endif; ?>

                            <?php if (isset($error)): ?>
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <i class="fas fa-exclamation-circle"></i>
                                    <?php echo $error; ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            <?php endif; ?>

                            <!-- Login Form -->
                            <form method="POST" action="<?php echo base_url('index.php/auth/login'); ?>" id="loginForm">
                                <div class="mb-3">
                                    <label class="form-label" for="nis">Username</label>
                                    <input type="text" class="form-control form-control-user" 
                                           id="nis" name="nis"  
                                           placeholder="Username"
                                           required autofocus>
                                </div>                                                  

                                <div class="mb-3">
                                    <label class="form-label" for="password">Password</label>
                                    <input type="password" class="form-control form-control-user" 
                                           id="password" name="password" 
                                           placeholder="Password" 
                                           required>
                                </div>

                                <button type="submit" class="btn btn-primary btn-user btn-block w-100">
                                    <i class="fas fa-sign-in-alt"></i> Login
                                </button>
                            </form>

                            <hr class="my-4">

                            <!-- Register Links -->
                            <div class="text-center">
                                <p class="small text-muted mb-2">Belum punya akun?</p>
                                <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                                    <a class="register-link me-3" href="<?php echo base_url('index.php/auth/register_siswa'); ?>">
                                        <i class="fas fa-user-plus"></i> Daftar Siswa
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>