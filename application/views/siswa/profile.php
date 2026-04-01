<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Siswa - Portal Siswa</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Nunito', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background-color: #f8f9fc;
        }

        #wrapper {
            display: flex;
        }

        #sidebar-wrapper {
            min-height: 100vh;
            width: 224px;
            background: linear-gradient(180deg, #36b9cc 10%, #258391 100%);
            transition: margin 0.25s ease-out;
        }

        .sidebar-heading {
            padding: 0.875rem 1.25rem;
            text-align: center;
            font-size: 1.2rem;
            font-weight: 800;
            color: #fff;
        }

        .list-group-item {
            border: none;
            background-color: transparent;
            color: rgba(255, 255, 255, 0.8);
            padding: 1rem 1.25rem;
            font-size: 0.85rem;
        }

        .list-group-item:hover {
            background-color: rgba(255, 255, 255, 0.1);
            color: #fff;
        }

        .list-group-item.active {
            background-color: rgba(255, 255, 255, 0.15);
            color: #fff;
            font-weight: 700;
        }

        .list-group-item i {
            margin-right: 0.5rem;
            width: 16px;
        }

        #page-content-wrapper {
            flex: 1;
            min-width: 0;
        }

        .topbar {
            height: 4.375rem;
            background-color: #fff;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        }

        .topbar .navbar-nav .nav-item .nav-link {
            height: 4.375rem;
            display: flex;
            align-items: center;
            padding: 0 0.75rem;
        }

        .container-fluid {
            padding: 1.5rem;
        }

        .h3 {
            font-size: 1.75rem;
            font-weight: 400;
            color: #5a5c69;
        }

        .card {
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
            border: none;
            margin-bottom: 1.5rem;
        }

        .card-header {
            background-color: #f8f9fc;
            border-bottom: 1px solid #e3e6f0;
            padding: 0.75rem 1.25rem;
            font-weight: 700;
            font-size: 0.875rem;
            color: #36b9cc;
        }

        .card-body {
            padding: 1.25rem;
        }

        /* Profile Header */
        .profile-header {
            background: linear-gradient(135deg, #36b9cc 0%, #258391 100%);
            color: white;
            padding: 2rem;
            border-radius: 0.5rem 0.5rem 0 0;
            text-align: center;
            position: relative;
        }

        .profile-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            border: 5px solid white;
            margin: 0 auto 1rem;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            color: #36b9cc;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        }

        .profile-name {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 0.25rem;
        }

        .profile-subtitle {
            opacity: 0.9;
            font-size: 1rem;
        }

        /* Profile Info Table */
        .profile-table {
            margin: 0;
        }

        .profile-table td {
            padding: 0.75rem;
            border-bottom: 1px solid #e3e6f0;
        }

        .profile-table td:first-child {
            font-weight: 600;
            color: #5a5c69;
            width: 40%;
        }

        .profile-table td:last-child {
            color: #858796;
        }

        .profile-table tr:last-child td {
            border-bottom: none;
        }

        /* Edit Button */
        .btn-edit-profile {
            background: #36b9cc;
            color: white;
            border: none;
            padding: 0.5rem 1.5rem;
            border-radius: 0.35rem;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-edit-profile:hover {
            background: #258391;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 0.5rem 1rem rgba(54, 185, 204, 0.25);
        }

        /* Form styling */
        .form-control, .form-select {
            font-size: 0.85rem;
            border-radius: 0.35rem;
            border: 1px solid #d1d3e2;
        }

        .form-control:focus, .form-select:focus {
            border-color: #36b9cc;
            box-shadow: 0 0 0 0.2rem rgba(54, 185, 204, 0.25);
        }

        .form-label {
            font-size: 0.85rem;
            font-weight: 600;
            color: #5a5c69;
            margin-bottom: 0.5rem;
        }

        /* Modal */
        .modal-header {
            background-color: #36b9cc;
            color: white;
        }

        .modal-title {
            font-weight: 700;
        }

        .btn-close-white {
            filter: brightness(0) invert(1);
        }

        .sidebar-divider {
            height: 0;
            margin: 0.5rem 0;
            border-top: 1px solid rgba(255, 255, 255, 0.15);
        }

        .alert {
            border-radius: 0.35rem;
            border: none;
        }

        @media (max-width: 768px) {
            #sidebar-wrapper {
                margin-left: -224px;
            }

            #sidebar-wrapper.show {
                margin-left: 0;
            }

            #page-content-wrapper {
                min-width: 100vw;
            }

            .profile-table td:first-child {
                width: 50%;
            }
        }
    </style>
</head>
<body>
    <div id="wrapper">
        <!-- Sidebar -->
        <div id="sidebar-wrapper">
            <div class="sidebar-heading">
                <i class="fas fa-graduation-cap"></i> Portal Siswa
            </div>
            
            <div class="list-group list-group-flush">
                <a href="<?php echo base_url('index.php/siswa/dashboard'); ?>" class="list-group-item list-group-item-action">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>

                <a href="<?php echo base_url('index.php/siswa/jadwal'); ?>" class="list-group-item list-group-item-action">
                    <i class="fas fa-fw fa-calendar-alt"></i>
                    <span>Jadwal Pelajaran</span>
                </a>

                <a href="<?php echo base_url('index.php/siswa/profile'); ?>" class="list-group-item list-group-item-action active">
                    <i class="fas fa-fw fa-user"></i>
                    <span>Profile</span>
                </a>

                <hr class="sidebar-divider d-none d-md-block">
            </div>
        </div>

        <!-- Page Content -->
        <div id="page-content-wrapper">
            <!-- Topbar -->
            <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top">
                <button class="btn btn-link d-md-none rounded-circle mr-3" id="sidebarToggleTop">
                    <i class="fa fa-bars"></i>
                </button>

                <ul class="navbar-nav ml-auto">
                    <li class="nav-item dropdown no-arrow">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" 
                           data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <span class="mr-2 d-none d-lg-inline text-gray-600 small">
                                <?php echo isset($siswa) ? $siswa->nama : 'Siswa'; ?>
                            </span>
                            <i class="fas fa-user-circle fa-2x text-gray-400"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end shadow animated--grow-in" aria-labelledby="userDropdown">
                            <a class="dropdown-item" href="<?php echo base_url('index.php/siswa/profile'); ?>">
                                <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                                Profile
                            </a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="<?php echo base_url('index.php/auth/logout'); ?>">
                                <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                Logout
                            </a>
                        </div>
                    </li>
                </ul>
            </nav>

            <!-- Page Content -->
            <div class="container-fluid">
                <div class="d-sm-flex align-items-center justify-content-between mb-4">
                    <h1 class="h3 mb-0 text-gray-800">Profile Siswa</h1>
                </div>

                <?php if($this->session->flashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle"></i> <?php echo $this->session->flashdata('success'); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if($this->session->flashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-triangle"></i> <?php echo $this->session->flashdata('error'); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="row">
                    <div class="col-lg-4">
                        <!-- Profile Card -->
                        <div class="card shadow">
                            <div class="profile-header">
                                <div class="profile-avatar">
                                    <i class="fas fa-user"></i>
                                </div>
                                <div class="profile-name">
                                    <?php echo isset($siswa) ? $siswa->nama : 'Nama Siswa'; ?>
                                </div>
                                <div class="profile-subtitle">
                                    NIS: <?php echo isset($siswa) ? $siswa->nis : '-'; ?>
                                </div>
                            </div>
                            <div class="card-body text-center">
                                <button class="btn btn-edit-profile" data-bs-toggle="modal" data-bs-target="#editModal">
                                    <i class="fas fa-edit"></i> Edit Profile
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-8">
                        <!-- Data Pribadi -->
                        <div class="card shadow mb-4">
                            <div class="card-header">
                                <i class="fas fa-user-circle"></i> Data Pribadi
                            </div>
                            <div class="card-body">
                                <table class="profile-table table table-borderless mb-0">
                                    <tr>
                                        <td>Nama Lengkap</td>
                                        <td>: <?php echo isset($siswa) ? $siswa->nama : '-'; ?></td>
                                    </tr>
                                    <tr>
                                        <td>NIS</td>
                                        <td>: <?php echo isset($siswa) ? $siswa->nis : '-'; ?></td>
                                    </tr>
                                    <tr>
                                        <td>Jenis Kelamin</td>
                                        <td>: <?php echo isset($siswa) && isset($siswa->jenis_kelamin) ? ($siswa->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan') : '-'; ?></td>
                                    </tr>
                                    <tr>
                                        <td>Tempat, Tanggal Lahir</td>
                                        <td>: <?php echo isset($siswa) && isset($siswa->tempat_lahir) ? $siswa->tempat_lahir : '-'; ?>, 
                                           <?php echo isset($siswa) && isset($siswa->tanggal_lahir) ? date('d F Y', strtotime($siswa->tanggal_lahir)) : '-'; ?></td>
                                    </tr>
                                    <tr>
                                        <td>Alamat</td>
                                        <td>: <?php echo isset($siswa) && isset($siswa->alamat) ? $siswa->alamat : '-'; ?></td>
                                    </tr>
                                    <tr>
                                        <td>No. Telepon</td>
                                        <td>: <?php echo isset($siswa) && isset($siswa->no_telp) ? $siswa->no_telp : '-'; ?></td>
                                    </tr>
                                    <tr>
                                        <td>Email</td>
                                        <td>: <?php echo isset($siswa) && isset($siswa->email) ? $siswa->email : '-'; ?></td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                        <!-- Data Akademik -->
                        <div class="card shadow mb-4">
                            <div class="card-header">
                                <i class="fas fa-graduation-cap"></i> Data Akademik
                            </div>
                            <div class="card-body">
                                <table class="profile-table table table-borderless mb-0">
                                    <tr>
                                        <td>Kelas</td>
                                        <td>: <?php echo isset($siswa) && isset($siswa->nama_kelas) ? $siswa->nama_kelas : '-'; ?></td>
                                    </tr>
                                    <tr>
                                        <td>Jurusan</td>
                                        <td>: <?php echo isset($siswa) && isset($siswa->nama_jurusan) ? $siswa->nama_jurusan : '-'; ?></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Edit Profile -->
    <div class="modal fade" id="editModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-edit"></i> Edit Profile
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="<?php echo base_url('index.php/siswa/update_profile'); ?>" method="POST">
                    <input type="hidden" name="id" value="<?php echo isset($siswa) ? $siswa->id : ''; ?>">
                    
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                                <select class="form-select" name="jenis_kelamin" id="jenis_kelamin">
                                    <option value="">Pilih Jenis Kelamin</option>
                                    <option value="L" <?php echo (isset($siswa) && isset($siswa->jenis_kelamin) && $siswa->jenis_kelamin == 'L') ? 'selected' : ''; ?>>Laki-laki</option>
                                    <option value="P" <?php echo (isset($siswa) && isset($siswa->jenis_kelamin) && $siswa->jenis_kelamin == 'P') ? 'selected' : ''; ?>>Perempuan</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
                                <input type="text" class="form-control" name="tempat_lahir" id="tempat_lahir" 
                                       value="<?php echo isset($siswa) && isset($siswa->tempat_lahir) ? $siswa->tempat_lahir : ''; ?>"
                                       placeholder="Contoh: Jakarta">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                                <input type="date" class="form-control" name="tanggal_lahir" id="tanggal_lahir" 
                                       value="<?php echo isset($siswa) && isset($siswa->tanggal_lahir) ? $siswa->tanggal_lahir : ''; ?>">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="alamat" class="form-label">Alamat</label>
                                <textarea class="form-control" name="alamat" id="alamat" rows="3"><?php echo isset($siswa) && isset($siswa->alamat) ? $siswa->alamat : ''; ?></textarea>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="no_telp" class="form-label">No. Telepon</label>
                                <input type="tel" class="form-control" name="no_telp" id="no_telp" 
                                       value="<?php echo isset($siswa) && isset($siswa->no_telp) ? $siswa->no_telp : ''; ?>"
                                       placeholder="08xxxxxxxxxx">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" id="email" 
                                       value="<?php echo isset($siswa) && isset($siswa->email) ? $siswa->email : ''; ?>"
                                       placeholder="email@example.com">
                            </div>
                        </div>

                        <div class="alert alert-warning">
                            <i class="fas fa-info-circle"></i> <strong>Catatan:</strong> Data lain seperti NIS, Nama, dan Kelas tidak dapat diubah sendiri. Silakan hubungi admin untuk perubahan data tersebut.
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times"></i> Batal
                        </button>
                        <button type="submit" class="btn btn-edit-profile">
                            <i class="fas fa-save"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Sidebar toggle
        document.getElementById('sidebarToggleTop')?.addEventListener('click', function() {
            document.getElementById('sidebar-wrapper').classList.toggle('show');
        });

        // Auto-hide alerts after 5 seconds
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert-dismissible');
            alerts.forEach(alert => {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
    </script>
</body>
</html>