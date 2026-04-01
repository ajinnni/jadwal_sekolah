<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Jadwal Sekolah</title>
    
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
            background: linear-gradient(180deg, #4e73df 10%, #224abe 100%);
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

        .topbar .navbar-nav .nav-item .nav-link:hover {
            background-color: #eaecf4;
        }

        .topbar .dropdown .dropdown-menu {
            font-size: 0.85rem;
        }

        /* Container */
        .container-fluid {
            padding: 1.5rem;
        }

        /* Page Heading */
        .page-heading {
            margin-bottom: 1.5rem;
        }

        .page-heading h1 {
            font-size: 1.75rem;
            font-weight: 400;
            color: #5a5c69;
            margin: 0;
        }

        /* Cards */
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
            color: #4e73df;
        }

        /* Stats Cards */
        .stats-card {
            border-left: 4px solid;
            padding: 1.25rem;
        }

        .stats-card.primary {
            border-left-color: #4e73df;
        }

        .stats-card.success {
            border-left-color: #1cc88a;
        }

        .stats-card.info {
            border-left-color: #36b9cc;
        }

        .stats-card.warning {
            border-left-color: #f6c23e;
        }

        .stats-card.danger {
            border-left-color: #e74a3b;
        }

        .stats-card.secondary {
            border-left-color: #858796;
        }

        .stats-card .text-xs {
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05rem;
        }

        .stats-card .h5 {
            font-size: 1.25rem;
            font-weight: 700;
            color: #5a5c69;
            margin: 0.5rem 0 0 0;
        }

        .stats-card .icon {
            font-size: 2rem;
            color: #dddfeb;
        }

        /* Sidebar Toggle Button */
        #sidebarToggle {
            width: 2.5rem;
            height: 2.5rem;
            text-align: center;
            margin-bottom: 1rem;
            cursor: pointer;
            border-radius: 50%;
        }

        #sidebarToggle::after {
            font-weight: 900;
            content: '\f104';
            font-family: 'Font Awesome 6 Free';
            margin-right: 0.1rem;
        }

        #sidebarToggle:hover {
            background-color: rgba(255, 255, 255, 0.25);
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
        }

        /* Footer */
        .footer {
            background-color: #fff;
            padding: 1rem;
            text-align: center;
            font-size: 0.8rem;
            color: #858796;
        }

        /* Dropdown User */
        .dropdown-user {
            position: relative;
            display: flex;
            align-items: center;
        }

        .dropdown-user img {
            height: 2rem;
            width: 2rem;
            border-radius: 50%;
            margin-right: 0.5rem;
        }

        .dropdown-user .user-name {
            font-size: 0.85rem;
            font-weight: 600;
            color: #5a5c69;
        }

        /* Sidebar divider */
        .sidebar-divider {
            height: 0;
            margin: 0.5rem 0;
            border-top: 1px solid rgba(255, 255, 255, 0.15);
        }

        /* Sidebar heading */
        .sidebar-subheading {
            padding: 0.5rem 1.25rem;
            font-size: 0.65rem;
            font-weight: 800;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.4);
        }
    </style>
</head>
<body>
    <div id="wrapper">
        <!-- Sidebar -->
        <div id="sidebar-wrapper">
            <div class="sidebar-heading">
                <i class="fas fa-school"></i> Jadwal Sekolah
            </div>
            
            <div class="list-group list-group-flush">
                <a href="<?php echo base_url('index.php/admin/dashboard'); ?>" class="list-group-item list-group-item-action active">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>

                <hr class="sidebar-divider">
                <div class="sidebar-subheading">Data Master</div>

                <a href="<?php echo base_url('index.php/admin/siswa'); ?>" class="list-group-item list-group-item-action">
                    <i class="fas fa-fw fa-user-graduate"></i>
                    <span>Data Siswa</span>
                </a>

                <a href="<?php echo base_url('index.php/admin/guru'); ?>" class="list-group-item list-group-item-action">
                    <i class="fas fa-fw fa-chalkboard-teacher"></i>
                    <span>Data Guru</span>
                </a>

                <a href="<?php echo base_url('index.php/admin/jurusan'); ?>" class="list-group-item list-group-item-action">
                    <i class="fas fa-fw fa-graduation-cap"></i>
                    <span>Data Jurusan</span>
                </a>

                <a href="<?php echo base_url('index.php/admin/kelas'); ?>" class="list-group-item list-group-item-action">
                    <i class="fas fa-fw fa-door-open"></i>
                    <span>Data Kelas</span>
                </a>

                <a href="<?php echo base_url('index.php/admin/mapel'); ?>" class="list-group-item list-group-item-action">
                    <i class="fas fa-fw fa-book"></i>
                    <span>Data Mapel</span>
                </a>

                <hr class="sidebar-divider">
                <div class="sidebar-subheading">Jadwal</div>

                <a href="<?php echo base_url('index.php/admin/jadwal'); ?>" class="list-group-item list-group-item-action">
                    <i class="fas fa-fw fa-calendar-alt"></i>
                    <span>Jadwal Pelajaran</span>
                </a>

                <hr class="sidebar-divider d-none d-md-block">
            </div>
        </div>

        <!-- Page Content -->
        <div id="page-content-wrapper">
            <!-- Topbar -->
            <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top">
                <!-- Sidebar Toggle (Mobile) -->
                <button class="btn btn-link d-md-none rounded-circle mr-3" id="sidebarToggleTop">
                    <i class="fa fa-bars"></i>
                </button>

                <!-- Topbar Navbar -->
                <ul class="navbar-nav ml-auto">
                    <!-- User Info -->
                    <li class="nav-item dropdown no-arrow">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" 
                           data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <span class="mr-2 d-none d-lg-inline text-gray-600 small">Administrator</span>
                            <i class="fas fa-user-circle fa-2x text-gray-400"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end shadow animated--grow-in" aria-labelledby="userDropdown">
                            <a class="dropdown-item" href="#">
                                <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                                Profile
                            </a>
                            <a class="dropdown-item" href="#">
                                <i class="fas fa-cogs fa-sm fa-fw mr-2 text-gray-400"></i>
                                Settings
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
                <!-- Page Heading -->
                <div class="page-heading">
                    <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
                </div>

                <!-- Stats Cards Row -->
                <div class="row">
                    <!-- Siswa Card -->
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card stats-card primary">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-primary mb-1">
                                            Total Siswa
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800" id="totalSiswa">
                                            <i class="fas fa-spinner fa-spin"></i>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-user-graduate fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Guru Card -->
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card stats-card success">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-success mb-1">
                                            Total Guru
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800" id="totalGuru">
                                            <i class="fas fa-spinner fa-spin"></i>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-chalkboard-teacher fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Jurusan Card -->
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card stats-card info">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-info mb-1">
                                            Total Jurusan
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800" id="totalJurusan">
                                            <i class="fas fa-spinner fa-spin"></i>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-graduation-cap fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Kelas Card -->
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card stats-card warning">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-warning mb-1">
                                            Total Kelas
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800" id="totalKelas">
                                            <i class="fas fa-spinner fa-spin"></i>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-door-open fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Second Row -->
                <div class="row">
                    <!-- Mapel Card -->
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card stats-card danger">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-danger mb-1">
                                            Total Mapel
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800" id="totalMapel">
                                            <i class="fas fa-spinner fa-spin"></i>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-book fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Jadwal Card -->
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card stats-card secondary">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-secondary mb-1">
                                            Total Jadwal
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800" id="totalJadwal">
                                            <i class="fas fa-spinner fa-spin"></i>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-calendar-alt fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Content Row -->
                <div class="row">
                    <!-- Area Chart -->
                    <div class="col-xl-8 col-lg-7">
                        <div class="card shadow mb-4">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-primary">Selamat Datang</h6>
                            </div>
                            <div class="card-body">
                                <h4>Sistem Manajemen Jadwal Pelajaran</h4>
                                <p>Selamat datang di dashboard admin. Gunakan menu di sebelah kiri untuk mengelola data sekolah.</p>
                                <hr>
                                <p class="mb-0"><strong>Tanggal:</strong> <span id="currentDate"></span></p>
                                <p class="mb-0"><strong>Waktu:</strong> <span id="currentTime"></span></p>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="col-xl-4 col-lg-5">
                        <div class="card shadow mb-4">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-primary">Quick Actions</h6>
                            </div>
                            <div class="card-body">
                                <a href="<?php echo base_url('index.php/admin/siswa'); ?>" class="btn btn-primary btn-sm mb-2 w-100">
                                    <i class="fas fa-user-graduate"></i> Kelola Siswa
                                </a>
                                <a href="<?php echo base_url('index.php/admin/guru'); ?>" class="btn btn-success btn-sm mb-2 w-100">
                                    <i class="fas fa-chalkboard-teacher"></i> Kelola Guru
                                </a>
                                <a href="<?php echo base_url('index.php/admin/jurusan'); ?>" class="btn btn-info btn-sm mb-2 w-100">
                                    <i class="fas fa-graduation-cap"></i> Kelola Jurusan
                                </a>
                                <a href="<?php echo base_url('index.php/admin/kelas'); ?>" class="btn btn-warning btn-sm mb-2 w-100">
                                    <i class="fas fa-door-open"></i> Kelola Kelas
                                </a>
                                <a href="<?php echo base_url('index.php/admin/mapel'); ?>" class="btn btn-danger btn-sm mb-2 w-100">
                                    <i class="fas fa-book"></i> Kelola Mapel
                                </a>
                                <a href="<?php echo base_url('index.php/admin/jadwal'); ?>" class="btn btn-secondary btn-sm w-100">
                                    <i class="fas fa-calendar-alt"></i> Kelola Jadwal
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <footer class="footer">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; Jadwal Sekolah <?php echo date('Y'); ?></span>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const baseUrl = '<?php echo base_url(); ?>';

        // Load statistics
        function loadStatistics() {
            fetch(baseUrl + 'index.php/admin/get_statistics', {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('totalSiswa').textContent = data.data.total_siswa || 0;
                    document.getElementById('totalGuru').textContent = data.data.total_guru || 0;
                    document.getElementById('totalJurusan').textContent = data.data.total_jurusan || 0;
                    document.getElementById('totalKelas').textContent = data.data.total_kelas || 0;
                    document.getElementById('totalMapel').textContent = data.data.total_mapel || 0;
                    document.getElementById('totalJadwal').textContent = data.data.total_jadwal || 0;
                } else {
                    // Jika gagal, tampilkan 0
                    document.getElementById('totalSiswa').textContent = '0';
                    document.getElementById('totalGuru').textContent = '0';
                    document.getElementById('totalJurusan').textContent = '0';
                    document.getElementById('totalKelas').textContent = '0';
                    document.getElementById('totalMapel').textContent = '0';
                    document.getElementById('totalJadwal').textContent = '0';
                }
            })
            .catch(error => {
                console.error('Error loading statistics:', error);
                // Jika error, tampilkan 0
                document.getElementById('totalSiswa').textContent = '0';
                document.getElementById('totalGuru').textContent = '0';
                document.getElementById('totalJurusan').textContent = '0';
                document.getElementById('totalKelas').textContent = '0';
                document.getElementById('totalMapel').textContent = '0';
                document.getElementById('totalJadwal').textContent = '0';
            });
        }

        // Update date and time
        function updateDateTime() {
            const now = new Date();
            
            const options = { 
                weekday: 'long', 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric' 
            };
            const dateStr = now.toLocaleDateString('id-ID', options);
            
            const timeStr = now.toLocaleTimeString('id-ID');
            
            document.getElementById('currentDate').textContent = dateStr;
            document.getElementById('currentTime').textContent = timeStr;
        }

        // Sidebar toggle (mobile)
        document.getElementById('sidebarToggleTop')?.addEventListener('click', function() {
            document.getElementById('sidebar-wrapper').classList.toggle('show');
        });

        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            loadStatistics();
            updateDateTime();
            setInterval(updateDateTime, 1000);
        });
    </script>
</body>
</html>