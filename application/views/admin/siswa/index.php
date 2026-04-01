<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa - Jadwal Sekolah</title>
    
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
            background: linear-gradient(180deg, #4e73df 10%, #224abe 100%);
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
            color: #4e73df;
        }

        .card-body {
            padding: 1.25rem;
        }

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
            vertical-align: middle;
        }

        .table tbody tr:hover {
            background-color: #f8f9fc;
        }

        .table tbody td {
            vertical-align: middle;
        }

        .btn-sm {
            font-size: 0.75rem;
            padding: 0.25rem 0.5rem;
        }

        .badge {
            font-size: 0.7rem;
            padding: 0.35em 0.65em;
        }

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

        .auto-filter-badge {
            display: inline-block;
            background: #28a745;
            color: white;
            padding: 0.25rem 0.5rem;
            border-radius: 0.25rem;
            font-size: 0.7rem;
            margin-left: 0.5rem;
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
        }

        /* ===== FILTER STYLES (tambahan) ===== */
        .filter-card {
            border: 1px solid #d9e2ff;
            background: linear-gradient(135deg, #fff 0%, #f0f4ff 100%);
        }

        .filter-card .card-header {
            background: linear-gradient(135deg, #4e73df 0%, #3a5fc8 100%);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .filter-card .card-header span {
            color: #fff;
        }

        .filter-label {
            font-size: 0.78rem;
            font-weight: 700;
            color: #4e73df;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            margin-bottom: 0.35rem;
        }

        .btn-reset-filter {
            font-size: 0.78rem;
            padding: 0.25rem 0.7rem;
            border: 1.5px solid rgba(255,255,255,0.6);
            color: #fff;
            background: transparent;
            border-radius: 0.35rem;
            cursor: pointer;
            transition: background 0.2s;
        }

        .btn-reset-filter:hover {
            background: rgba(255,255,255,0.15);
        }

        .filter-active-tag {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            background: #e8f0ff;
            color: #4e73df;
            border: 1px solid #c5d3f5;
            border-radius: 1rem;
            padding: 0.2rem 0.6rem;
            font-size: 0.72rem;
            font-weight: 700;
            margin: 0.1rem;
        }

        .filter-active-tag .remove-tag {
            cursor: pointer;
            opacity: 0.6;
            transition: opacity 0.15s;
        }

        .filter-active-tag .remove-tag:hover {
            opacity: 1;
        }

        .result-count-badge {
            background: #4e73df;
            color: white;
            border-radius: 1rem;
            padding: 0.2rem 0.65rem;
            font-size: 0.72rem;
            font-weight: 700;
        }

        tr.row-hidden {
            display: none;
        }
        /* ===== END FILTER STYLES ===== */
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
                           data-bs-toggle="dropdown">
                            <span class="mr-2 d-none d-lg-inline text-gray-600 small">Administrator</span>
                            <i class="fas fa-user-circle fa-2x text-gray-400"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="userDropdown">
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
                    <h1 class="h3 mb-0 text-gray-800">Data Siswa</h1>
                    <button class="btn btn-primary btn-icon-split" data-bs-toggle="modal" data-bs-target="#tambahModal">
                        <span class="icon text-white-50">
                            <i class="fas fa-plus"></i>
                        </span>
                        <span class="text">Tambah Siswa</span>
                    </button>
                </div>

                <!-- Alert -->
                <div id="alertContainer">
                    <?php if ($this->session->flashdata('success')): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle"></i>
                            <?php echo $this->session->flashdata('success'); ?>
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
                </div>

                <!-- ======================================
                     FILTER CARD (BARU - tidak ubah data)
                ======================================= -->
                <div class="card filter-card mb-4">
                    <div class="card-header py-2">
                        <span><i class="fas fa-filter me-2"></i><strong>Filter & Pencarian</strong></span>
                        <button class="btn-reset-filter" onclick="resetFilter()">
                            <i class="fas fa-times me-1"></i>Reset
                        </button>
                    </div>
                    <div class="card-body py-3">
                        <div class="row g-3 align-items-end">
                            <!-- Cari Nama / NIS -->
                            <div class="col-md-4">
                                <label class="filter-label"><i class="fas fa-search me-1"></i>Cari Nama / NIS</label>
                                <div class="position-relative">
                                    <input type="text" id="f_nama" class="form-control form-control-sm ps-4"
                                           placeholder="Ketik nama atau NIS...">
                                    <i class="fas fa-search position-absolute text-muted"
                                       style="left:10px;top:50%;transform:translateY(-50%);font-size:0.72rem;pointer-events:none;"></i>
                                </div>
                            </div>

                            <!-- Filter Jurusan — value pakai id agar cocok dengan data-jurusan di option kelas -->
                            <div class="col-md-3">
                                <label class="filter-label"><i class="fas fa-graduation-cap me-1"></i>Jurusan</label>
                                <select id="f_jurusan" class="form-select form-select-sm">
                                    <option value="">-- Semua Jurusan --</option>
                                    <?php if(isset($jurusan) && $jurusan): ?>
                                        <?php foreach($jurusan as $j): ?>
                                            <option value="<?php echo $j->id; ?>"
                                                    data-nama="<?php echo htmlspecialchars($j->nama_jurusan); ?>">
                                                [<?php echo $j->kode_jurusan; ?>] <?php echo $j->nama_jurusan; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>

                            <!-- Filter Angkatan / Tingkat -->
                            <div class="col-md-3">
                                <label class="filter-label"><i class="fas fa-layer-group me-1"></i>Angkatan</label>
                                <select id="f_kelas" class="form-select form-select-sm">
                                    <option value="">-- Semua Angkatan --</option>
                                    <option value="x">Kelas X</option>
                                    <option value="xi">Kelas XI</option>
                                    <option value="xii">Kelas XII</option>
                                </select>
                            </div>

                            <!-- Tombol Cari -->
                            <div class="col-md-2">
                                <button class="btn btn-primary btn-sm w-100" onclick="applyFilter()">
                                    <i class="fas fa-search me-1"></i>Cari
                                </button>
                            </div>
                        </div>

                        <!-- Active tags + result count -->
                        <div class="d-flex align-items-center flex-wrap gap-1 mt-3">
                            <small class="text-muted me-1">Aktif:</small>
                            <div id="activeTags">
                                <small class="text-muted" id="noTagText">Tidak ada filter</small>
                            </div>
                            <span class="ms-auto result-count-badge" id="resultBadge">-</span>
                        </div>
                    </div>
                </div>
                <!-- ======================================
                     END FILTER CARD
                ======================================= -->

                <!-- DataTables -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3 d-flex align-items-center justify-content-between">
                        <h6 class="m-0 font-weight-bold text-primary">Daftar Siswa</h6>
                        <small class="text-muted" id="tableInfo"></small>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover" id="tblSiswa" width="100%">
                                <thead>
                                    <tr>
                                        <th width="5%">No</th>
                                        <th width="12%">NIS</th>
                                        <th width="20%">Nama</th>
                                        <th width="12%">No. WA</th>
                                        <th width="15%">Jurusan</th>
                                        <th width="15%">Kelas</th>
                                        <th width="21%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(isset($siswa) && $siswa): ?>
                                        <?php $no = 1; foreach($siswa as $s): ?>
                                            <tr data-nama="<?php echo strtolower($s->nama); ?>"
                                                data-nis="<?php echo strtolower($s->nis); ?>"
                                                data-jurusan="<?php echo htmlspecialchars($s->nama_jurusan ?? ''); ?>"
                                                data-kelas="<?php echo htmlspecialchars($s->nama_kelas ?? ''); ?>">
                                                <td class="text-center td-no"><?php echo $no++; ?></td>
                                                <td><span class="badge bg-primary"><?php echo $s->nis; ?></span></td>
                                                <td><?php echo $s->nama; ?></td>
                                                <td><?php echo $s->no_wa; ?></td>
                                                <td><?php echo $s->nama_jurusan ?? '-'; ?></td>
                                                <td><?php echo $s->nama_kelas ?? '-'; ?></td>
                                                <td class="text-center">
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
                                        <tr id="emptyRow">
                                            <td colspan="7" class="text-center">Belum ada data siswa</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>

                            <!-- Tampil saat hasil filter kosong -->
                            <div id="noResult" class="text-center py-4" style="display:none;">
                                <i class="fas fa-search fa-2x text-muted mb-2" style="opacity:.3;"></i>
                                <p class="text-muted mb-2">Tidak ada siswa yang sesuai filter.</p>
                                <button class="btn btn-outline-primary btn-sm" onclick="resetFilter()">
                                    <i class="fas fa-times me-1"></i>Reset Filter
                                </button>
                            </div>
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
                    <h5 class="modal-title"><i class="fas fa-plus"></i> Tambah Siswa</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="<?php echo base_url('index.php/admin/siswa_add'); ?>" method="POST">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">NIS</label>
                                <input type="text" class="form-control" name="nis" readonly 
                                       value="<?php echo isset($nis_baru) ? $nis_baru : 'Auto Generate'; ?>">
                                <small class="text-muted">NIS akan di-generate otomatis</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="nama" placeholder="Nama siswa" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nomor WhatsApp <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="no_wa" placeholder="08123456789" required>
                                <small class="text-muted">Format: 08xxx (tanpa +62)</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Password <span class="text-danger">*</span></label>
                                <input type="password" class="form-control" name="password" placeholder="Minimal 6 karakter" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    Jurusan <span class="text-danger">*</span>
                                </label>
                                <select class="form-select" name="id_jurusan" id="tambah_id_jurusan" required>
                                    <option value="">-- Pilih Jurusan --</option>
                                    <?php if(isset($jurusan) && $jurusan): ?>
                                        <?php foreach($jurusan as $j): ?>
                                            <option value="<?php echo $j->id; ?>">
                                                [<?php echo $j->kode_jurusan; ?>] <?php echo $j->nama_jurusan; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                                <small class="text-muted">Pilih jurusan untuk filter kelas</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    Kelas <span class="text-danger">*</span>
                                    <span id="tambah_autoFilterBadge" class="auto-filter-badge" style="display: none;">
                                        <i class="fas fa-filter"></i> Filtered
                                    </span>
                                </label>
                                <select class="form-select" name="id_kelas" id="tambah_id_kelas" required>
                                    <option value="">-- Pilih Kelas --</option>
                                    <?php if(isset($kelas) && $kelas): ?>
                                        <?php foreach($kelas as $k): ?>
                                            <option value="<?php echo $k->id; ?>" 
                                                    data-jurusan-id="<?php echo $k->id_jurusan; ?>"
                                                    data-tingkat="<?php echo $k->tingkat; ?>">
                                                <?php echo $k->nama_kelas; ?> - Tingkat <?php echo $k->tingkat; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                                <small class="text-muted" id="tambah_kelasHint">Pilih jurusan terlebih dahulu</small>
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

    <!-- Modal Edit -->
    <div class="modal fade" id="editModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-edit"></i> Edit Siswa</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="<?php echo base_url('index.php/admin/siswa_update'); ?>" method="POST">
                    <input type="hidden" id="edit_id" name="id">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">NIS</label>
                                <input type="text" class="form-control" id="edit_nis" readonly>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="edit_nama" name="nama" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nomor WhatsApp <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="edit_no_wa" name="no_wa" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Password Baru</label>
                                <input type="password" class="form-control" name="password" placeholder="Kosongkan jika tidak diubah">
                                <small class="text-muted">Minimal 6 karakter</small>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    Jurusan <span class="text-danger">*</span>
                                </label>
                                <select class="form-select" name="id_jurusan" id="edit_id_jurusan" required>
                                    <option value="">-- Pilih Jurusan --</option>
                                    <?php if(isset($jurusan) && $jurusan): ?>
                                        <?php foreach($jurusan as $j): ?>
                                            <option value="<?php echo $j->id; ?>">
                                                [<?php echo $j->kode_jurusan; ?>] <?php echo $j->nama_jurusan; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    Kelas <span class="text-danger">*</span>
                                    <span id="edit_autoFilterBadge" class="auto-filter-badge" style="display: none;">
                                        <i class="fas fa-filter"></i> Filtered
                                    </span>
                                </label>
                                <select class="form-select" name="id_kelas" id="edit_id_kelas" required>
                                    <option value="">-- Pilih Kelas --</option>
                                    <?php if(isset($kelas) && $kelas): ?>
                                        <?php foreach($kelas as $k): ?>
                                            <option value="<?php echo $k->id; ?>" 
                                                    data-jurusan-id="<?php echo $k->id_jurusan; ?>"
                                                    data-tingkat="<?php echo $k->tingkat; ?>">
                                                <?php echo $k->nama_kelas; ?> - Tingkat <?php echo $k->tingkat; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                                <small class="text-muted" id="edit_kelasHint">Pilih jurusan terlebih dahulu</small>
                            </div>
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

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // ============================================================
        // FILTER LOGIC (BARU)
        // ============================================================

        // Terapkan semua filter ke tabel
        function applyFilter() {
            const keyword       = document.getElementById('f_nama').value.trim().toLowerCase();
            const jurusanOpt    = document.getElementById('f_jurusan');
            const selectedNamaJur = jurusanOpt.value
                ? (jurusanOpt.options[jurusanOpt.selectedIndex].getAttribute('data-nama') || '').toLowerCase()
                : '';
            const angkatan      = document.getElementById('f_kelas').value.toLowerCase(); // 'x', 'xi', 'xii', atau ''

            const rows = document.querySelectorAll('#tblSiswa tbody tr[data-nama]');
            let visible = 0;

            rows.forEach(row => {
                const rowNama    = row.getAttribute('data-nama')    || '';
                const rowNis     = row.getAttribute('data-nis')     || '';
                const rowJurusan = (row.getAttribute('data-jurusan') || '').toLowerCase();
                const rowKelas   = (row.getAttribute('data-kelas')  || '').toLowerCase().trim();

                const okKeyword  = !keyword        || rowNama.includes(keyword) || rowNis.includes(keyword);
                const okJurusan  = !selectedNamaJur|| rowJurusan === selectedNamaJur;

                // Cocokkan angkatan: nama_kelas dimulai dengan "x ", "xi ", atau "xii "
                let okAngkatan = true;
                if (angkatan) {
                    okAngkatan = rowKelas.startsWith(angkatan + ' ');
                }

                if (okKeyword && okJurusan && okAngkatan) {
                    row.classList.remove('row-hidden');
                    visible++;
                } else {
                    row.classList.add('row-hidden');
                }
            });

            renumberRows();
            updateResultBadge(visible, rows.length);
            updateActiveTags(keyword, selectedNamaJur, angkatan);
            toggleNoResult(visible);
        }

        // Reset semua filter
        function resetFilter() {
            document.getElementById('f_nama').value    = '';
            document.getElementById('f_jurusan').value = '';
            document.getElementById('f_kelas').value   = '';

            document.querySelectorAll('#tblSiswa tbody tr[data-nama]').forEach(row => {
                row.classList.remove('row-hidden');
            });

            renumberRows();
            const total = document.querySelectorAll('#tblSiswa tbody tr[data-nama]').length;
            updateResultBadge(total, total);
            updateActiveTags('', '', '');
            toggleNoResult(total);
        }

        // Renumber kolom No. hanya untuk baris yang terlihat
        function renumberRows() {
            let no = 1;
            document.querySelectorAll('#tblSiswa tbody tr[data-nama]:not(.row-hidden)').forEach(row => {
                const noCell = row.querySelector('.td-no');
                if (noCell) noCell.textContent = no++;
            });
        }

        // Update badge jumlah hasil
        function updateResultBadge(visible, total) {
            document.getElementById('resultBadge').textContent = visible + ' siswa';
            const info = document.getElementById('tableInfo');
            info.textContent = visible === total
                ? 'Semua data (' + total + ' siswa)'
                : visible + ' dari ' + total + ' siswa';
        }

        // Update tag filter aktif
        function updateActiveTags(keyword, namaJurusan, angkatan) {
            const area = document.getElementById('activeTags');
            area.innerHTML = '';

            const angkatanLabel = { 'x': 'Kelas X', 'xi': 'Kelas XI', 'xii': 'Kelas XII' };
            const tags = [];
            if (keyword)     tags.push({ label: 'Nama/NIS: ' + keyword,                      clear: "clearTag('keyword')" });
            if (namaJurusan) tags.push({ label: 'Jurusan: '  + namaJurusan,                  clear: "clearTag('jurusan')" });
            if (angkatan)    tags.push({ label: angkatanLabel[angkatan] || ('Kelas ' + angkatan.toUpperCase()), clear: "clearTag('kelas')" });

            if (tags.length === 0) {
                area.innerHTML = '<small class="text-muted">Tidak ada filter</small>';
                return;
            }
            tags.forEach(t => {
                const span = document.createElement('span');
                span.className = 'filter-active-tag';
                span.innerHTML = t.label + ' <span class="remove-tag" onclick="' + t.clear + '">✕</span>';
                area.appendChild(span);
            });
        }

        // Hapus satu tag filter
        function clearTag(type) {
            if (type === 'keyword') document.getElementById('f_nama').value    = '';
            if (type === 'jurusan') document.getElementById('f_jurusan').value = '';
            if (type === 'kelas')   document.getElementById('f_kelas').value   = '';
            applyFilter();
        }

        // Tampil/sembunyikan pesan kosong
        function toggleNoResult(visible) {
            const noRes = document.getElementById('noResult');
            const tbl   = document.getElementById('tblSiswa');
            if (visible === 0) {
                noRes.style.display = 'block';
                tbl.style.display   = 'none';
            } else {
                noRes.style.display = 'none';
                tbl.style.display   = '';
            }
        }

        // Init badge saat halaman load
        document.addEventListener('DOMContentLoaded', function () {
            const total = document.querySelectorAll('#tblSiswa tbody tr[data-nama]').length;
            updateResultBadge(total, total);
            updateActiveTags('', '', '');

            // Real-time search saat mengetik
            document.getElementById('f_nama').addEventListener('input', applyFilter);
            document.getElementById('f_jurusan').addEventListener('change', applyFilter);
            document.getElementById('f_kelas').addEventListener('change', applyFilter);
        });

        // ============================================================
        // KODE ASLI (tidak diubah)
        // ============================================================

        // Filter Kelas Berdasarkan Jurusan - Form Tambah
        document.addEventListener('DOMContentLoaded', function() {
            const tambahJurusanSelect = document.getElementById('tambah_id_jurusan');
            const tambahKelasSelect = document.getElementById('tambah_id_kelas');
            const tambahBadge = document.getElementById('tambah_autoFilterBadge');
            const tambahHint = document.getElementById('tambah_kelasHint');

            // Store semua option kelas
            const allKelasOptions = Array.from(tambahKelasSelect.options).slice(1); // Skip placeholder

            tambahJurusanSelect.addEventListener('change', function() {
                const selectedJurusanId = this.value;

                console.log('=== FILTER KELAS TAMBAH ===');
                console.log('Jurusan dipilih:', selectedJurusanId);

                // Reset dropdown kelas
                tambahKelasSelect.innerHTML = '<option value="">-- Pilih Kelas --</option>';

                if (!selectedJurusanId) {
                    allKelasOptions.forEach(option => {
                        tambahKelasSelect.appendChild(option.cloneNode(true));
                    });
                    tambahBadge.style.display = 'none';
                    tambahHint.textContent = 'Pilih jurusan terlebih dahulu';
                    tambahHint.className = 'text-muted';
                    console.log('Reset: Tampilkan semua kelas');
                    return;
                }

                let kelasCount = 0;
                allKelasOptions.forEach(option => {
                    const kelasJurusanId = option.getAttribute('data-jurusan-id');
                    console.log('Kelas:', option.textContent.trim(), '| Jurusan ID:', kelasJurusanId);

                    if (kelasJurusanId == selectedJurusanId) {
                        tambahKelasSelect.appendChild(option.cloneNode(true));
                        kelasCount++;
                        console.log('✓ Kelas ditampilkan:', option.textContent.trim());
                    }
                });

                if (kelasCount > 0) {
                    tambahBadge.style.display = 'inline-block';
                    tambahHint.innerHTML = `<i class="fas fa-check-circle text-success"></i> ${kelasCount} kelas tersedia untuk jurusan ini`;
                    tambahHint.className = 'text-success';
                    console.log(`✓ ${kelasCount} kelas ditampilkan`);
                } else {
                    tambahBadge.style.display = 'none';
                    tambahHint.innerHTML = '<i class="fas fa-exclamation-circle text-warning"></i> Tidak ada kelas untuk jurusan ini';
                    tambahHint.className = 'text-warning';
                    console.log('✗ Tidak ada kelas');
                }

                console.log('=== END FILTER ===');
            });

            // Filter Kelas Berdasarkan Jurusan - Form Edit
            const editJurusanSelect = document.getElementById('edit_id_jurusan');
            const editKelasSelect = document.getElementById('edit_id_kelas');
            const editBadge = document.getElementById('edit_autoFilterBadge');
            const editHint = document.getElementById('edit_kelasHint');

            const allEditKelasOptions = Array.from(editKelasSelect.options).slice(1);

            editJurusanSelect.addEventListener('change', function() {
                const selectedJurusanId = this.value;
                const currentKelasId = editKelasSelect.value;

                console.log('=== FILTER KELAS EDIT ===');
                console.log('Jurusan dipilih:', selectedJurusanId);
                console.log('Kelas terpilih saat ini:', currentKelasId);

                editKelasSelect.innerHTML = '<option value="">-- Pilih Kelas --</option>';

                if (!selectedJurusanId) {
                    allEditKelasOptions.forEach(option => {
                        editKelasSelect.appendChild(option.cloneNode(true));
                    });
                    editKelasSelect.value = currentKelasId;
                    editBadge.style.display = 'none';
                    editHint.textContent = 'Pilih jurusan terlebih dahulu';
                    editHint.className = 'text-muted';
                    return;
                }

                let kelasCount = 0;
                let isCurrentKelasAvailable = false;

                allEditKelasOptions.forEach(option => {
                    const kelasJurusanId = option.getAttribute('data-jurusan-id');

                    if (kelasJurusanId == selectedJurusanId) {
                        const newOption = option.cloneNode(true);
                        editKelasSelect.appendChild(newOption);
                        kelasCount++;

                        if (option.value == currentKelasId) {
                            isCurrentKelasAvailable = true;
                        }
                    }
                });

                if (isCurrentKelasAvailable) {
                    editKelasSelect.value = currentKelasId;
                    console.log('✓ Kelas sebelumnya masih tersedia');
                } else {
                    console.log('✗ Kelas sebelumnya tidak tersedia di jurusan baru');
                }

                if (kelasCount > 0) {
                    editBadge.style.display = 'inline-block';
                    editHint.innerHTML = `<i class="fas fa-check-circle text-success"></i> ${kelasCount} kelas tersedia untuk jurusan ini`;
                    editHint.className = 'text-success';
                } else {
                    editBadge.style.display = 'none';
                    editHint.innerHTML = '<i class="fas fa-exclamation-circle text-warning"></i> Tidak ada kelas untuk jurusan ini';
                    editHint.className = 'text-warning';
                }

                console.log('=== END FILTER ===');
            });
        });

        // Edit data siswa
        function editData(data) {
            document.getElementById('edit_id').value = data.id;
            document.getElementById('edit_nis').value = data.nis;
            document.getElementById('edit_nama').value = data.nama;
            document.getElementById('edit_no_wa').value = data.no_wa;
            document.getElementById('edit_id_jurusan').value = data.id_jurusan;
            
            // Trigger filter kelas untuk edit
            const event = new Event('change');
            document.getElementById('edit_id_jurusan').dispatchEvent(event);
            
            // Set kelas setelah filter
            setTimeout(() => {
                document.getElementById('edit_id_kelas').value = data.id_kelas;
            }, 100);
            
            new bootstrap.Modal(document.getElementById('editModal')).show();
        }

        // Delete data siswa
        function deleteData(id, nama) {
            if (confirm(`Yakin ingin menghapus siswa "${nama}"?`)) {
                window.location.href = '<?php echo base_url('index.php/admin/siswa_delete/'); ?>' + id;
            }
        }

        // Sidebar toggle
        document.getElementById('sidebarToggleTop')?.addEventListener('click', function() {
            document.getElementById('sidebar-wrapper').classList.toggle('show');
        });
    </script>
</body>
</html>