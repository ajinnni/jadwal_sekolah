<?php
defined('BASEPATH') or exit('No direct script access allowed');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Siswa - Jadwal Sekolah</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Nunito', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: linear-gradient(180deg, #4e73df 10%, #224abe 100%);
            min-height: 100vh;
            padding: 20px 0;
        }

        .register-card {
            max-width: 600px;
            margin: 0 auto;
        }

        .card {
            border: none;
            border-radius: 0.35rem;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(33, 40, 50, 0.15);
            margin-bottom: 2rem;
        }

        .card-body {
            padding: 1.5rem;
        }

        .form-control, .form-select {
            border-radius: 0.35rem;
            border: 1px solid #d1d3e2;
            padding: 0.75rem 1rem;
            font-size: 0.85rem;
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

        .btn-primary {
            background-color: #4e73df;
            border-color: #4e73df;
            padding: 0.75rem 1rem;
            font-size: 0.85rem;
            border-radius: 0.35rem;
        }

        .btn-primary:hover {
            background-color: #2e59d9;
            border-color: #2653d4;
        }

        .btn-secondary {
            background-color: #858796;
            border-color: #858796;
        }

        .header-section {
            background-color: #4e73df;
            color: white;
            padding: 2rem 1.5rem 1rem;
            text-align: center;
            border-radius: 0.35rem 0.35rem 0 0;
        }

        .nis-badge {
            background-color: #f8f9fc;
            border: 1px solid #e3e6f0;
            border-radius: 0.35rem;
            padding: 0.75rem;
            text-align: center;
            font-weight: 700;
            color: #4e73df;
            margin-bottom: 1rem;
        }

        /* OTP Section */
        .otp-section {
            display: none;
            background: #f8f9fc;
            border: 2px solid #4e73df;
            border-radius: 0.35rem;
            padding: 1.5rem;
            margin-top: 1.5rem;
        }

        .otp-section.active {
            display: block;
        }

        .otp-input-group {
            display: flex;
            gap: 0.5rem;
            justify-content: center;
            margin: 1.5rem 0;
        }

        .otp-input {
            width: 50px;
            height: 60px;
            text-align: center;
            font-size: 1.5rem;
            font-weight: 700;
            border: 2px solid #d1d3e2;
            border-radius: 0.35rem;
        }

        .otp-input:focus {
            border-color: #4e73df;
            box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
        }

        .timer {
            text-align: center;
            color: #4e73df;
            font-weight: 600;
            font-size: 1rem;
            margin-bottom: 1rem;
        }

        .testing-box {
            background: #fff3cd;
            border: 1px solid #ffc107;
            border-radius: 0.35rem;
            padding: 0.75rem;
            margin-bottom: 1rem;
            text-align: center;
        }

        .step-indicator {
            display: flex;
            justify-content: center;
            margin-bottom: 1.5rem;
        }

        .step {
            flex: 1;
            text-align: center;
            position: relative;
            padding: 10px;
        }

        .step::before {
            content: '';
            position: absolute;
            top: 15px;
            left: 0;
            right: 0;
            height: 2px;
            background: #e3e6f0;
            z-index: -1;
        }

        .step:first-child::before {
            left: 50%;
        }

        .step:last-child::before {
            right: 50%;
        }

        .step-number {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #e3e6f0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .step.active .step-number {
            background: #4e73df;
            color: white;
        }

        .step.completed .step-number {
            background: #1cc88a;
            color: white;
        }

        .step-label {
            font-size: 0.75rem;
            color: #858796;
        }

        .step.active .step-label {
            color: #4e73df;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="register-card">
            <div class="card">
                <!-- Header -->
                <div class="header-section">
                    <i class="fas fa-user-graduate" style="font-size:2rem;"></i>
                    <h4 class="mb-1">Daftar Siswa Baru</h4>
                    <p class="small mb-0">Lengkapi data dan verifikasi WhatsApp</p>
                </div>

                <div class="card-body">
                    <!-- Step Indicator -->
                    <div class="step-indicator">
                        <div class="step active" id="step1">
                            <div class="step-number">1</div>
                            <div class="step-label">Data Diri</div>
                        </div>
                        <div class="step" id="step2">
                            <div class="step-number">2</div>
                            <div class="step-label">Kirim OTP</div>
                        </div>
                        <div class="step" id="step3">
                            <div class="step-number">3</div>
                            <div class="step-label">Verifikasi</div>
                        </div>
                    </div>

                    <!-- Alert -->
                    <div id="alertBox"></div>

                    <!-- NIS Badge -->
                    <div class="nis-badge">
                        <i class="fas fa-id-card"></i> NIS Anda: <span id="nisDisplay"><?php echo isset($nis_auto) ? $nis_auto : 'S0001'; ?></span>
                    </div>

                    <!-- Form Registrasi -->
                
<form id="registerForm" method="POST" action="<?php echo base_url('index.php/auth/proses_register'); ?>">
                        <input type="hidden" name="nis_auto" value="<?php echo isset($nis_auto) ? $nis_auto : 'S0001'; ?>">

                        <!-- Data Diri Section -->
                        <div id="dataSection">
                            <div class="mb-3">
                                <label class="form-label" for="nama">Nama Lengkap</label>
                                <input type="text" class="form-control" id="nama" name="nama" 
                                       placeholder="Masukkan nama lengkap" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="no_wa">Nomor WhatsApp</label>
                                <input type="tel" class="form-control" id="no_wa" name="no_wa" 
                                       placeholder="Contoh: 628123456789" required>
                                <small class="text-muted">Format: 62 + nomor Anda (tanpa spasi)</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="id_jurusan">Jurusan</label>
                                <select class="form-select" id="id_jurusan" name="id_jurusan" required>
                                    <option value="">-- Pilih Jurusan --</option>
                                    <?php if(isset($jurusan) && $jurusan): ?>
                                        <?php foreach($jurusan as $j): ?>
                                            <option value="<?php echo $j->id; ?>">
                                                <?php echo $j->nama_jurusan; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="id_kelas">Kelas</label>
                                <select class="form-select" id="id_kelas" name="id_kelas" required>
                                    <option value="">-- Pilih Kelas --</option>
                                    <?php if(isset($kelas) && $kelas): ?>
                                        <?php foreach($kelas as $k): ?>
                                            <option value="<?php echo $k->id; ?>">
                                                <?php echo $k->nama_kelas; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="alamat">Alamat (Opsional)</label>
                                <textarea class="form-control" id="alamat" name="alamat" rows="2" 
                                          placeholder="Masukkan alamat lengkap"></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="password">Password</label>
                                <input type="password" class="form-control" id="password" name="password" 
                                       placeholder="Minimal 6 karakter" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="password_confirm">Konfirmasi Password</label>
                                <input type="password" class="form-control" id="password_confirm" 
                                       name="password_confirm" placeholder="Ulangi password" required>
                            </div>

                            <div class="mb-3 form-check">
                                <input type="checkbox" class="form-check-input" id="agree" required>
                                <label class="form-check-label small" for="agree">
                                    Saya setuju dengan Syarat & Ketentuan
                                </label>
                            </div>

                            <div class="d-grid">
                                <button type="button" class="btn btn-primary" onclick="sendOTP()">
                                    <i class="fas fa-paper-plane"></i> Kirim Kode OTP
                                </button>
                            </div>
                        </div>

                        <!-- OTP Section -->
                        <div class="otp-section" id="otpSection">
                            <h5 class="text-center mb-3">
                                <i class="fas fa-mobile-alt"></i> Verifikasi WhatsApp
                            </h5>
                            <p class="text-center text-muted small mb-0">
                                Kode OTP telah dikirim ke WhatsApp Anda
                            </p>

                            <!-- Testing Mode -->
                            <div class="testing-box" id="testingBox" style="display:none;">
                                <i class="fas fa-code"></i> <strong>Testing Mode</strong><br>
                                Kode OTP: <strong id="otpDisplay"></strong>
                            </div>

                            <div class="timer">
                                <i class="far fa-clock"></i> Berlaku <span id="timer">10:00</span>
                            </div>

                            <div class="otp-input-group">
                                <input type="text" class="otp-input" maxlength="1" data-index="0">
                                <input type="text" class="otp-input" maxlength="1" data-index="1">
                                <input type="text" class="otp-input" maxlength="1" data-index="2">
                                <input type="text" class="otp-input" maxlength="1" data-index="3">
                                <input type="text" class="otp-input" maxlength="1" data-index="4">
                                <input type="text" class="otp-input" maxlength="1" data-index="5">
                            </div>

                            <div class="d-grid gap-2">
                                <button type="button" class="btn btn-primary" onclick="verifyOTP()">
                                    <i class="fas fa-check-circle"></i> Verifikasi & Daftar
                                </button>
                                <button type="button" class="btn btn-outline-secondary btn-sm" onclick="resendOTP()">
                                    <i class="fas fa-redo"></i> Kirim Ulang OTP
                                </button>
                            </div>
                        </div>

                        <hr class="mt-3">
                        <div class="text-center">
                            <a href="<?php echo base_url('auth/login'); ?>" class="btn btn-link text-muted">
                                <i class="fas fa-arrow-left"></i> Kembali ke Login
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
    const baseUrl = '<?php echo base_url(); ?>';
    let timeLeft = 600;
    let timerInterval = null;

    // OTP Input Handler
    const otpInputs = document.querySelectorAll('.otp-input');
    
    otpInputs.forEach((input, index) => {
        input.addEventListener('input', function() {
            if (this.value.length === 1 && index < 5) {
                otpInputs[index + 1].focus();
            }
        });
        
        input.addEventListener('keydown', function(e) {
            if (e.key === 'Backspace' && !this.value && index > 0) {
                otpInputs[index - 1].focus();
            }
        });
        
        input.addEventListener('keypress', function(e) {
            if (!/[0-9]/.test(e.key)) {
                e.preventDefault();
            }
        });
    });

    // Send OTP
    function sendOTP(event) {
        if (event) event.preventDefault();
        
        const nama = document.getElementById('nama').value.trim();
        const no_wa = document.getElementById('no_wa').value.trim();
        const id_jurusan = document.getElementById('id_jurusan').value;
        const id_kelas = document.getElementById('id_kelas').value;
        const password = document.getElementById('password').value;
        const password_confirm = document.getElementById('password_confirm').value;
        const agree = document.getElementById('agree').checked;

        if (!nama || nama.length < 3) {
            showAlert('Nama minimal 3 karakter', 'danger');
            return;
        }

        if (!no_wa || !/^62[0-9]{9,13}$/.test(no_wa)) {
            showAlert('Format nomor WhatsApp salah. Contoh: 628123456789', 'danger');
            return;
        }

        if (!id_jurusan) {
            showAlert('Pilih jurusan terlebih dahulu', 'danger');
            return;
        }

        if (!id_kelas) {
            showAlert('Pilih kelas terlebih dahulu', 'danger');
            return;
        }

        if (!password || password.length < 6) {
            showAlert('Password minimal 6 karakter', 'danger');
            return;
        }

        if (password !== password_confirm) {
            showAlert('Password tidak sama', 'danger');
            return;
        }

        if (!agree) {
            showAlert('Setujui syarat & ketentuan terlebih dahulu', 'danger');
            return;
        }

        const formData = new FormData();
        formData.append('nama', nama);
        formData.append('no_wa', no_wa);
        
        fetch(baseUrl + 'index.php/auth/send_otp_register', {
            method: 'POST',
            body: formData
        })
        .then(response => {
            console.log('Response status:', response.status);
            return response.json();
        })
        .then(data => {
            console.log('Response data:', data);
            
            if (data.success) {
                document.getElementById('dataSection').style.display = 'none';
                document.getElementById('otpSection').classList.add('active');
                
                document.getElementById('step1').classList.add('completed');
                document.getElementById('step2').classList.add('active');
                
                if (data.otp_testing) {
                    document.getElementById('testingBox').style.display = 'block';
                    document.getElementById('otpDisplay').textContent = data.otp_testing;
                }
                
                showAlert(data.message, 'success');
                startTimer();
                otpInputs[0].focus();
            } else {
                showAlert(data.message || 'Gagal mengirim OTP', 'danger');
            }
        })
        .catch(error => {
            console.error('Fetch error:', error);
            showAlert('Terjadi kesalahan: ' + error.message, 'danger');
        });
    }

    // Verify OTP
    function verifyOTP(event) {
        if (event) event.preventDefault();
        
        let otp = '';
        otpInputs.forEach(input => {
            otp += input.value;
        });

        if (otp.length !== 6) {
            showAlert('Masukkan 6 digit kode OTP', 'danger');
            return;
        }

        console.log('Verifying OTP:', otp);

        const formData = new FormData();
        formData.append('otp', otp);

        fetch(baseUrl + 'index.php/auth/verify_otp_register', {
            method: 'POST',
            body: formData
        })
        .then(response => {
            console.log('Verify response status:', response.status);
            return response.json();
        })
        .then(data => {
            console.log('Verify response data:', data);
            
            if (data.success) {
                document.getElementById('step2').classList.add('completed');
                document.getElementById('step3').classList.add('active');
                
                showAlert('Verifikasi berhasil! Menyimpan data ke database...', 'success');
                
                setTimeout(() => {
                    console.log('Submitting form to database...');
                    document.getElementById('registerForm').submit();
                }, 2000);
            } else {
                showAlert(data.message || 'Kode OTP salah', 'danger');
                otpInputs.forEach(input => input.value = '');
                otpInputs[0].focus();
            }
        })
        .catch(error => {
            console.error('Verify error:', error);
            showAlert('Terjadi kesalahan: ' + error.message, 'danger');
        });
    }

    // Resend OTP
    function resendOTP(event) {
        if (event) event.preventDefault();
        
        const nama = document.getElementById('nama').value;
        const no_wa = document.getElementById('no_wa').value;

        const formData = new FormData();
        formData.append('nama', nama);
        formData.append('no_wa', no_wa);

        fetch(baseUrl + 'index.php/auth/resend_otp_register', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                if (data.otp_testing) {
                    document.getElementById('otpDisplay').textContent = data.otp_testing;
                }
                showAlert('OTP berhasil dikirim ulang', 'success');
                
                clearInterval(timerInterval);
                timeLeft = 600;
                startTimer();
                
                otpInputs.forEach(input => input.value = '');
                otpInputs[0].focus();
            } else {
                showAlert(data.message || 'Gagal mengirim ulang OTP', 'danger');
            }
        })
        .catch(error => {
            console.error('Resend error:', error);
            showAlert('Terjadi kesalahan: ' + error.message, 'danger');
        });
    }

    // Timer
    function startTimer() {
        timerInterval = setInterval(() => {
            timeLeft--;
            const minutes = Math.floor(timeLeft / 60);
            const seconds = timeLeft % 60;
            
            document.getElementById('timer').textContent = 
                `${minutes}:${seconds < 10 ? '0' : ''}${seconds}`;
            
            if (timeLeft <= 0) {
                clearInterval(timerInterval);
                document.getElementById('timer').textContent = 'Kadaluarsa';
                showAlert('Kode OTP kadaluarsa. Silakan kirim ulang.', 'warning');
            }
        }, 1000);
    }

    // Show Alert
    function showAlert(message, type) {
        const alertBox = document.getElementById('alertBox');
        alertBox.innerHTML = `
            <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                <i class="fas fa-${type === 'success' ? 'check' : 'exclamation'}-circle"></i>
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;
        
        window.scrollTo({top: 0, behavior: 'smooth'});
    }
    </script>
</body>
</html>
</body>
</html>