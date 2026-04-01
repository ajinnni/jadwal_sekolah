<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal - <?php echo $kelas_detail->nama_kelas ?? 'Kelas'; ?></title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Nunito', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background-color: #f8f9fc;
        }

        #wrapper { display: flex; }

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

        #page-content-wrapper {
            flex: 1;
            min-width: 0;
        }

        .topbar {
            height: 4.375rem;
            background-color: #fff;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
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

        /* Schedule Header */
        .schedule-header {
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
            color: white;
            padding: 1.5rem;
            border-radius: 0.5rem;
            margin-bottom: 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .schedule-header h4 {
            margin: 0;
            font-weight: 700;
        }

        .schedule-header-actions {
            display: flex;
            gap: 0.5rem;
            align-items: center;
            flex-wrap: wrap;
        }

        .btn-action {
            background: white;
            color: #4e73df;
            border: 2px solid white;
            padding: 0.5rem 1rem;
            border-radius: 0.35rem;
            font-weight: 600;
            cursor: pointer;
            font-size: 0.85rem;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-action:hover {
            background: #f8f9fc;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }

        .btn-whatsapp {
            background: #25D366;
            color: white;
            border-color: #25D366;
        }

        .btn-whatsapp:hover {
            background: #20BA5A;
            color: white;
        }

        .btn-pdf {
            background: #dc3545;
            color: white;
            border-color: #dc3545;
        }

        .btn-pdf:hover {
            background: #c82333;
            color: white;
        }

        .btn-back {
            background: white;
            color: #4e73df;
            border: none;
            padding: 0.5rem 1.5rem;
            border-radius: 0.35rem;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-back:hover {
            background: #f8f9fc;
        }

        /* Schedule Table */
        .schedule-table {
            width: 100%;
            font-size: 0.75rem;
            background: white;
            table-layout: fixed;
        }

        .schedule-table th {
            background-color: #4e73df;
            color: white;
            font-weight: 700;
            text-align: center;
            padding: 0.75rem 0.5rem;
            border: 1px solid #3a5fc7;
        }

        .schedule-table td {
            border: 1px solid #e3e6f0;
            padding: 0.35rem;
            vertical-align: top;
            min-height: 60px;
            position: relative;
            width: auto;
        }

        .time-cell {
            background-color: #f8f9fc;
            font-weight: 600;
            text-align: center;
            width: 90px;
            font-size: 0.7rem;
        }

        .schedule-cell {
            cursor: pointer;
            transition: background-color 0.2s;
            padding: 0.25rem;
        }

        .schedule-cell:hover {
            background-color: #f8f9fc;
        }

        .schedule-cell.has-schedule {
            background-color: #e7f3ff;
            padding: 0.25rem;
        }

        .schedule-cell.has-schedule:hover {
            background-color: #d4e9ff;
        }

        .schedule-cell.break-time {
            background-color: #fff3cd;
            text-align: center;
            font-weight: 600;
            color: #856404;
            cursor: default;
            font-size: 0.75rem;
        }

        /* Schedule Item */
        .schedule-item {
            padding: 0.4rem;
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
            color: white;
            border-radius: 0.25rem;
            font-size: 0.65rem;
            line-height: 1.3;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .schedule-item-subject {
            font-weight: 700;
            margin-bottom: 0.2rem;
            font-size: 0.7rem;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .schedule-item-teacher {
            font-size: 0.6rem;
            opacity: 0.95;
            margin-bottom: 0.15rem;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .schedule-item-room {
            font-size: 0.6rem;
            opacity: 0.95;
            margin-bottom: 0.3rem;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .schedule-item-actions {
            margin-top: auto;
            display: flex;
            gap: 0.2rem;
        }

        .schedule-item-actions button {
            flex: 1;
            padding: 0.2rem 0.3rem;
            font-size: 0.6rem;
            border: none;
            border-radius: 0.2rem;
            cursor: pointer;
            font-weight: 600;
        }

        .btn-edit-schedule {
            background: #ffc107;
            color: #000;
        }

        .btn-edit-schedule:hover {
            background: #ffb300;
        }

        .btn-delete-schedule {
            background: #dc3545;
            color: white;
        }

        .btn-delete-schedule:hover {
            background: #c82333;
        }

        /* Empty cell icon */
        .schedule-cell .add-schedule-icon {
            text-align: center;
            color: #ccc;
            padding: 0.5rem;
            font-size: 1rem;
        }

        .schedule-cell:hover .add-schedule-icon {
            color: #4e73df;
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

        .auto-suggest-badge {
            display: inline-block;
            background: #28a745;
            color: white;
            padding: 0.25rem 0.5rem;
            border-radius: 0.25rem;
            font-size: 0.7rem;
            margin-left: 0.5rem;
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

            .schedule-table {
                font-size: 0.7rem;
            }

            .time-cell {
                width: 80px;
            }

            .schedule-header-actions {
                width: 100%;
                justify-content: flex-start;
            }

            .btn-action {
                font-size: 0.75rem;
                padding: 0.4rem 0.8rem;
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

                <a href="<?php echo base_url('index.php/admin/jadwal'); ?>" class="list-group-item list-group-item-action active">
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
                <!-- Schedule Header -->
                <div class="schedule-header">
                    <div>
                        <h4><?php echo $kelas_detail->nama_kelas ?? 'Kelas'; ?></h4>
                        <small>
                            <?php echo $semester_detail->nama_semester ?? 'Semester'; ?> - 
                            Tahun Ajaran <?php echo $semester_detail->tahun_ajaran ?? '-'; ?>
                        </small>
                    </div>
                    <div class="schedule-header-actions">
                        <button class="btn-back" onclick="window.location.href='<?php echo base_url('index.php/admin/jadwal'); ?>'">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </button>
                    </div>
                </div>

                <!-- Alerts -->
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

                <!-- Schedule Table -->
                <div class="card shadow mb-4">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="schedule-table">
                                <thead>
                                    <tr>
                                        <th>Waktu</th>
                                        <th>Senin</th>
                                        <th>Selasa</th>
                                        <th>Rabu</th>
                                        <th>Kamis</th>
                                        <th>Jumat</th>
                                    </tr>
                                </thead>
                                <tbody id="scheduleTableBody">
                                    <!-- Will be filled by JavaScript -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Tambah/Edit Jadwal -->
    <div class="modal fade" id="scheduleModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="scheduleModalTitle">
                        <i class="fas fa-calendar-plus"></i> Tambah Jadwal
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form id="scheduleForm" method="POST">
                    <input type="hidden" id="schedule_id" name="id">
                    <input type="hidden" id="schedule_id_kelas" name="id_kelas" value="<?php echo $id_kelas; ?>">
                    <input type="hidden" id="schedule_id_semester" name="id_semester" value="<?php echo $id_semester; ?>">
                    <input type="hidden" id="schedule_hari" name="hari">
                    <input type="hidden" id="schedule_jam_mulai" name="jam_mulai">
                    <input type="hidden" id="schedule_jam_selesai" name="jam_selesai">
                    
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Waktu</label>
                            <input type="text" class="form-control" id="schedule_waktu" readonly>
                        </div>

                        <div class="mb-3">
                            <label for="id_mapel" class="form-label">
                                Mata Pelajaran <span class="text-danger">*</span>
                            </label>
                            <select class="form-select" name="id_mapel" id="id_mapel" required>
                                <option value="">-- Pilih Mata Pelajaran --</option>
                                <?php if(isset($mapel)): ?>
                                    <?php foreach($mapel as $m): ?>
                                        <option value="<?php echo $m->id; ?>" data-kode="<?php echo $m->kode_mapel; ?>">
                                            [<?php echo $m->kode_mapel; ?>] <?php echo $m->nama_mapel; ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                            <small class="text-muted">Pilih mata pelajaran terlebih dahulu untuk auto-suggestion guru</small>
                        </div>

                        <div class="mb-3">
                            <label for="id_guru" class="form-label">
                                Guru Pengajar <span class="text-danger">*</span>
                                <span id="autoSuggestBadge" class="auto-suggest-badge" style="display: none;">
                                    <i class="fas fa-magic"></i> Auto
                                </span>
                            </label>
                            <select class="form-select" name="id_guru" id="id_guru" required>
                                <option value="">-- Pilih Guru --</option>
                                <?php if(isset($guru)): ?>
                                    <?php foreach($guru as $g): ?>
                                       <option value="<?php echo $g->id; ?>" 
                                               data-mapel-id="<?php echo isset($g->id_mapel) && $g->id_mapel ? $g->id_mapel : ''; ?>"
                                               data-nip="<?php echo $g->nip; ?>">
                                           <?php echo $g->nama; ?>
                                           <?php if(isset($g->nama_mapel) && $g->nama_mapel): ?>
                                               (<?php echo $g->nama_mapel; ?>)
                                           <?php endif; ?>
                                       </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                            <small class="text-muted" id="guruHint">Guru akan dipilih otomatis berdasarkan mata pelajaran</small>
                        </div>

                        <div class="mb-3">
                            <label for="ruang_kelas" class="form-label">Ruang Kelas</label>
                            <input type="text" class="form-control" name="ruang_kelas" id="ruang_kelas"
                                   placeholder="Contoh: Lab Komputer 1, Ruang 201">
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
        const scheduleData = <?php echo $jadwal_data ?? '[]'; ?>;
        const currentKelasId = <?php echo $id_kelas; ?>;
        const currentSemesterId = <?php echo $id_semester; ?>;

        // Time slots configuration
        const timeSlots = [
            { start: '07:00:00', end: '07:45:00' },
            { start: '07:45:00', end: '08:30:00' },
            { start: '08:30:00', end: '09:15:00' },
            { start: '09:15:00', end: '09:30:00', isBreak: true, label: 'Istirahat 1' },
            { start: '09:30:00', end: '10:15:00' },
            { start: '10:15:00', end: '11:00:00' },
            { start: '11:00:00', end: '11:45:00' },
            { start: '11:45:00', end: '12:00:00', isBreak: true, label: 'Istirahat 2' },
            { start: '12:00:00', end: '12:45:00' },
            { start: '12:45:00', end: '13:30:00' },
            { start: '13:30:00', end: '14:15:00' },
            { start: '14:15:00', end: '15:00:00' }
        ];

        const days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];

        // Auto-match guru berdasarkan mapel
        document.addEventListener('DOMContentLoaded', function() {
            const mapelSelect = document.getElementById('id_mapel');
            const guruSelect = document.getElementById('id_guru');
            const autoSuggestBadge = document.getElementById('autoSuggestBadge');
            const guruHint = document.getElementById('guruHint');

            mapelSelect.addEventListener('change', function() {
                const selectedMapelId = this.value;
                
                if (!selectedMapelId) {
                    guruSelect.value = '';
                    autoSuggestBadge.style.display = 'none';
                    guruHint.textContent = 'Guru akan dipilih otomatis berdasarkan mata pelajaran';
                    guruHint.className = 'text-muted';
                    return;
                }

                // Cari guru yang mengajar mapel ini
                let matchedGuru = null;
                const guruOptions = guruSelect.options;
                
                for (let i = 1; i < guruOptions.length; i++) {
                    const option = guruOptions[i];
                    const guruMapelId = option.getAttribute('data-mapel-id');
                    
                    if (guruMapelId && guruMapelId == selectedMapelId) {
                        matchedGuru = option;
                        break;
                    }
                }

                if (matchedGuru) {
                    guruSelect.value = matchedGuru.value;
                    autoSuggestBadge.style.display = 'inline-block';
                    guruHint.innerHTML = '<i class="fas fa-check-circle text-success"></i> Guru otomatis dipilih berdasarkan mata pelajaran';
                    guruHint.className = 'text-success';
                } else {
                    guruSelect.value = '';
                    autoSuggestBadge.style.display = 'none';
                    guruHint.innerHTML = '<i class="fas fa-info-circle text-warning"></i> Tidak ada guru yang mengajar mata pelajaran ini, pilih manual';
                    guruHint.className = 'text-warning';
                }
            });

            // Reset badge jika guru dipilih manual
            guruSelect.addEventListener('change', function() {
                const mapelId = mapelSelect.value;
                const selectedOption = this.options[this.selectedIndex];
                const guruMapelId = selectedOption.getAttribute('data-mapel-id');

                if (mapelId && guruMapelId != mapelId) {
                    autoSuggestBadge.style.display = 'none';
                    guruHint.innerHTML = '<i class="fas fa-hand-pointer text-info"></i> Guru dipilih secara manual';
                    guruHint.className = 'text-info';
                }
            });

            // Load schedule table
            loadScheduleTable();
        });

        function loadScheduleTable() {
            const tbody = document.getElementById('scheduleTableBody');
            tbody.innerHTML = '';

            timeSlots.forEach((slot, index) => {
                const row = document.createElement('tr');
                
                // Time cell
                const timeCell = document.createElement('td');
                timeCell.className = 'time-cell';
                const displayStart = slot.start.substring(0, 5);
                const displayEnd = slot.end.substring(0, 5);
                timeCell.textContent = `${displayStart} - ${displayEnd}`;
                row.appendChild(timeCell);

                // Day cells
                if (slot.isBreak) {
                    const breakCell = document.createElement('td');
                    breakCell.className = 'schedule-cell break-time';
                    breakCell.colSpan = 5;
                    breakCell.innerHTML = `<i class="fas fa-coffee"></i> ${slot.label}`;
                    row.appendChild(breakCell);
                } else {
                    days.forEach(day => {
                        const cell = document.createElement('td');
                        cell.className = 'schedule-cell';
                        
                        const schedule = getScheduleForSlot(day, slot.start, slot.end);
                        
                        if (schedule) {
                            cell.classList.add('has-schedule');
                            cell.innerHTML = createScheduleItemHTML(schedule);
                        } else {
                            cell.onclick = () => openScheduleModal(day, slot.start, slot.end);
                            cell.innerHTML = '<div class="add-schedule-icon"><i class="fas fa-plus-circle"></i></div>';
                        }
                        
                        row.appendChild(cell);
                    });
                }

                tbody.appendChild(row);
            });
        }

        function getScheduleForSlot(day, startTime, endTime) {
            return scheduleData.find(s => 
                s.hari === day && s.jam_mulai === startTime && s.jam_selesai === endTime
            );
        }

        function createScheduleItemHTML(schedule) {
            const mapel = schedule.nama_mapel || 'Mata Pelajaran';
            const guru = schedule.nama_guru || 'Guru';
            const ruang = schedule.ruang_kelas || '';
            
            return `
                <div class="schedule-item">
                    <div>
                        <div class="schedule-item-subject" title="${mapel}">${mapel}</div>
                        <div class="schedule-item-teacher" title="${guru}">
                            <i class="fas fa-user"></i> ${guru}
                        </div>
                        ${ruang ? `<div class="schedule-item-room" title="${ruang}"><i class="fas fa-door-open"></i> ${ruang}</div>` : ''}
                    </div>
                    <div class="schedule-item-actions">
                        <button type="button" class="btn-edit-schedule" onclick="editSchedule(${schedule.id}, event)" title="Edit Jadwal">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button type="button" class="btn-delete-schedule" onclick="deleteSchedule(${schedule.id}, event)" title="Hapus Jadwal">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            `;
        }

        function openScheduleModal(day, startTime, endTime, scheduleId = null) {
            const modal = new bootstrap.Modal(document.getElementById('scheduleModal'));
            const form = document.getElementById('scheduleForm');
            
            form.reset();
            document.getElementById('schedule_id').value = '';
            document.getElementById('autoSuggestBadge').style.display = 'none';
            document.getElementById('guruHint').textContent = 'Guru akan dipilih otomatis berdasarkan mata pelajaran';
            document.getElementById('guruHint').className = 'text-muted';
            
            document.getElementById('schedule_hari').value = day;
            document.getElementById('schedule_jam_mulai').value = startTime;
            document.getElementById('schedule_jam_selesai').value = endTime;
            
            const displayStart = startTime.substring(0, 5);
            const displayEnd = endTime.substring(0, 5);
            document.getElementById('schedule_waktu').value = `${day}, ${displayStart} - ${displayEnd}`;
            
            if (scheduleId) {
                document.getElementById('scheduleModalTitle').innerHTML = '<i class="fas fa-edit"></i> Edit Jadwal';
                form.action = '<?php echo base_url('index.php/admin/jadwal_update'); ?>';
                
                const schedule = findScheduleById(scheduleId);
                if (schedule) {
                    document.getElementById('schedule_id').value = scheduleId;
                    document.getElementById('id_mapel').value = schedule.id_mapel;
                    document.getElementById('id_guru').value = schedule.id_guru;
                    document.getElementById('ruang_kelas').value = schedule.ruang_kelas || '';
                }
            } else {
                document.getElementById('scheduleModalTitle').innerHTML = '<i class="fas fa-calendar-plus"></i> Tambah Jadwal';
                form.action = '<?php echo base_url('index.php/admin/jadwal_add'); ?>';
            }
            
            modal.show();
        }

        function findScheduleById(id) {
            return scheduleData.find(s => s.id == id);
        }

        function editSchedule(scheduleId, event) {
            event.stopPropagation();
            const schedule = findScheduleById(scheduleId);
            if (schedule) {
                openScheduleModal(schedule.hari, schedule.jam_mulai, schedule.jam_selesai, scheduleId);
            }
        }

        function deleteSchedule(scheduleId, event) {
            event.stopPropagation();
            if (confirm('Yakin ingin menghapus jadwal ini?')) {
                window.location.href = '<?php echo base_url('index.php/admin/jadwal_delete/'); ?>' + scheduleId;
            }
        }

        // Sidebar toggle
        document.getElementById('sidebarToggleTop')?.addEventListener('click', function() {
            document.getElementById('sidebar-wrapper').classList.toggle('show');
        });
    </script>
</body>
</html>