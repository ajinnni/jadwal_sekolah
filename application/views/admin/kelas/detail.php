<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Kelas - <?php echo $kelas->nama_kelas; ?></title>
    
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

        /* Container */
        .container-fluid {
            padding: 1.5rem;
        }

        /* Cards */
        .card {
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
            border: none;
            margin-bottom: 1.5rem;
        }

        .card-header {
            background-color: #4e73df;
            color: white;
            padding: 0.75rem 1.25rem;
            font-weight: 700;
        }

        .info-box {
            background-color: #f8f9fc;
            border-left: 4px solid #4e73df;
            padding: 1rem;
            margin-bottom: 1rem;
        }

        .stat-card {
            text-align: center;
            padding: 1.5rem;
        }

        .stat-card i {
            font-size: 2rem;
            color: #4e73df;
        }

        .stat-card h3 {
            font-size: 2rem;
            font-weight: 700;
            margin: 0.5rem 0;
        }

        /* Sidebar divider */
        .sidebar-divider {
            height: 0;
            margin: 0.5rem 0;
            border-top: 1px solid rgba(255, 255, 255, 0.15);
        }

        .sidebar-subheading {
            padding: 0.5rem 1.25rem;
            font-size: 0.65rem;
            font-weight: 800;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.4);
        }

        @media (max-width: 768px) {
            #sidebar-wrapper {
                margin-left: -224px;
            }

            #sidebar-wrapper.show {
                margin-left: 0;
            }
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
                <a href="<?php echo base_url('index.php/admin/dashboard'); ?>" class="list-group-item list-group-item-action">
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

                <a href="<?php echo base_url('index.php/admin/kelas'); ?>" class="list-group-item list-group-item-action active">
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
            </div>
        </div>

        <!-- Page Content -->
        <div id="page-content-wrapper">
            <!-- Topbar -->
            <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top">
                <button class="btn btn-link d-md-none rounded-circle me-3" id="sidebarToggleTop">
                    <i class="fa fa-bars"></i>
                </button>

                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" 
                           data-bs-toggle="dropdown">
                            <span class="me-2 d-none d-lg-inline text-gray-600 small">Administrator</span>
                            <i class="fas fa-user-circle fa-2x text-gray-400"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end shadow">
                            <a class="dropdown-item" href="#">
                                <i class="fas fa-user fa-sm fa-fw me-2 text-gray-400"></i> Profile
                            </a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="<?php echo base_url('index.php/auth/logout'); ?>">
                                <i class="fas fa-sign-out-alt fa-sm fa-fw me-2 text-gray-400"></i> Logout
                            </a>
                        </div>
                    </li>
                </ul>
            </nav>

            <!-- Page Content -->
            <div class="container-fluid">
                <!-- Breadcrumb -->
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo base_url('index.php/admin/dashboard'); ?>">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo base_url('index.php/admin/kelas'); ?>">Data Kelas</a></li>
                        <li class="breadcrumb-item active"><?php echo $kelas->nama_kelas; ?></li>
                    </ol>
                </nav>

                <!-- Page Heading -->
                <div class="d-sm-flex align-items-center justify-content-between mb-4">
                    <h1 class="h3 mb-0 text-gray-800">
                        <i class="fas fa-door-open"></i> Detail Kelas <?php echo $kelas->nama_kelas; ?>
                    </h1>
                    <a href="<?php echo base_url('index.php/admin/kelas'); ?>" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>

                <!-- Info Kelas -->
                <div class="row">
                    <div class="col-lg-8">
                        <div class="card">
                            <div class="card-header">
                                <i class="fas fa-info-circle"></i> Informasi Kelas
                            </div>
                            <div class="card-body">
                                <div class="row mb-3">
                                    <div class="col-md-4"><strong>Nama Kelas:</strong></div>
                                    <div class="col-md-8"><?php echo $kelas->nama_kelas; ?></div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-4"><strong>Tingkat:</strong></div>
                                    <div class="col-md-8">
                                        <span class="badge bg-primary">
                                            KELAS <?php echo $kelas->tingkat == 1 ? 'X' : ($kelas->tingkat == 2 ? 'XI' : 'XII'); ?>
                                        </span>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-4"><strong>Jurusan:</strong></div>
                                    <div class="col-md-8"><?php echo $kelas->nama_jurusan; ?> (<?php echo $kelas->kode_jurusan; ?>)</div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-4"><strong>Ruang Kelas:</strong></div>
                                    <div class="col-md-8"><?php echo $kelas->ruang_kelas ?: '-'; ?></div>
                                </div>
                                <?php if($kelas->keterangan): ?>
                                <div class="row">
                                    <div class="col-md-4"><strong>Keterangan:</strong></div>
                                    <div class="col-md-8"><?php echo nl2br($kelas->keterangan); ?></div>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="card">
                            <div class="card-header">
                                <i class="fas fa-chart-bar"></i> Statistik
                            </div>
                            <div class="card-body">
                                <div class="stat-card border-bottom mb-3 pb-3">
                                    <i class="fas fa-users"></i>
                                    <h3><?php echo $total_siswa; ?></h3>
                                    <p class="text-muted mb-0">Total Siswa</p>
                                </div>
                                <div class="stat-card">
                                    <i class="fas fa-calendar"></i>
                                    <h3><?php echo $total_jadwal; ?></h3>
                                    <p class="text-muted mb-0">Jadwal Pelajaran</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Daftar Siswa -->
                <div class="card mt-4">
                    <div class="card-header">
                        <i class="fas fa-users"></i> Daftar Siswa
                    </div>
                    <div class="card-body">
                        <?php if($total_siswa > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th width="5%">No</th>
                                        <th>NIS</th>
                                        <th>Nama Siswa</th>
                                        <th>Jenis Kelamin</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1; foreach($siswa_list as $s): ?>
                                    <tr>
                                        <td class="text-center"><?php echo $no++; ?></td>
                                        <td><?php echo $s->nis; ?></td>
                                        <td><?php echo $s->nama; ?></td>
                                        <td><?php echo $s->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan'; ?></td>
                                        <td>
                                            <a href="<?php echo base_url('index.php/admin/siswa_detail/'.$s->id); ?>" 
                                               class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i> Detail
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <?php else: ?>
                        <div class="text-center text-muted py-4">
                            <i class="fas fa-users fa-3x mb-3 d-block"></i>
                            Belum ada siswa di kelas ini
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Jadwal Pelajaran -->
                <div class="card mt-4 mb-4">
                    <div class="card-header">
                        <i class="fas fa-calendar-alt"></i> Jadwal Pelajaran
                    </div>
                    <div class="card-body">
                        <?php if($total_jadwal > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th width="5%">No</th>
                                        <th>Hari</th>
                                        <th>Waktu</th>
                                        <th>Mata Pelajaran</th>
                                        <th>Guru</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1; foreach($jadwal_list as $j): ?>
                                    <tr>
                                        <td class="text-center"><?php echo $no++; ?></td>
                                        <td><?php echo $j->hari; ?></td>
                                        <td><?php echo substr($j->jam_mulai, 0, 5).' - '.substr($j->jam_selesai, 0, 5); ?></td>
                                        <td><?php echo $j->nama_mapel; ?></td>
                                        <td><?php echo $j->nama_guru; ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <?php else: ?>
                        <div class="text-center text-muted py-4">
                            <i class="fas fa-calendar-times fa-3x mb-3 d-block"></i>
                            Belum ada jadwal pelajaran untuk kelas ini
                        </div>
                        <?php endif; ?>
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
    </script>
</body>
</html>