<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Pelajaran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Nunito', sans-serif; background-color: #f8f9fc; }
        #wrapper { display: flex; }
        #sidebar-wrapper {
            min-height: 100vh; width: 224px;
            background: linear-gradient(180deg, #4e73df 10%, #224abe 100%);
        }
        .sidebar-heading {
            padding: 0.875rem 1.25rem; text-align: center;
            font-size: 1.2rem; font-weight: 800; color: #fff;
        }
        .list-group-item {
            border: none; background-color: transparent;
            color: rgba(255,255,255,0.8); padding: 1rem 1.25rem; font-size: 0.85rem;
        }
        .list-group-item:hover { background-color: rgba(255,255,255,0.1); color: #fff; }
        .list-group-item.active { background-color: rgba(255,255,255,0.15); color: #fff; font-weight: 700; }
        .sidebar-divider { height: 0; margin: 0.5rem 0; border-top: 1px solid rgba(255,255,255,0.15); }
        .sidebar-subheading { padding: 0.5rem 1.25rem; font-size: 0.65rem; font-weight: 800; text-transform: uppercase; color: rgba(255,255,255,0.4); }
        #page-content-wrapper { flex: 1; }
        .topbar { height: 4.375rem; background-color: #fff; box-shadow: 0 0.15rem 1.75rem 0 rgba(58,59,69,0.15); }
        .card { box-shadow: 0 0.15rem 1.75rem 0 rgba(58,59,69,0.15); border: none; margin-bottom: 1.5rem; }
        .card-header { background-color: #f8f9fc; border-bottom: 1px solid #e3e6f0; font-weight: 700; font-size: 0.875rem; color: #4e73df; }

        /* Kelas Cards */
        .kelas-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 1rem; }
        .kelas-card {
            background: white; border: 2px solid #e3e6f0; border-radius: 0.5rem;
            padding: 1.5rem; text-align: center; cursor: pointer; transition: all 0.3s;
        }
        .kelas-card:hover { border-color: #4e73df; transform: translateY(-3px); box-shadow: 0 0.5rem 1rem rgba(78,115,223,0.15); }
        .kelas-card.selected { border-color: #4e73df; background: #eef2ff; }
        .kelas-card-icon { font-size: 2.5rem; color: #4e73df; margin-bottom: 0.75rem; }
        .kelas-card-title { font-size: 1.1rem; font-weight: 700; color: #5a5c69; }
        .kelas-card-info { font-size: 0.8rem; color: #858796; }

        /* Semester Cards */
        .semester-section { display: none; }
        .semester-section.show { display: block; }
        .semester-card {
            background: white; border: 2px solid #e3e6f0; border-radius: 0.5rem;
            padding: 1rem 1.5rem; cursor: pointer; transition: all 0.3s;
            display: flex; align-items: center; justify-content: space-between;
        }
        .semester-card:hover { border-color: #4e73df; box-shadow: 0 4px 12px rgba(78,115,223,0.15); }
        .semester-card .badge-aktif {
            background: #1cc88a; color: white;
            padding: 0.25rem 0.75rem; border-radius: 999px; font-size: 0.75rem;
        }

        /* Breadcrumb */
        .step-breadcrumb {
            display: flex; align-items: center; gap: 0.5rem;
            margin-bottom: 1.5rem; font-size: 0.9rem;
        }
        .step-breadcrumb span { color: #858796; }
        .step-breadcrumb .active { color: #4e73df; font-weight: 700; }
        .step-breadcrumb i { color: #858796; font-size: 0.75rem; }
    </style>
</head>
<body>
<div id="wrapper">
    <!-- Sidebar -->
    <div id="sidebar-wrapper">
        <div class="sidebar-heading"><i class="fas fa-school"></i> Jadwal Sekolah</div>
        <div class="list-group list-group-flush">
            <a href="<?php echo base_url('index.php/admin/dashboard'); ?>" class="list-group-item list-group-item-action">
                <i class="fas fa-fw fa-tachometer-alt"></i> Dashboard
            </a>
            <hr class="sidebar-divider">
            <div class="sidebar-subheading">Data Master</div>
            <a href="<?php echo base_url('index.php/admin/siswa'); ?>" class="list-group-item list-group-item-action">
                <i class="fas fa-fw fa-user-graduate"></i> Data Siswa
            </a>
            <a href="<?php echo base_url('index.php/admin/guru'); ?>" class="list-group-item list-group-item-action">
                <i class="fas fa-fw fa-chalkboard-teacher"></i> Data Guru
            </a>
            <a href="<?php echo base_url('index.php/admin/kelas'); ?>" class="list-group-item list-group-item-action">
                <i class="fas fa-fw fa-door-open"></i> Data Kelas
            </a>
            <a href="<?php echo base_url('index.php/admin/mapel'); ?>" class="list-group-item list-group-item-action">
                <i class="fas fa-fw fa-book"></i> Data Mapel
            </a>
            <hr class="sidebar-divider">
            <div class="sidebar-subheading">Jadwal</div>
            <a href="<?php echo base_url('index.php/admin/jadwal'); ?>" class="list-group-item list-group-item-action active">
                <i class="fas fa-fw fa-calendar-alt"></i> Jadwal Pelajaran
            </a>
        </div>
    </div>

    <!-- Page Content -->
    <div id="page-content-wrapper">
        <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                        <span class="d-none d-lg-inline text-gray-600 small me-2">Administrator</span>
                        <i class="fas fa-user-circle fa-2x text-secondary"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end shadow">
                        <a class="dropdown-item" href="<?php echo base_url('index.php/auth/logout'); ?>">
                            <i class="fas fa-sign-out-alt fa-sm fa-fw me-2 text-gray-400"></i> Logout
                        </a>
                    </div>
                </li>
            </ul>
        </nav>

        <div class="container-fluid px-4">
            <h1 class="h3 mb-4 text-secondary">Jadwal Pelajaran</h1>

            <!-- Alerts -->
            <?php if($this->session->flashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="fas fa-check-circle"></i> <?php echo $this->session->flashdata('success'); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <?php if($this->session->flashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="fas fa-exclamation-triangle"></i> <?php echo $this->session->flashdata('error'); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- Step Breadcrumb -->
            <div class="step-breadcrumb">
                <span class="active" id="breadcrumb1"><i class="fas fa-door-open"></i> Pilih Kelas</span>
                <i class="fas fa-chevron-right"></i>
                <span id="breadcrumb2"><i class="fas fa-calendar"></i> Pilih Semester</span>
                <i class="fas fa-chevron-right"></i>
                <span id="breadcrumb3"><i class="fas fa-table"></i> Atur Jadwal</span>
            </div>

            <!-- STEP 1: Pilih Kelas -->
            <div id="step1">
                <div class="card">
                    <div class="card-header py-3">
                        <i class="fas fa-door-open"></i> Pilih Kelas
                    </div>
                    <div class="card-body">
                        <div class="kelas-grid">
                            <?php if(isset($kelas) && count($kelas) > 0): ?>
                                <?php foreach($kelas as $k): ?>
                                    <div class="kelas-card" onclick="selectKelas(<?php echo $k->id; ?>, '<?php echo addslashes($k->nama_kelas); ?>', '<?php echo addslashes($k->nama_jurusan ?? '-'); ?>')">
                                        <div class="kelas-card-icon"><i class="fas fa-door-open"></i></div>
                                        <div class="kelas-card-title"><?php echo $k->nama_kelas; ?></div>
                                        <div class="kelas-card-info"><?php echo $k->nama_jurusan ?? '-'; ?> · Tingkat <?php echo $k->tingkat; ?></div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="text-center text-muted py-4">
                                    <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                                    Belum ada data kelas
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- STEP 2: Pilih Semester -->
            <div id="step2" class="semester-section">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <button class="btn btn-outline-secondary btn-sm" onclick="backToStep1()">
                        <i class="fas fa-arrow-left"></i> Ganti Kelas
                    </button>
                    <h5 class="mb-0">Kelas: <strong id="selectedKelasName"></strong></h5>
                </div>

                <div class="card">
                    <div class="card-header py-3">
                        <i class="fas fa-calendar-alt"></i> Pilih Semester
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <?php if(isset($semester) && count($semester) > 0): ?>
                                <?php foreach($semester as $s): ?>
                                    <div class="col-md-6">
                                        <div class="semester-card" onclick="goToJadwal(<?php echo $s->id; ?>, '<?php echo addslashes($s->nama_semester . ' - ' . $s->tahun_ajaran); ?>')">
                                            <div>
                                                <div style="font-weight:700; color:#5a5c69; font-size:1rem;">
                                                    <?php echo $s->nama_semester; ?>
                                                </div>
                                                <div style="color:#858796; font-size:0.85rem;">
                                                    Tahun Ajaran <?php echo $s->tahun_ajaran; ?>
                                                </div>
                                            </div>
                                            <div class="d-flex align-items-center gap-2">
                                                <?php if($s->is_active): ?>
                                                    <span class="badge-aktif">Aktif</span>
                                                <?php endif; ?>
                                                <i class="fas fa-chevron-right text-secondary"></i>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    let selectedKelasId = null;

    function selectKelas(id, nama, jurusan) {
        selectedKelasId = id;
        document.getElementById('selectedKelasName').textContent = nama + ' - ' + jurusan;
        
        document.getElementById('step1').style.display = 'none';
        document.getElementById('step2').classList.add('show');
        
        // Update breadcrumb
        document.getElementById('breadcrumb1').classList.remove('active');
        document.getElementById('breadcrumb2').classList.add('active');
    }

    function backToStep1() {
        document.getElementById('step1').style.display = 'block';
        document.getElementById('step2').classList.remove('show');
        
        document.getElementById('breadcrumb1').classList.add('active');
        document.getElementById('breadcrumb2').classList.remove('active');
    }

    function goToJadwal(semesterId, semesterNama) {
        window.location.href = '<?php echo base_url('index.php/admin/jadwal_kelas/'); ?>' + selectedKelasId + '/' + semesterId;
    }
</script>
</body>
</html>