<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Siswa - Jadwal Sekolah</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Nunito', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background-color: #f8f9fc;
        }

        /* Sidebar */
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

        /* Page Content */
        #page-content-wrapper {
            flex: 1;
            min-width: 0;
        }

        /* Topbar */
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

        /* Container */
        .container-fluid {
            padding: 1.5rem;
        }

        /* Page Heading */
        .h3 {
            font-size: 1.75rem;
            font-weight: 400;
            color: #5a5c69;
        }

        /* Cards */
        .card {
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
            border: none;
            border-left: 0.25rem solid;
            margin-bottom: 1.5rem;
        }

        .card-header {
            background-color: #f8f9fc;
            border-bottom: 1px solid #e3e6f0;
            padding: 0.75rem 1.25rem;
            font-weight: 700;
            font-size: 0.875rem;
        }

        .card-body {
            padding: 1.25rem;
        }

        /* Info Cards */
        .info-card {
            border-left-color: #36b9cc;
        }

        .info-card-primary {
            border-left-color: #4e73df;
        }

        .info-card-success {
            border-left-color: #1cc88a;
        }

        .info-card-warning {
            border-left-color: #f6c23e;
        }

        .info-card-icon {
            font-size: 2rem;
            color: #dddfeb;
        }

        .info-card-text {
            font-size: 0.7rem;
            text-transform: uppercase;
            font-weight: 700;
            color: #36b9cc;
        }

        .info-card-value {
            font-size: 1.25rem;
            font-weight: 700;
            color: #5a5c69;
        }

        /* Welcome Banner */
        .welcome-banner {
            background: linear-gradient(135deg, #36b9cc 0%, #258391 100%);
            color: white;
            padding: 2rem;
            border-radius: 0.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        }

        .welcome-banner h2 {
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .welcome-banner p {
            margin: 0;
            opacity: 0.9;
        }

        /* Quick Access Cards */
        .quick-access-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .quick-access-card {
            background: white;
            border-radius: 0.5rem;
            padding: 1.5rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 2px solid #e3e6f0;
            text-decoration: none;
            color: inherit;
            display: block;
        }

        .quick-access-card:hover {
            border-color: #36b9cc;
            box-shadow: 0 0.5rem 1rem rgba(54, 185, 204, 0.15);
            transform: translateY(-5px);
        }

        .quick-access-icon {
            font-size: 3rem;
            color: #36b9cc;
            margin-bottom: 1rem;
        }

        .quick-access-title {
            font-size: 1rem;
            font-weight: 700;
            color: #5a5c69;
            margin-bottom: 0.5rem;
        }

        .quick-access-desc {
            font-size: 0.85rem;
            color: #858796;
        }

        /* Schedule Preview */
        .schedule-preview {
            background: white;
            border-radius: 0.5rem;
            padding: 1.5rem;
        }

        .schedule-item {
            display: flex;
            padding: 1rem;
            border-left: 4px solid #36b9cc;
            background: #f8f9fc;
            margin-bottom: 1rem;
            border-radius: 0.35rem;
        }

        .schedule-time {
            flex-shrink: 0;
            width: 100px;
            font-weight: 700;
            color: #36b9cc;
            font-size: 0.85rem;
        }

        .schedule-content {
            flex: 1;
        }

        .schedule-subject {
            font-weight: 700;
            color: #5a5c69;
            margin-bottom: 0.25rem;
        }

        .schedule-teacher {
            font-size: 0.85rem;
            color: #858796;
        }

        .schedule-room {
            font-size: 0.85rem;
            color: #858796;
            margin-top: 0.25rem;
        }

        /* Sidebar divider */
        .sidebar-divider {
            height: 0;
            margin: 0.5rem 0;
            border-top: 1px solid rgba(255, 255, 255, 0.15);
        }

        /* Alert styling */
        .alert {
            border-radius: 0.35rem;
            border: none;
        }

        /* Responsive */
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

            .quick-access-grid {
                grid-template-columns: 1fr;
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
                <a href="<?php echo base_url('index.php/siswa/dashboard'); ?>" class="list-group-item list-group-item-action active">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>

                <a href="<?php echo base_url('index.php/siswa/jadwal'); ?>" class="list-group-item list-group-item-action">
                    <i class="fas fa-fw fa-calendar-alt"></i>
                    <span>Jadwal Pelajaran</span>
                </a>

                <a href="<?php echo base_url('index.php/siswa/profile'); ?>" class="list-group-item list-group-item-action">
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
                <!-- Welcome Banner -->
                <div class="welcome-banner">
                    <h2><i class="fas fa-hand-wave"></i> Selamat Datang, <?php echo isset($siswa) ? $siswa->nama : 'Siswa'; ?>!</h2>
                    <p>Kelas: <?php echo isset($siswa) && isset($siswa->nama_kelas) ? $siswa->nama_kelas : '-'; ?> | 
                       NIS: <?php echo isset($siswa) ? $siswa->nis : '-'; ?></p>
                </div>

                <!-- Info Cards Row -->
                <div class="row">
                    <!-- Card 1: Jadwal Hari Ini -->
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card info-card border-0 shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="info-card-text text-primary mb-1">
                                            Jadwal Hari Ini
                                        </div>
                                        <div class="info-card-value">
                                            <?php echo isset($jadwal_today_count) ? $jadwal_today_count : 0; ?> Pelajaran
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-calendar-day fa-2x info-card-icon"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Card 2: Total Mapel -->
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card info-card-success border-0 shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="info-card-text text-success mb-1">
                                            Total Mata Pelajaran
                                        </div>
                                        <div class="info-card-value">
                                            <?php echo isset($total_mapel) ? $total_mapel : 0; ?> Mapel
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-book fa-2x info-card-icon"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Card 3: Jumlah Guru -->
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card info-card-warning border-0 shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="info-card-text text-warning mb-1">
                                            Guru Pengajar
                                        </div>
                                        <div class="info-card-value">
                                            <?php echo isset($total_guru) ? $total_guru : 0; ?> Guru
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-chalkboard-teacher fa-2x info-card-icon"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Card 4: Teman Sekelas -->
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card info-card border-0 shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="info-card-text mb-1" style="color: #e74a3b;">
                                            Teman Sekelas
                                        </div>
                                        <div class="info-card-value">
                                            <?php echo isset($total_teman) ? $total_teman : 0; ?> Siswa
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-users fa-2x info-card-icon"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Access -->
                <h4 class="mb-3 text-gray-800">
                    <i class="fas fa-rocket"></i> Akses Cepat
                </h4>
                <div class="quick-access-grid">
                    <a href="<?php echo base_url('index.php/siswa/jadwal'); ?>" class="quick-access-card">
                        <div class="quick-access-icon">
                            <i class="fas fa-calendar-week"></i>
                        </div>
                        <div class="quick-access-title">Jadwal Pelajaran</div>
                        <div class="quick-access-desc">Lihat jadwal lengkap minggu ini</div>
                    </a>

                    <a href="<?php echo base_url('index.php/siswa/profile'); ?>" class="quick-access-card">
                        <div class="quick-access-icon">
                            <i class="fas fa-user-edit"></i>
                        </div>
                        <div class="quick-access-title">Edit Profile</div>
                        <div class="quick-access-desc">Update data dan informasi pribadi</div>
                    </a>

                    <a href="<?php echo base_url('index.php/siswa/jadwal'); ?>#download" class="quick-access-card">
                        <div class="quick-access-icon">
                            <i class="fas fa-download"></i>
                        </div>
                        <div class="quick-access-title">Download Jadwal</div>
                        <div class="quick-access-desc">Download jadwal dalam format PDF</div>
                    </a>
                </div>

                <!-- Jadwal Hari Ini -->
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card shadow mb-4">
                            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                                <h6 class="m-0 font-weight-bold" style="color: #36b9cc;">
                                    <i class="fas fa-calendar-day"></i> Jadwal Hari Ini - <?php echo date('l, d F Y'); ?>
                                </h6>
                                <a href="<?php echo base_url('index.php/siswa/jadwal'); ?>" class="btn btn-sm btn-primary">
                                    Lihat Semua <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                            <div class="card-body">
                                <?php if(isset($jadwal_today) && count($jadwal_today) > 0): ?>
                                    <?php foreach($jadwal_today as $jadwal): ?>
                                        <div class="schedule-item">
                                            <div class="schedule-time">
                                                <i class="fas fa-clock"></i> 
                                                <?php echo substr($jadwal->jam_mulai, 0, 5); ?> - <?php echo substr($jadwal->jam_selesai, 0, 5); ?>
                                            </div>
                                            <div class="schedule-content">
                                                <div class="schedule-subject">
                                                    <i class="fas fa-book"></i> <?php echo $jadwal->nama_mapel; ?>
                                                </div>
                                                <div class="schedule-teacher">
                                                    <i class="fas fa-chalkboard-teacher"></i> <?php echo $jadwal->nama_guru; ?>
                                                </div>
                                                <?php if(isset($jadwal->ruang_kelas) && $jadwal->ruang_kelas): ?>
                                                    <div class="schedule-room">
                                                        <i class="fas fa-door-open"></i> <?php echo $jadwal->ruang_kelas; ?>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <div class="text-center py-5">
                                        <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                                        <p class="text-muted">Tidak ada jadwal pelajaran hari ini</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Info Section -->
                <div class="row">
                    <div class="col-lg-6">
                        <div class="card shadow mb-4">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold" style="color: #36b9cc;">
                                    <i class="fas fa-info-circle"></i> Informasi Kelas
                                </h6>
                            </div>
                            <div class="card-body">
                                <table class="table table-borderless">
                                    <tr>
                                        <td width="40%"><strong>Kelas</strong></td>
                                        <td>: <?php echo isset($siswa) && isset($siswa->nama_kelas) ? $siswa->nama_kelas : '-'; ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Jurusan</strong></td>
                                        <td>: <?php echo isset($siswa) && isset($siswa->nama_jurusan) ? $siswa->nama_jurusan : '-'; ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Wali Kelas</strong></td>
                                        <td>: <?php echo isset($wali_kelas) ? $wali_kelas : '-'; ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Jumlah Siswa</strong></td>
                                        <td>: <?php echo isset($total_teman) ? $total_teman : 0; ?> Siswa</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="card shadow mb-4">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold" style="color: #36b9cc;">
                                    <i class="fas fa-bell"></i> Pengumuman
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="alert alert-info mb-3">
                                    <strong><i class="fas fa-bullhorn"></i> Info!</strong><br>
                                    Jangan lupa cek jadwal pelajaran secara berkala untuk update terbaru.
                                </div>
                                <div class="alert alert-warning mb-0">
                                    <strong><i class="fas fa-exclamation-triangle"></i> Reminder!</strong><br>
                                    Pastikan selalu hadir tepat waktu dan bawa perlengkapan belajar lengkap.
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