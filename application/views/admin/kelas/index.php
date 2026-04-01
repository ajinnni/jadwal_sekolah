<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kelas - Jadwal Sekolah</title>
    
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

        .btn-info {
            background-color: #36b9cc;
            border-color: #36b9cc;
            color: #fff;
        }

        .btn-info:hover {
            background-color: #2c9faf;
            border-color: #2a96a5;
            color: #fff;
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

        /* Form */
        .form-control, .form-select {
            font-size: 0.85rem;
            border-radius: 0.35rem;
            border: 1px solid #d1d3e2;
        }

        .form-control:focus, .form-select:focus {
            border-color: #bac8f3;
            box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
        }

        .form-label {
            font-size: 0.85rem;
            font-weight: 600;
            color: #5a5c69;
            margin-bottom: 0.5rem;
        }

        /* Badge */
        .badge {
            font-size: 0.7rem;
            padding: 0.35em 0.65em;
        }

        /* Modal */
        .modal-header {
            background-color: #4e73df;
            color: white;
        }

        .modal-title {
            font-weight: 700;
        }

        .btn-close-white {
            filter: brightness(0) invert(1);
        }

        /* Modal Detail Styling */
        .detail-info-row {
            margin-bottom: 1rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #e3e6f0;
        }

        .detail-info-row:last-child {
            border-bottom: none;
        }

        .detail-label {
            font-weight: 600;
            color: #858796;
            font-size: 0.8rem;
            text-transform: uppercase;
            margin-bottom: 0.25rem;
        }

        .detail-value {
            color: #5a5c69;
            font-size: 0.95rem;
        }

        .stat-box {
            text-align: center;
            padding: 1rem;
            background: #f8f9fc;
            border-radius: 0.35rem;
            margin-bottom: 1rem;
        }

        .stat-box i {
            font-size: 2rem;
            color: #4e73df;
            margin-bottom: 0.5rem;
        }

        .stat-box h4 {
            font-size: 1.5rem;
            font-weight: 700;
            margin: 0;
            color: #4e73df;
        }

        .stat-box p {
            margin: 0;
            color: #858796;
            font-size: 0.8rem;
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

        /* Loading spinner */
        .spinner-border-sm {
            width: 1rem;
            height: 1rem;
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

                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown no-arrow">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" 
                           data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <span class="me-2 d-none d-lg-inline text-gray-600 small">Administrator</span>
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
                <div class="d-sm-flex align-items-center justify-content-between mb-4">
                    <h1 class="h3 mb-0 text-gray-800">Data Kelas</h1>
                    <button class="btn btn-primary btn-icon-split" data-bs-toggle="modal" data-bs-target="#tambahModal">
                        <span class="icon text-white-50">
                            <i class="fas fa-plus"></i>
                        </span>
                        <span class="text">Tambah Kelas</span>
                    </button>
                </div>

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

                <!-- Filter Section -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">
                            <i class="fas fa-filter"></i> Filter Data
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label small text-muted mb-1">Cari Kelas</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white">
                                        <i class="fas fa-search"></i>
                                    </span>
                                    <input type="text" class="form-control" id="searchInput" 
                                           placeholder="Nama kelas atau ruangan...">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small text-muted mb-1">Tingkat</label>
                                <select class="form-select" id="filterTingkat">
                                    <option value="">Semua Tingkat</option>
                                    <option value="1">Kelas X</option>
                                    <option value="2">Kelas XI</option>
                                    <option value="3">Kelas XII</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small text-muted mb-1">Jurusan</label>
                                <select class="form-select" id="filterJurusan">
                                    <option value="">Semua Jurusan</option>
                                    <?php if(isset($jurusan_list) && count($jurusan_list) > 0): ?>
                                        <?php foreach($jurusan_list as $j): ?>
                                            <option value="<?php echo $j->id; ?>">
                                                <?php echo $j->kode_jurusan; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button class="btn btn-outline-secondary w-100" onclick="resetFilter()">
                                    <i class="fas fa-redo"></i> Reset
                                </button>
                            </div>
                        </div>
                        <div class="mt-3">
                            <small class="text-muted">
                                <i class="fas fa-info-circle"></i> 
                                Menampilkan <strong id="countResult"><?php echo isset($kelas) ? count($kelas) : 0; ?></strong> dari 
                                <strong id="countTotal"><?php echo isset($kelas) ? count($kelas) : 0; ?></strong> kelas
                            </small>
                        </div>
                    </div>
                </div>

                <!-- DataTables -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Daftar Kelas</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover" width="100%">
                                <thead>
                                    <tr>
                                        <th width="5%">No</th>
                                        <th width="20%">Nama Kelas</th>
                                        <th width="12%">Tingkat</th>
                                        <th width="20%">Jurusan</th>
                                        <th width="18%">Ruang Kelas</th>
                                        <th width="25%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="tableBody">
                                    <?php if(isset($kelas) && $kelas && count($kelas) > 0): ?>
                                        <?php $no = 1; foreach($kelas as $k): ?>
                                            <tr class="data-row" 
                                                data-tingkat="<?php echo $k->tingkat; ?>" 
                                                data-jurusan="<?php echo $k->id_jurusan; ?>"
                                                data-nama="<?php echo strtolower($k->nama_kelas); ?>"
                                                data-ruang="<?php echo strtolower($k->ruang_kelas ?? ''); ?>">
                                                <td class="text-center"><?php echo $no++; ?></td>
                                                <td><strong><?php echo $k->nama_kelas; ?></strong></td>
                                                <td class="text-center">
                                                    <span class="badge bg-primary">
                                                        KELAS <?php echo $k->tingkat == 1 ? 'X' : ($k->tingkat == 2 ? 'XI' : 'XII'); ?>
                                                    </span>
                                                </td>
                                                <td><?php echo isset($k->nama_jurusan) ? $k->nama_jurusan : '-'; ?></td>
                                                <td><?php echo $k->ruang_kelas ? $k->ruang_kelas : '<span class="text-muted">-</span>'; ?></td>
                                                <td class="text-center">
                                                    <button class="btn btn-sm btn-info" onclick="detailKelas(<?php echo $k->id; ?>)">
                                                        <i class="fas fa-eye"></i> Detail
                                                    </button>
                                                    <button class="btn btn-sm btn-warning" onclick='editKelas(<?php echo json_encode($k); ?>)'>
                                                        <i class="fas fa-edit"></i> Edit
                                                    </button>
                                                    <button class="btn btn-sm btn-danger" onclick="deleteKelas(<?php echo $k->id; ?>, '<?php echo addslashes($k->nama_kelas); ?>')">
                                                        <i class="fas fa-trash"></i> Hapus
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr id="noDataRow">
                                            <td colspan="6" class="text-center text-muted py-4">
                                                <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                                                Belum ada data kelas. Klik tombol "Tambah Kelas" untuk menambahkan data.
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

    <!-- Modal Tambah -->
    <div class="modal fade" id="tambahModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-plus"></i> Tambah Kelas Baru</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="<?php echo base_url('index.php/admin/kelas_add'); ?>" method="POST" id="formTambah">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="nama_kelas" class="form-label">Nama Kelas <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="nama_kelas" id="nama_kelas"
                                       placeholder="Contoh: X RPL 1" required>
                                <small class="text-muted">Format: [Tingkat] [Jurusan] [Nomor]</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="tingkat" class="form-label">Tingkat <span class="text-danger">*</span></label>
                                <select class="form-select" name="tingkat" id="tingkat" required>
                                    <option value="">-- Pilih Tingkat --</option>
                                    <option value="1">Kelas X</option>
                                    <option value="2">Kelas XI</option>
                                    <option value="3">Kelas XII</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="id_jurusan" class="form-label">Jurusan <span class="text-danger">*</span></label>
                            <select class="form-select" name="id_jurusan" id="id_jurusan" required>
                                <option value="">-- Pilih Jurusan --</option>
                                <?php if(isset($jurusan_list) && count($jurusan_list) > 0): ?>
                                    <?php foreach($jurusan_list as $j): ?>
                                        <option value="<?php echo $j->id; ?>">
                                            <?php echo $j->kode_jurusan; ?> - <?php echo $j->nama_jurusan; ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="ruang_kelas" class="form-label">Ruang Kelas</label>
                            <input type="text" class="form-control" name="ruang_kelas" id="ruang_kelas"
                                   placeholder="Contoh: Lab Komputer 1, Ruang 201">
                            <small class="text-muted">Opsional</small>
                        </div>
                        <div class="mb-3">
                            <label for="keterangan" class="form-label">Keterangan</label>
                            <textarea class="form-control" name="keterangan" id="keterangan" rows="3"
                                      placeholder="Keterangan tambahan..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times"></i> Batal
                        </button>
                        <button type="submit" class="btn btn-primary" id="btnSubmit">
                            <i class="fas fa-save"></i> Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Edit -->
    <div class="modal fade" id="editModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-edit"></i> Edit Kelas</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="<?php echo base_url('index.php/admin/kelas_update'); ?>" method="POST">
                    <input type="hidden" id="edit_id" name="id">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="edit_nama_kelas" class="form-label">Nama Kelas <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="edit_nama_kelas" name="nama_kelas" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_tingkat" class="form-label">Tingkat <span class="text-danger">*</span></label>
                                <select class="form-select" id="edit_tingkat" name="tingkat" required>
                                    <option value="1">Kelas X</option>
                                    <option value="2">Kelas XI</option>
                                    <option value="3">Kelas XII</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="edit_id_jurusan" class="form-label">Jurusan <span class="text-danger">*</span></label>
                            <select class="form-select" id="edit_id_jurusan" name="id_jurusan" required>
                                <?php if(isset($jurusan_list) && count($jurusan_list) > 0): ?>
                                    <?php foreach($jurusan_list as $j): ?>
                                        <option value="<?php echo $j->id; ?>">
                                            <?php echo $j->kode_jurusan; ?> - <?php echo $j->nama_jurusan; ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="edit_ruang_kelas" class="form-label">Ruang Kelas</label>
                            <input type="text" class="form-control" id="edit_ruang_kelas" name="ruang_kelas">
                        </div>
                        <div class="mb-3">
                            <label for="edit_keterangan" class="form-label">Keterangan</label>
                            <textarea class="form-control" id="edit_keterangan" name="keterangan" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times"></i> Batal
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Detail Kelas -->
    <div class="modal fade" id="detailModal" tabindex="-1">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-info-circle"></i> Detail Kelas <span id="detail_nama_kelas"></span></h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <!-- Loading Spinner -->
                    <div id="detailLoading" class="text-center py-5">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-3 text-muted">Memuat data...</p>
                    </div>

                    <!-- Detail Content -->
                    <div id="detailContent" style="display: none;">
                        <div class="row mb-4">
                            <!-- Info Kelas -->
                            <div class="col-lg-8">
                                <div class="card mb-3">
                                    <div class="card-header bg-primary text-white">
                                        <i class="fas fa-info-circle"></i> Informasi Kelas
                                    </div>
                                    <div class="card-body">
                                        <div class="detail-info-row">
                                            <div class="detail-label">Nama Kelas</div>
                                            <div class="detail-value" id="info_nama_kelas">-</div>
                                        </div>
                                        <div class="detail-info-row">
                                            <div class="detail-label">Tingkat</div>
                                            <div class="detail-value" id="info_tingkat">-</div>
                                        </div>
                                        <div class="detail-info-row">
                                            <div class="detail-label">Jurusan</div>
                                            <div class="detail-value" id="info_jurusan">-</div>
                                        </div>
                                        <div class="detail-info-row">
                                            <div class="detail-label">Ruang Kelas</div>
                                            <div class="detail-value" id="info_ruang">-</div>
                                        </div>
                                        <div class="detail-info-row" id="keterangan_container" style="display:none;">
                                            <div class="detail-label">Keterangan</div>
                                            <div class="detail-value" id="info_keterangan">-</div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Statistik -->
                            <div class="col-lg-4">
                                <div class="stat-box">
                                    <i class="fas fa-users"></i>
                                    <h4 id="stat_siswa">0</h4>
                                    <p>Total Siswa</p>
                                </div>
                                <div class="stat-box">
                                    <i class="fas fa-calendar"></i>
                                    <h4 id="stat_jadwal">0</h4>
                                    <p>Jadwal Pelajaran</p>
                                </div>
                            </div>
                        </div>

                        <!-- Daftar Siswa -->
                        <div class="card mb-3">
                            <div class="card-header bg-info text-white">
                                <i class="fas fa-users"></i> Daftar Siswa (<span id="count_siswa">0</span> orang)
                            </div>
                            <div class="card-body">
                                <div id="siswaContent"></div>
                            </div>
                        </div>

                        <!-- Jadwal Pelajaran -->
                        <div class="card">
                            <div class="card-header bg-success text-white">
                                <i class="fas fa-calendar-alt"></i> Jadwal Pelajaran (<span id="count_jadwal">0</span> jadwal)
                            </div>
                            <div class="card-body">
                                <div id="jadwalContent"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times"></i> Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Auto uppercase nama kelas
        document.getElementById('nama_kelas')?.addEventListener('input', function() {
            this.value = this.value.toUpperCase();
        });

        document.getElementById('edit_nama_kelas')?.addEventListener('input', function() {
            this.value = this.value.toUpperCase();
        });

        // Filter functionality
        document.getElementById('searchInput')?.addEventListener('keyup', filterTable);
        document.getElementById('filterTingkat')?.addEventListener('change', filterTable);
        document.getElementById('filterJurusan')?.addEventListener('change', filterTable);

        function filterTable() {
            const searchValue = document.getElementById('searchInput').value.toLowerCase();
            const tingkatFilter = document.getElementById('filterTingkat').value;
            const jurusanFilter = document.getElementById('filterJurusan').value;
            
            const rows = document.querySelectorAll('#tableBody tr.data-row');
            let visibleCount = 0;

            rows.forEach(row => {
                const nama = row.getAttribute('data-nama');
                const ruang = row.getAttribute('data-ruang');
                const tingkat = row.getAttribute('data-tingkat');
                const jurusan = row.getAttribute('data-jurusan');
                
                let matchSearch = searchValue === '' || 
                                nama.includes(searchValue) || 
                                ruang.includes(searchValue);
                
                let matchTingkat = tingkatFilter === '' || tingkat === tingkatFilter;
                let matchJurusan = jurusanFilter === '' || jurusan === jurusanFilter;
                
                if (matchSearch && matchTingkat && matchJurusan) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });

            // Update counter
            document.getElementById('countResult').textContent = visibleCount;
            
            // Update row numbers
            let no = 1;
            rows.forEach(row => {
                if (row.style.display !== 'none') {
                    row.cells[0].textContent = no++;
                }
            });
        }

        function resetFilter() {
            document.getElementById('searchInput').value = '';
            document.getElementById('filterTingkat').value = '';
            document.getElementById('filterJurusan').value = '';
            filterTable();
        }

        // Detail kelas dengan AJAX
        function detailKelas(id) {
            // Show modal
            const modal = new bootstrap.Modal(document.getElementById('detailModal'));
            modal.show();

            // Show loading, hide content
            document.getElementById('detailLoading').style.display = 'block';
            document.getElementById('detailContent').style.display = 'none';

            // Fetch data via AJAX
            fetch('<?php echo base_url('index.php/admin/get_kelas_detail/'); ?>' + id)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Populate modal
                        document.getElementById('detail_nama_kelas').textContent = data.kelas.nama_kelas;
                        document.getElementById('info_nama_kelas').textContent = data.kelas.nama_kelas;
                        
                        const tingkat = data.kelas.tingkat == 1 ? 'X' : (data.kelas.tingkat == 2 ? 'XI' : 'XII');
                        document.getElementById('info_tingkat').innerHTML = `<span class="badge bg-primary">KELAS ${tingkat}</span>`;
                        
                        document.getElementById('info_jurusan').textContent = `${data.kelas.nama_jurusan} (${data.kelas.kode_jurusan})`;
                        document.getElementById('info_ruang').textContent = data.kelas.ruang_kelas || '-';
                        
                        // Keterangan
                        if (data.kelas.keterangan) {
                            document.getElementById('info_keterangan').textContent = data.kelas.keterangan;
                            document.getElementById('keterangan_container').style.display = 'block';
                        } else {
                            document.getElementById('keterangan_container').style.display = 'none';
                        }

                        // Stats
                        document.getElementById('stat_siswa').textContent = data.total_siswa;
                        document.getElementById('stat_jadwal').textContent = data.total_jadwal;
                        document.getElementById('count_siswa').textContent = data.total_siswa;
                        document.getElementById('count_jadwal').textContent = data.total_jadwal;

                        // Siswa table
                        let siswaHTML = '';
                        if (data.siswa_list.length > 0) {
                            siswaHTML = `
                                <div class="table-responsive">
                                    <table class="table table-bordered table-sm">
                                        <thead>
                                            <tr>
                                                <th width="5%">No</th>
                                                <th>NIS</th>
                                                <th>Nama Siswa</th>
                                                <th>No WhatsApp</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                            `;
                            data.siswa_list.forEach((s, i) => {
                                siswaHTML += `
                                    <tr>
                                        <td class="text-center">${i + 1}</td>
                                        <td>${s.nis}</td>
                                        <td>${s.nama}</td>
                                        <td>${s.no_wa}</td>
                                    </tr>
                                `;
                            });
                            siswaHTML += `
                                        </tbody>
                                    </table>
                                </div>
                            `;
                        } else {
                            siswaHTML = '<div class="text-center text-muted py-4"><i class="fas fa-users fa-3x mb-3 d-block"></i>Belum ada siswa di kelas ini</div>';
                        }
                        document.getElementById('siswaContent').innerHTML = siswaHTML;

                        // Jadwal table
                        let jadwalHTML = '';
                        if (data.jadwal_list.length > 0) {
                            jadwalHTML = `
                                <div class="table-responsive">
                                    <table class="table table-bordered table-sm">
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
                            `;
                            data.jadwal_list.forEach((j, i) => {
                                const jamMulai = j.jam_mulai.substring(0, 5);
                                const jamSelesai = j.jam_selesai.substring(0, 5);
                                jadwalHTML += `
                                    <tr>
                                        <td class="text-center">${i + 1}</td>
                                        <td>${j.hari}</td>
                                        <td>${jamMulai} - ${jamSelesai}</td>
                                        <td>${j.nama_mapel}</td>
                                        <td>${j.nama_guru}</td>
                                    </tr>
                                `;
                            });
                            jadwalHTML += `
                                        </tbody>
                                    </table>
                                </div>
                            `;
                        } else {
                            jadwalHTML = '<div class="text-center text-muted py-4"><i class="fas fa-calendar-times fa-3x mb-3 d-block"></i>Belum ada jadwal pelajaran untuk kelas ini</div>';
                        }
                        document.getElementById('jadwalContent').innerHTML = jadwalHTML;

                        // Hide loading, show content
                        document.getElementById('detailLoading').style.display = 'none';
                        document.getElementById('detailContent').style.display = 'block';
                    } else {
                        alert('Gagal memuat data kelas');
                        modal.hide();
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan saat memuat data');
                    modal.hide();
                });
        }

        // Edit data
        function editKelas(data) {
            document.getElementById('edit_id').value = data.id;
            document.getElementById('edit_nama_kelas').value = data.nama_kelas;
            document.getElementById('edit_tingkat').value = data.tingkat;
            document.getElementById('edit_id_jurusan').value = data.id_jurusan;
            document.getElementById('edit_ruang_kelas').value = data.ruang_kelas || '';
            document.getElementById('edit_keterangan').value = data.keterangan || '';
            
            new bootstrap.Modal(document.getElementById('editModal')).show();
        }

        // Delete data
        function deleteKelas(id, nama) {
            if (confirm(`Yakin ingin menghapus kelas "${nama}"?\n\nPerhatian: Semua jadwal dan data terkait kelas ini juga akan terhapus.`)) {
                window.location.href = '<?php echo base_url('index.php/admin/kelas_delete/'); ?>' + id;
            }
        }

        // Sidebar toggle
        document.getElementById('sidebarToggleTop')?.addEventListener('click', function() {
            document.getElementById('sidebar-wrapper').classList.toggle('show');
        });

        // Form validation before submit
        document.getElementById('formTambah')?.addEventListener('submit', function(e) {
            const nama = document.getElementById('nama_kelas').value.trim();
            const tingkat = document.getElementById('tingkat').value;
            const jurusan = document.getElementById('id_jurusan').value;
            
            if (!nama || !tingkat || !jurusan) {
                e.preventDefault();
                alert('Harap isi semua field yang required!');
                return false;
            }
            
            // Disable button to prevent double submit
            document.getElementById('btnSubmit').disabled = true;
        });
    </script>
</body>
</html>