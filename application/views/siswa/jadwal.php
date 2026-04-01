<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Pelajaran - Portal Siswa</title>
    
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

        /* Schedule Header */
        .schedule-header {
            background: linear-gradient(135deg, #36b9cc 0%, #258391 100%);
            color: white;
            padding: 1.5rem;
            border-radius: 0.5rem;
            margin-bottom: 1.5rem;
            text-align: center;
        }

        .schedule-header h4 {
            margin: 0 0 0.5rem 0;
            font-weight: 700;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 0.5rem;
            justify-content: center;
            margin-top: 1rem;
            flex-wrap: wrap;
        }

        .btn-action {
            background: white;
            color: #36b9cc;
            border: 2px solid white;
            padding: 0.5rem 1.5rem;
            border-radius: 0.35rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-action:hover {
            background: rgba(255, 255, 255, 0.9);
            transform: translateY(-2px);
        }

        /* Schedule Table */
        .schedule-table {
            width: 100%;
            font-size: 0.8rem;
            background: white;
            table-layout: fixed;
        }

        .schedule-table th {
            background-color: #36b9cc;
            color: white;
            font-weight: 700;
            text-align: center;
            padding: 0.75rem 0.5rem;
            border: 1px solid #258391;
        }

        .schedule-table td {
            border: 1px solid #e3e6f0;
            padding: 0.5rem;
            vertical-align: top;
            min-height: 80px;
        }

        .time-cell {
            background-color: #f8f9fc;
            font-weight: 600;
            text-align: center;
            width: 100px;
            font-size: 0.75rem;
        }

        .schedule-cell {
            background-color: white;
        }

        .schedule-cell.has-schedule {
            background-color: #e8f8fb;
        }

        .schedule-cell.break-time {
            background-color: #fff3cd;
            text-align: center;
            font-weight: 600;
            color: #856404;
        }

        .schedule-item {
            padding: 0.5rem;
            background: linear-gradient(135deg, #36b9cc 0%, #258391 100%);
            color: white;
            border-radius: 0.35rem;
            font-size: 0.75rem;
            line-height: 1.4;
        }

        .schedule-item-subject {
            font-weight: 700;
            margin-bottom: 0.25rem;
            font-size: 0.8rem;
        }

        .schedule-item-teacher {
            font-size: 0.7rem;
            opacity: 0.95;
            margin-bottom: 0.15rem;
        }

        .schedule-item-room {
            font-size: 0.7rem;
            opacity: 0.95;
        }

        /* Sidebar divider */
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

            .schedule-table {
                font-size: 0.7rem;
            }

            .time-cell {
                width: 80px;
            }

            .action-buttons {
                flex-direction: column;
            }

            .btn-action {
                width: 100%;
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

                <a href="<?php echo base_url('index.php/siswa/jadwal'); ?>" class="list-group-item list-group-item-action active">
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
                <!-- Schedule Header -->
                <div class="schedule-header">
                    <h4><i class="fas fa-calendar-week"></i> Jadwal Pelajaran</h4>
                    <p>Kelas: <?php echo isset($siswa) && isset($siswa->nama_kelas) ? $siswa->nama_kelas : '-'; ?></p>
                    
                    <div class="action-buttons">
                        <button class="btn-action" onclick="window.print()">
                            <i class="fas fa-print"></i> Print Jadwal
                        </button>
                        <button class="btn-action" onclick="downloadPDF()">
                            <i class="fas fa-file-pdf"></i> Download PDF
                        </button>
                        <a href="<?php echo base_url('index.php/siswa/share_jadwal_wa'); ?>" 
                            class="btn-action">
                            <i class="fab fa-whatsapp"></i> Share via WA
                        </a>
                    </div>
                </div>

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
                                <tbody>
                                    <?php if(isset($jadwal_data) && !empty($jadwal_data)): ?>
                                        <?php
                                        $time_slots = [
                                            ['start' => '07:00:00', 'end' => '07:45:00'],
                                            ['start' => '07:45:00', 'end' => '08:30:00'],
                                            ['start' => '08:30:00', 'end' => '09:15:00'],
                                            ['start' => '09:15:00', 'end' => '09:30:00', 'isBreak' => true, 'label' => 'Istirahat 1'],
                                            ['start' => '09:30:00', 'end' => '10:15:00'],
                                            ['start' => '10:15:00', 'end' => '11:00:00'],
                                            ['start' => '11:00:00', 'end' => '11:45:00'],
                                            ['start' => '11:45:00', 'end' => '12:00:00', 'isBreak' => true, 'label' => 'Istirahat 2'],
                                            ['start' => '12:00:00', 'end' => '12:45:00'],
                                            ['start' => '12:45:00', 'end' => '13:30:00'],
                                            ['start' => '13:30:00', 'end' => '14:15:00'],
                                            ['start' => '14:15:00', 'end' => '15:00:00']
                                        ];
                                        $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
                                        ?>
                                        
                                        <?php foreach($time_slots as $slot): ?>
                                            <tr>
                                                <td class="time-cell">
                                                    <?php echo substr($slot['start'], 0, 5); ?> - <?php echo substr($slot['end'], 0, 5); ?>
                                                </td>
                                                
                                                <?php if(isset($slot['isBreak']) && $slot['isBreak']): ?>
                                                    <td colspan="5" class="schedule-cell break-time">
                                                        <i class="fas fa-coffee"></i> <?php echo $slot['label']; ?>
                                                    </td>
                                                <?php else: ?>
                                                    <?php foreach($days as $day): ?>
                                                        <?php
                                                        $found = false;
                                                        foreach($jadwal_data as $jadwal) {
                                                            if($jadwal->hari == $day && 
                                                               $jadwal->jam_mulai == $slot['start'] && 
                                                               $jadwal->jam_selesai == $slot['end']) {
                                                                $found = $jadwal;
                                                                break;
                                                            }
                                                        }
                                                        ?>
                                                        <td class="schedule-cell <?php echo $found ? 'has-schedule' : ''; ?>">
                                                            <?php if($found): ?>
                                                                <div class="schedule-item">
                                                                    <div class="schedule-item-subject">
                                                                        <?php echo $found->nama_mapel; ?>
                                                                    </div>
                                                                    <div class="schedule-item-teacher">
                                                                        <i class="fas fa-user"></i> <?php echo $found->nama_guru; ?>
                                                                    </div>
                                                                    <?php if(isset($found->ruang_kelas) && $found->ruang_kelas): ?>
                                                                        <div class="schedule-item-room">
                                                                            <i class="fas fa-door-open"></i> <?php echo $found->ruang_kelas; ?>
                                                                        </div>
                                                                    <?php endif; ?>
                                                                </div>
                                                            <?php else: ?>
                                                                <div style="text-align: center; color: #ccc;">-</div>
                                                            <?php endif; ?>
                                                        </td>
                                                    <?php endforeach; ?>
                                                <?php endif; ?>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="6" class="text-center py-5">
                                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                                <p class="text-muted">Belum ada jadwal untuk kelas Anda</p>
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

    <!-- jsPDF Library -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.31/jspdf.plugin.autotable.min.js"></script>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const kelasName = '<?php echo isset($siswa) && isset($siswa->nama_kelas) ? $siswa->nama_kelas : 'Kelas'; ?>';
        const jadwalData = <?php echo isset($jadwal_data) ? json_encode($jadwal_data) : '[]'; ?>;

        // Sidebar toggle
        document.getElementById('sidebarToggleTop')?.addEventListener('click', function() {
            document.getElementById('sidebar-wrapper').classList.toggle('show');
        });

        // Download PDF Function
        function downloadPDF() {
            const { jsPDF } = window.jspdf;
            const doc = new jsPDF('l', 'mm', 'a4');
            
            doc.setFontSize(18);
            doc.setFont(undefined, 'bold');
            doc.text('JADWAL PELAJARAN', 148, 15, { align: 'center' });
            
            doc.setFontSize(14);
            doc.text(`Kelas: ${kelasName}`, 148, 23, { align: 'center' });
            
            doc.setFontSize(10);
            doc.setFont(undefined, 'normal');
            doc.text(`Dicetak: ${new Date().toLocaleDateString('id-ID')}`, 148, 29, { align: 'center' });
            
            const days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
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
            
            const tableData = [];
            
            timeSlots.forEach(slot => {
                if (slot.isBreak) {
                    const row = [
                        `${slot.start.substring(0, 5)} - ${slot.end.substring(0, 5)}`,
                        { content: slot.label, colSpan: 5, styles: { halign: 'center', fillColor: [255, 243, 205], fontStyle: 'bold' } }
                    ];
                    tableData.push(row);
                } else {
                    const row = [`${slot.start.substring(0, 5)} - ${slot.end.substring(0, 5)}`];
                    
                    days.forEach(day => {
                        const schedule = jadwalData.find(s => 
                            s.hari === day && s.jam_mulai === slot.start && s.jam_selesai === slot.end
                        );
                        
                        if (schedule) {
                            let cellText = `${schedule.nama_mapel}\n${schedule.nama_guru}`;
                            if (schedule.ruang_kelas) {
                                cellText += `\n${schedule.ruang_kelas}`;
                            }
                            row.push(cellText);
                        } else {
                            row.push('-');
                        }
                    });
                    
                    tableData.push(row);
                }
            });
            
            doc.autoTable({
                startY: 35,
                head: [['Waktu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat']],
                body: tableData,
                theme: 'grid',
                headStyles: {
                    fillColor: [54, 185, 204],
                    textColor: 255,
                    fontStyle: 'bold',
                    halign: 'center'
                },
                bodyStyles: {
                    fontSize: 9,
                    cellPadding: 3
                },
                columnStyles: {
                    0: { cellWidth: 30, halign: 'center', fontStyle: 'bold' },
                    1: { cellWidth: 48 },
                    2: { cellWidth: 48 },
                    3: { cellWidth: 48 },
                    4: { cellWidth: 48 },
                    5: { cellWidth: 48 }
                },
                didParseCell: function(data) {
                    if (data.section === 'body' && data.column.index > 0 && data.cell.text[0] !== '-') {
                        data.cell.styles.fillColor = [232, 248, 251];
                    }
                }
            });
            
            const pageCount = doc.internal.getNumberOfPages();
            for (let i = 1; i <= pageCount; i++) {
                doc.setPage(i);
                doc.setFontSize(8);
                doc.text(
                    `Halaman ${i} dari ${pageCount}`,
                    148,
                    doc.internal.pageSize.height - 10,
                    { align: 'center' }
                );
            }
            
            const fileName = `Jadwal_${kelasName.replace(/\s+/g, '_')}_${new Date().getTime()}.pdf`;
            doc.save(fileName);
        }

        // Share to WhatsApp
       // Share to WhatsApp - Kirim otomatis via Fonnte
       // Share to WhatsApp - Redirect ke controller untuk kirim otomatis via Fonnte
        function shareToWhatsApp() {
            if (confirm('Kirim jadwal ke WhatsApp Anda?')) {
                window.location.href = '<?php echo base_url('index.php/siswa/share_jadwal_wa'); ?>';
            }
        }
    </script>
</body>
</html>