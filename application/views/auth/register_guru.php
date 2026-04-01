<?php
defined('BASEPATH') or exit('No direct script access allowed');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Guru - Jadwal Sekolah</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Nunito', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: linear-gradient(180deg, #1cc88a 10%, #13855c 100%);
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

        .card-header {
            background-color: #1cc88a;
            color: white;
            padding: 1rem 1.5rem;
            border-bottom: none;
        }

        .card-header h5 {
            margin: 0;
            font-size: 1.1rem;
            font-weight: 700;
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
            border-color: #a8e6cf;
            box-shadow: 0 0 0 0.2rem rgba(28, 200, 138, 0.25);
        }

        .form-label {
            font-size: 0.85rem;
            font-weight: 600;
            color: #5a5c69;
            margin-bottom: 0.5rem;
        }

        .btn-success {
            background-color: #1cc88a;
            border-color: #1cc88a;
            padding: 0.75rem 1rem;
            font-size: 0.85rem;
            border-radius: 0.35rem;
        }

        .btn-success:hover {
            background-color: #17a673;
            border-color: #17a673;
        }

        .btn-secondary {
            background-color: #858796;
            border-color: #858796;
            padding: 0.75rem 1rem;
            font-size: 0.85rem;
            border-radius: 0.35rem;
        }

        .btn-secondary:hover {
            background-color: #6e707e;
            border-color: #6e707e;
        }

        .text-success {
            color: #1cc88a !important;
        }

        .small {
            font-size: 0.875rem;
        }

        .alert {
            border-radius: 0.35rem;
            font-size: 0.85rem;
        }

        .logo-text {
            font-size: 1.5rem;
            font-weight: 700;
            color: #fff;
        }

        .logo-icon {
            color: #fff;
            font-size: 2rem;
        }

        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #858796;
            border: none;
            background: none;
            padding: 0.5rem;
        }

        .toggle-password:hover {
            color: #1cc88a;
        }

        .password-wrapper {
            position: relative;
        }

        .otp-section {
            display: none;
            margin-top: 1.5rem;
            padding: 1.5rem;
            background: #f8f9fc;
            border-radius: 0.35rem;
            border: 1px solid #e3e6f0;
        }

        .otp-section.active {
            display: block;
        }

        .otp-header {
            text-align: center;
            margin-bottom: 1rem;
        }

        .otp-header h6 {
            color: #1cc88a;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .otp-input-group {
            display: flex;
            gap: 0.5rem;
            justify-content: center;
            margin: 1rem 0;
        }

        .otp-input {
            width: 50px;
            height: 50px;
            text-align: center;
            font-size: 1.5rem;
            font-weight: 700;
            border: 1px solid #d1d3e2;
            border-radius: 0.35rem;
        }

        .otp-input:focus {
            border-color: #1cc88a;
            box-shadow: 0 0 0 0.2rem rgba(28, 200, 138, 0.25);
        }

        .otp-timer {
            text-align: center;
            color: #1cc88a;
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 1rem;
        }

        .nip-badge {
            background-color: #f8f9fc;
            border: 1px solid #e3e6f0;
            border-radius: 0.35rem;
            padding: 0.75rem;
            text-align: center;
            font-weight: 700;
            color: #1cc88a;
            margin-bottom: 1rem;
        }

        .header-section {
            background-color: #1cc88a;
            color: white;
            padding: 2rem 1.5rem 1rem;
            text-align: center;
            border-radius: 0.35rem 0.35rem 0 0;
        }

        .form-check-input:checked {
            background-color: #1cc88a;
            border-color: #1cc88a;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="register-card">
            <div class="card">
                <!-- Header -->
                <div class="header-section">
                    <i class="fas fa-chalkboard-teacher logo-icon mb-2"></i>
                    <h4 class="mb-1">Daftar Guru Baru</h4>
                    <p class="small mb-0">Silakan lengkapi data diri Anda</p>
                </div>

                <div class="card-body">
                    <!-- Alert -->
                    <div id="globalAlert"></div>

                    <!-- Form -->
                    <form id="registerForm">
                        <!-- NIP Badge -->
                        <div class="nip-badge">
                            <i class="fas fa-id-badge"></i> NIP Anda: <span id="nipDisplay">G0001</span>
                        </div>

                        <!-- Nama -->
                        <div class="mb-3">
                            <label class="form-label" for="nama">Nama Lengkap</label>
                            <input type="text" class="form-control" id="nama" name="nama" 
                                   placeholder="Masukkan nama lengkap" required>
                            <div class="invalid-feedback" id="namaError"></div>
                        </div>

                        <!-- Email -->
                        <div class="mb-3">
                            <label class="form-label" for="email">Email</label>
                            <input type="email" class="form-control" id="email" name="email" 
                                   placeholder="contoh@email.com">
                            <small class="text-muted">Email opsional</small>
                            <div class="invalid-feedback" id="emailError"></div>
                        </div>

                        <!-- No WhatsApp -->
                        <div class="mb-3">
                            <label class="form-label" for="no_wa">Nomor WhatsApp</label>
                            <input type="tel" class="form-control" id="no_wa" name="no_wa" 
                                   placeholder="Contoh: 628123456789" required>
                            <small class="text-muted">Format: 62 + nomor Anda (tanpa spasi)</small>
                            <div class="invalid-feedback" id="no_waError"></div>
                        </div>

                        <!-- Button Kirim OTP -->
                        <div class="mb-3" id="sendOtpContainer">
                            <button type="button" class="btn btn-success w-100" onclick="sendOtp()">
                                <i class="fas fa-paper-plane"></i> Kirim Kode OTP
                            </button>
                            <small class="text-muted d-block text-center mt-2">
                                Kode verifikasi akan dikirim ke WhatsApp Anda
                            </small>
                        </div>

                        <!-- OTP Section -->
                        <div class="otp-section" id="otpSection">
                            <div class="otp-header">
                                <h6><i class="fas fa-mobile-alt"></i> Verifikasi OTP</h6>
                                <p class="small text-muted mb-0">Kode telah dikirim ke WhatsApp Anda</p>
                            </div>

                            <div class="otp-timer">
                                <i class="far fa-clock"></i> Berlaku <span id="otpTimer">10:00</span>
                            </div>

                            <div class="otp-input-group">
                                <input type="text" class="otp-input" maxlength="1" data-position="0">
                                <input type="text" class="otp-input" maxlength="1" data-position="1">
                                <input type="text" class="otp-input" maxlength="1" data-position="2">
                                <input type="text" class="otp-input" maxlength="1" data-position="3">
                                <input type="text" class="otp-input" maxlength="1" data-position="4">
                                <input type="text" class="otp-input" maxlength="1" data-position="5">
                            </div>
                            <div class="invalid-feedback text-center" id="otpCodeError"></div>

                            <div class="text-center mt-3">
                                <button type="button" class="btn btn-sm btn-outline-success" id="resendBtn" onclick="resendOtp()">
                                    <i class="fas fa-redo"></i> Kirim Ulang OTP
                                </button>
                            </div>
                        </div>

                        <!-- Mata Pelajaran -->
                        <div class="mb-3">
                            <label class="form-label" for="id_mapel">Mata Pelajaran</label>
                            <select class="form-select" id="id_mapel" name="id_mapel[]" multiple size="5" required>
                                <?php if(isset($mapel) && $mapel): ?>
                                    <?php foreach($mapel as $m): ?>
                                        <option value="<?php echo $m->id; ?>">
                                            <?php echo $m->nama_mapel; ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                            <small class="text-muted">Tekan Ctrl (Windows) atau Cmd (Mac) untuk memilih lebih dari satu</small>
                            <div class="invalid-feedback" id="id_mapelError"></div>
                        </div>

                        <!-- Password -->
                        <div class="mb-3">
                            <label class="form-label" for="password">Password</label>
                            <div class="password-wrapper">
                                <input type="password" class="form-control" id="password" name="password" 
                                       placeholder="Minimal 8 karakter" required>
                                <button type="button" class="toggle-password" onclick="togglePassword('password')">
                                    <i class="far fa-eye" id="toggleIconPass"></i>
                                </button>
                            </div>
                            <small class="text-muted">Kombinasi huruf dan angka, minimal 8 karakter</small>
                            <div class="invalid-feedback" id="passwordError"></div>
                        </div>

                        <!-- Konfirmasi Password -->
                        <div class="mb-3">
                            <label class="form-label" for="password_confirm">Konfirmasi Password</label>
                            <div class="password-wrapper">
                                <input type="password" class="form-control" id="password_confirm" name="password_confirm" 
                                       placeholder="Ulangi password" required>
                                <button type="button" class="toggle-password" onclick="togglePassword('password_confirm')">
                                    <i class="far fa-eye" id="toggleIconConfirm"></i>
                                </button>
                            </div>
                            <div class="invalid-feedback" id="password_confirmError"></div>
                        </div>

                        <!-- Terms -->
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="agree" name="agree" required>
                            <label class="form-check-label small" for="agree">
                                Saya setuju dengan Syarat & Ketentuan
                            </label>
                            <div class="invalid-feedback" id="agreeError"></div>
                        </div>

                        <!-- Buttons -->
                        <div class="d-grid gap-2">
                            <button type="button" class="btn btn-success" id="submitBtn" onclick="handleSubmit()">
                                <i class="fas fa-user-check"></i> <span id="submitText">Daftar Sekarang</span>
                            </button>
                            <a href="<?php echo base_url('index.php/auth/login'); ?>" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Kembali ke Login
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Success Message (Hidden) -->
            <div class="card" id="successCard" style="display:none;">
                <div class="card-body text-center py-5">
                    <i class="fas fa-check-circle text-success" style="font-size: 4rem;"></i>
                    <h4 class="mt-3">Berhasil Terdaftar!</h4>
                    <p class="text-muted">Akun guru Anda telah berhasil dibuat. Silakan login untuk melanjutkan.</p>
                    <a href="<?php echo base_url('index.php/auth/login'); ?>" class="btn btn-success mt-3">
                        <i class="fas fa-sign-in-alt"></i> Login Sekarang
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        const baseUrl = '<?php echo base_url(); ?>';
        let otpSent = false;
        let otpTimerInterval = null;

        function togglePassword(fieldId) {
            const field = document.getElementById(fieldId);
            const icon = fieldId === 'password' ? document.getElementById('toggleIconPass') : document.getElementById('toggleIconConfirm');
            
            if (field.type === 'password') {
                field.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                field.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        function sendOtp() {
            const nama = document.getElementById('nama').value.trim();
            const no_wa = document.getElementById('no_wa').value.trim();

            if (!nama || nama.length < 3) {
                showAlert('Nama minimal 3 karakter', 'danger');
                return;
            }

            if (!no_wa || !/^62[0-9]{9,12}$/.test(no_wa)) {
                showAlert('Format nomor WhatsApp salah. Gunakan 62xxxxx', 'danger');
                return;
            }

            // Show OTP section
            document.getElementById('otpSection').classList.add('active');
            document.getElementById('sendOtpContainer').style.display = 'none';
            document.getElementById('submitText').textContent = 'Verifikasi & Daftar';
            
            otpSent = true;
            startOtpTimer();
            showAlert('Kode OTP telah dikirim ke WhatsApp Anda!', 'success');

            // TODO: Implement actual OTP sending via AJAX
        }

        function handleSubmit() {
            // Validation
            if (!otpSent) {
                showAlert('Silakan kirim kode OTP terlebih dahulu', 'danger');
                return;
            }

            const otpCode = getOtpCode();
            if (otpCode.length !== 6) {
                showAlert('Masukkan 6 digit kode OTP', 'danger');
                return;
            }

            const mapel = Array.from(document.getElementById('id_mapel').selectedOptions);
            if (mapel.length === 0) {
                showAlert('Pilih minimal 1 mata pelajaran', 'danger');
                return;
            }

            // Show success
            document.querySelector('.register-card > .card').style.display = 'none';
            document.getElementById('successCard').style.display = 'block';
        }

        function resendOtp() {
            showAlert('Kode OTP baru telah dikirim!', 'success');
            startOtpTimer();
        }

        function startOtpTimer() {
            let timeLeft = 600; // 10 minutes
            otpTimerInterval = setInterval(() => {
                timeLeft--;
                const minutes = Math.floor(timeLeft / 60);
                const seconds = timeLeft % 60;
                document.getElementById('otpTimer').textContent = 
                    `${minutes}:${seconds < 10 ? '0' : ''}${seconds}`;

                if (timeLeft <= 0) {
                    clearInterval(otpTimerInterval);
                    document.getElementById('otpTimer').textContent = 'Kadaluarsa';
                    showAlert('Kode OTP telah kadaluarsa. Silakan kirim ulang.', 'danger');
                }
            }, 1000);
        }

        function getOtpCode() {
            let code = '';
            document.querySelectorAll('.otp-input').forEach(input => {
                code += input.value;
            });
            return code;
        }

        // OTP input handling
        document.querySelectorAll('.otp-input').forEach((input, index) => {
            input.addEventListener('input', function(e) {
                if (!/^\d*$/.test(this.value)) {
                    this.value = '';
                    return;
                }
                
                if (this.value.length === 1 && index < 5) {
                    document.querySelectorAll('.otp-input')[index + 1].focus();
                }
            });

            input.addEventListener('keydown', function(e) {
                if (e.key === 'Backspace' && !this.value && index > 0) {
                    document.querySelectorAll('.otp-input')[index - 1].focus();
                }
            });
        });

        function showAlert(message, type = 'danger') {
            const alertDiv = document.getElementById('globalAlert');
            alertDiv.innerHTML = `
                <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                    <i class="fas fa-${type === 'success' ? 'check' : 'exclamation'}-circle"></i>
                    ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            `;
            setTimeout(() => {
                alertDiv.innerHTML = '';
            }, 5000);
        }
    </script>
</body>
</html>