<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa <?php echo isset($kelas_info->nama_kelas) ? $kelas_info->nama_kelas : ''; ?> - Jadwal Sekolah</title>
    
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

        .card-body {
            padding: 1.25rem;
        }

        /* Info Card */
        .info-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 0.5rem;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .info-card h2 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .info-card .info-item {
            display: inline-block;
            margin-right: 2rem;
            margin-top: 0.5rem;
        }

        .info-card .info-item i {
            margin-right: 0.5rem;
        }

        /* Table */
        .table {
            font-size: 0.85rem;
            color: #5a5c69;
        }

        .table thead th {
            border-bottom: 2px solid #e3e6f0;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.75rem;
            color: #858796;
            background-color: #f8f9fc;
        }

        .table tbody tr:hover {
            background-color: #f8f9fc;
        }

        /* Buttons */
        .btn-sm {
            font-size: 0.75rem;
            padding: 0.25rem 0.5rem;
        }

        .btn-primary {
            background-color: #4e73df;
            border-color: #4e73df;
        }

        .btn-primary:hover {
            background-color: #2e59d9;
            border-color: #2653d4;
        }

        .btn-warning {
            background-color: #f6c23e;
            border-color: #f6c23e;
            color: #fff;
        }

        .btn-warning:hover {
            background-color: #dda20a;
            border-color: #dda20a;
            color: #fff;
        }

        .btn-danger {
            background-color: #e74a3b;
            border-color: #e74a3b;
        }

        .btn-danger:hover {
            background-color: #c02d1d;
            border-color: #c02d1d;
        }

        /* Badge */
        .badge {
            font-size: 0.7rem;
            padding: 0.35em 0.65em;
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

                <a href="<?php echo base_url('index.php/admin/siswa'); ?>" class="list-group-item list-group-item-action active">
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
                <button class="btn btn-link d-md-none rounded-circle mr-3" id="sidebarToggleTop">
                    <i class="fa fa-bars"></i>
                </button>

                <ul class="navbar-nav ml-auto">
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
                <!-- Back Button -->
                <div class="mb-3">
                    <a href="<?php echo base_url('index.php/admin/siswa'); ?>" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>

                <!-- Kelas Info Card -->
                <?php if(isset($kelas_info)): ?>
                    <div class="info-card">
                        <h2>
                            <i class="fas fa-door-open"></i>
                            <?php echo $kelas_info->nama_kelas; ?>
                        </h2>
                        <div class="info-item">
                            <i class="fas fa-graduation-cap"></i>
                            <strong>Jurusan:</strong> <?php echo $kelas_info->nama_jurusan; ?>
                        </div>
                        <?php if(isset($kelas_info->wali_kelas) && $kelas_info->wali_kelas): ?>
                            <div class="info-item">
                                <i class="fas fa-chalkboard-teacher"></i>
                                <strong>Wali Kelas:</strong> <?php echo $kelas_info->wali_kelas; ?>
                            </div>
                        <?php endif; ?>
                        <div class="info-item">
                            <i class="fas fa-users"></i>
                            <strong>Total Siswa:</strong> <?php echo isset($siswa) ? count($siswa) : 0; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Alert Flashdata -->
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

                <!-- DataTables -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3 d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold text-primary">Daftar Siswa</h6>
                        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#tambahModal">
                            <i class="fas fa-plus"></i> Tambah Siswa
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover" width="100%">
                                <thead>
                                    <tr>
                                        <th width="5%">No</th>
                                        <th width="15%">NIS</th>
                                        <th width="30%">Nama Siswa</th>
                                        <th width="10%">JK</th>
                                        <th width="20%">Email</th>
                                        <th width="20%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(isset($siswa) && $siswa && count($siswa) > 0): ?>
                                        <?php $no = 1; foreach($siswa as $s): ?>
                                            <tr>
                                                <td class="text-center"><?php echo $no++; ?></td>
                                                <td><span class="badge bg-info"><?php echo $s->nis; ?></span></td>
                                                <td><?php echo $s->nama; ?></td>
                                                <td class="text-center">
                                                    <?php if($s->jenis_kelamin == 'L'): ?>
                                                        <span class="badge bg-primary">L</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-danger">P</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td><?php echo $s->email ?? '-'; ?></td>
                                                <td class="text-center">
                                                    <button class="btn btn-sm btn-info" onclick='viewDetail(<?php echo json_encode($s); ?>)'>
                                                        <i class="fas fa-eye"></i> Detail
                                                    </button>
                                                    <button class="btn btn-sm btn-warning" onclick='editData(<?php echo json_encode($s); ?>)'>
                                                        <i class="fas fa-edit"></i> Edit
                                                    </button>
                                                    <button class="btn btn-sm btn-danger" onclick="deleteData(<?php echo $s->id; ?>, '<?php echo addslashes($s->nama); ?>')">
                                                        <i class="fas fa-trash"></i> Hapus
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="6" class="text-center text-muted py-4">
                                                <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                                                Belum ada siswa di kelas ini. Klik tombol "Tambah Siswa" untuk menambahkan.
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Siswa -->
    <div class="modal fade" id="tambahModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-plus"></i> Tambah Siswa</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="<?php echo base_url('index.php/admin/siswa_add_to_kelas'); ?>" method="POST">
                    <input type="hidden" name="id_kelas" value="<?php echo isset($kelas_info->id) ? $kelas_info->id : ''; ?>">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">NIS <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="nis" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="nama" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                                <select class="form-select" name="jenis_kelamin" required>
                                    <option value="">Pilih...</option>
                                    <option value="L">Laki-laki</option>
                                    <option value="P">Perempuan</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" name="email">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times"></i> Batal
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan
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

        // View detail (you can implement modal for detail)
        function viewDetail(data) {
            alert('Detail siswa: ' + data.nama + '\nNIS: ' + data.nis);
            // Implement modal detail here
        }

        // Edit data
        function editData(data) {
            alert('Edit siswa: ' + data.nama);
            // Implement edit modal here
        }

        // Delete data
        function deleteData(id, nama) {
            if (confirm(`Yakin ingin menghapus siswa "${nama}"?`)) {
                window.location.href = '<?php echo base_url('index.php/admin/siswa_delete/'); ?>' + id;
            }
        }
    </script>
</body>
</html>