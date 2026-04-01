<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mata Pelajaran - Jadwal Sekolah</title>
    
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

        /* Filter Card */
        .filter-card {
            background-color: #f8f9fc;
            border: 1px solid #e3e6f0;
            border-radius: 0.35rem;
            padding: 1rem;
            margin-bottom: 1rem;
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

                <a href="<?php echo base_url('index.php/admin/mapel'); ?>" class="list-group-item list-group-item-action active">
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
                <!-- Page Heading -->
                <div class="d-sm-flex align-items-center justify-content-between mb-4">
                    <h1 class="h3 mb-0 text-gray-800">Data Mata Pelajaran</h1>
                    <button class="btn btn-primary btn-icon-split" data-bs-toggle="modal" data-bs-target="#tambahModal">
                        <span class="icon text-white-50">
                            <i class="fas fa-plus"></i>
                        </span>
                        <span class="text">Tambah Mapel</span>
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
                        <div class="row">
                            <div class="col-md-8">
                                <div class="input-group">
                                    <span class="input-group-text bg-white">
                                        <i class="fas fa-search"></i>
                                    </span>
                                    <input type="text" class="form-control" id="searchInput" 
                                           placeholder="Cari berdasarkan kode atau nama mata pelajaran...">
                                </div>
                            </div>
                            <div class="col-md-4 d-flex gap-2">
                                <button class="btn btn-outline-secondary flex-fill" onclick="resetFilter()">
                                    <i class="fas fa-redo"></i> Reset
                                </button>
                                <button class="btn btn-outline-primary flex-fill" onclick="exportData()">
                                    <i class="fas fa-file-export"></i> Export
                                </button>
                            </div>
                        </div>
                        <div class="mt-2">
                            <small class="text-muted">
                                <i class="fas fa-info-circle"></i> 
                                Menampilkan <strong id="countResult"><?php echo isset($mapel) ? count($mapel) : 0; ?></strong> dari 
                                <strong id="countTotal"><?php echo isset($mapel) ? count($mapel) : 0; ?></strong> data
                            </small>
                        </div>
                    </div>
                </div>

                <!-- DataTables -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Daftar Mata Pelajaran</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover" width="100%">
                                <thead>
                                    <tr>
                                        <th width="5%">No</th>
                                        <th width="15%">Kode</th>
                                        <th width="55%">Nama Mata Pelajaran</th>
                                        <th width="25%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="tableBody">
                                    <?php if(isset($mapel) && $mapel && count($mapel) > 0): ?>
                                        <?php $no = 1; foreach($mapel as $m): ?>
                                            <tr class="data-row">
                                                <td class="text-center"><?php echo $no++; ?></td>
                                                <td><span class="badge bg-primary"><?php echo $m->kode_mapel; ?></span></td>
                                                <td><?php echo $m->nama_mapel; ?></td>
                                                <td class="text-center">
                                                    <button class="btn btn-sm btn-info" onclick='detailData(<?php echo json_encode($m); ?>)'>
                                                        <i class="fas fa-eye"></i> Detail
                                                    </button>
                                                    <button class="btn btn-sm btn-warning" onclick='editData(<?php echo json_encode($m); ?>)'>
                                                        <i class="fas fa-edit"></i> Edit
                                                    </button>
                                                    <button class="btn btn-sm btn-danger" onclick="deleteData(<?php echo $m->id; ?>, '<?php echo addslashes($m->nama_mapel); ?>')">
                                                        <i class="fas fa-trash"></i> Hapus
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr id="noDataRow">
                                            <td colspan="4" class="text-center text-muted py-4">
                                                <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                                                Belum ada data mata pelajaran. Klik tombol "Tambah Mapel" untuk menambahkan data.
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
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-plus"></i> Tambah Mata Pelajaran</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="<?php echo base_url('index.php/admin/mapel_add'); ?>" method="POST" id="formTambah">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="kode_mapel" class="form-label">Kode Mata Pelajaran <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="kode_mapel" id="kode_mapel"
                                   placeholder="Contoh: MTK" maxlength="10" required>
                            <small class="text-muted">Maksimal 10 karakter, huruf besar</small>
                        </div>
                        <div class="mb-3">
                            <label for="nama_mapel" class="form-label">Nama Mata Pelajaran <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="nama_mapel" id="nama_mapel"
                                   placeholder="Contoh: Matematika" maxlength="100" required>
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

    <!-- Modal Detail -->
    <div class="modal fade" id="detailModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-info-circle"></i> Detail Mata Pelajaran</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Kode Mata Pelajaran
                                            </div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800" id="detail_kode">-</div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-code fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Nama Mata Pelajaran
                                            </div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800" id="detail_nama">-</div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-book fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i>
                        <strong>Informasi:</strong> Mata pelajaran ini dapat digunakan dalam penjadwalan dan dikaitkan dengan guru pengampu.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times"></i> Tutup
                    </button>
                    <button type="button" class="btn btn-warning" onclick="editFromDetail()">
                        <i class="fas fa-edit"></i> Edit Data
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Edit -->
    <div class="modal fade" id="editModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-edit"></i> Edit Mata Pelajaran</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="<?php echo base_url('index.php/admin/mapel_update'); ?>" method="POST">
                    <input type="hidden" id="edit_id" name="id">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="edit_kode_mapel" class="form-label">Kode Mata Pelajaran <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="edit_kode_mapel" name="kode_mapel" maxlength="10" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_nama_mapel" class="form-label">Nama Mata Pelajaran <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="edit_nama_mapel" name="nama_mapel" maxlength="100" required>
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
        let currentDetailData = null;

        // Auto uppercase kode mapel
        document.getElementById('kode_mapel').addEventListener('input', function() {
            this.value = this.value.toUpperCase();
        });

        document.getElementById('edit_kode_mapel').addEventListener('input', function() {
            this.value = this.value.toUpperCase();
        });

        // Search/Filter functionality
        document.getElementById('searchInput')?.addEventListener('keyup', function() {
            filterTable();
        });

        function filterTable() {
            const searchValue = document.getElementById('searchInput').value.toLowerCase();
            const rows = document.querySelectorAll('#tableBody tr.data-row');
            let visibleCount = 0;

            rows.forEach(row => {
                const kode = row.cells[1].textContent.toLowerCase();
                const nama = row.cells[2].textContent.toLowerCase();
                
                if (kode.includes(searchValue) || nama.includes(searchValue)) {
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
            filterTable();
        }

        function exportData() {
            // Implementasi export ke Excel/CSV
            alert('Fitur export akan segera tersedia');
        }

        // Detail data
        function detailData(data) {
            currentDetailData = data;
            document.getElementById('detail_kode').textContent = data.kode_mapel;
            document.getElementById('detail_nama').textContent = data.nama_mapel;
            
            new bootstrap.Modal(document.getElementById('detailModal')).show();
        }

        function editFromDetail() {
            // Close detail modal
            bootstrap.Modal.getInstance(document.getElementById('detailModal')).hide();
            
            // Open edit modal with data
            setTimeout(() => {
                editData(currentDetailData);
            }, 300);
        }

        // Edit data
        function editData(data) {
            document.getElementById('edit_id').value = data.id;
            document.getElementById('edit_kode_mapel').value = data.kode_mapel;
            document.getElementById('edit_nama_mapel').value = data.nama_mapel;
            
            new bootstrap.Modal(document.getElementById('editModal')).show();
        }

        // Delete data
        function deleteData(id, nama) {
            if (confirm(`Yakin ingin menghapus mata pelajaran "${nama}"?\n\nPerhatian: Pastikan mata pelajaran tidak digunakan di jadwal.`)) {
                window.location.href = '<?php echo base_url('index.php/admin/mapel_delete/'); ?>' + id;
            }
        }

        // Sidebar toggle
        document.getElementById('sidebarToggleTop')?.addEventListener('click', function() {
            document.getElementById('sidebar-wrapper').classList.toggle('show');
        });

        // Form validation before submit
        document.getElementById('formTambah').addEventListener('submit', function(e) {
            const kode = document.getElementById('kode_mapel').value.trim();
            const nama = document.getElementById('nama_mapel').value.trim();
            
            if (!kode || !nama) {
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