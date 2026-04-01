<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Fonnte API</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0"><i class="fas fa-vial"></i> Test Fonnte API</h4>
                    </div>
                    <div class="card-body">
                        <form action="<?php echo base_url('index.php/siswa/test_send_jadwal'); ?>" method="POST">
                            <div class="mb-3">
                                <label class="form-label">Nomor WhatsApp</label>
                                <input type="text" class="form-control" name="no_wa" 
                                       value="6283824032436" placeholder="628xxxxxxxxx">
                                <small class="text-muted">Format: 62 + nomor (tanpa 0 di depan)</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Pesan</label>
                                <textarea class="form-control" name="message" rows="5">📚 *TEST JADWAL*

Ini adalah test kirim jadwal.
Jika terkirim, berarti sistem berfungsi dengan baik.

_Dikirim: <?php echo date('d/m/Y H:i:s'); ?>_</textarea>
                            </div>

                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-paper-plane"></i> Kirim Test
                            </button>
                            
                            <a href="<?php echo base_url('index.php/siswa/jadwal'); ?>" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                        </form>

                        <?php if(isset($result)): ?>
                            <hr>
                            <h5>Hasil Test:</h5>
                            
                            <?php if($result['success']): ?>
                                <div class="alert alert-success">
                                    <i class="fas fa-check-circle"></i> <strong>BERHASIL!</strong><br>
                                    <?php echo $result['message']; ?>
                                </div>
                            <?php else: ?>
                                <div class="alert alert-danger">
                                    <i class="fas fa-times-circle"></i> <strong>GAGAL!</strong><br>
                                    <?php echo $result['message']; ?>
                                </div>
                            <?php endif; ?>

                            <details class="mt-3">
                                <summary class="btn btn-sm btn-outline-secondary">Lihat Detail Response</summary>
                                <pre class="mt-2 p-3 bg-dark text-white rounded"><?php echo print_r($result, true); ?></pre>
                            </details>
                        <?php endif; ?>

                        <hr>
                        <div class="alert alert-info">
                            <h6><i class="fas fa-info-circle"></i> Checklist Debugging:</h6>
                            <ul class="mb-0">
                                <li>✅ Token Fonnte valid?</li>
                                <li>✅ Device WhatsApp connected?</li>
                                <li>✅ Kuota Fonnte masih ada?</li>
                                <li>✅ Nomor WA format benar (62xxx)?</li>
                                <li>✅ cURL enabled di PHP?</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</body>
</html>