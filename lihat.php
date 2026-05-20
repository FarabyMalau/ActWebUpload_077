<?php
$dir = "uploads/";

if (isset($_GET['action']) && $_GET['action'] == 'hapus' && isset($_GET['file'])) {
    $file_target = $dir . basename($_GET['file']);
    if (file_exists($file_target)) {
        unlink($file_target);
        echo "<script>alert('Berkas berhasil dihapus!'); window.location.href='lihat.php';</script>";
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Gambar Diunggah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
            min-height: 100vh;
        }
        .custom-card { 
            border: none; 
            border-radius: 24px; 
            box-shadow: 0 20px 40px rgba(15, 23, 42, 0.08); 
            background: #ffffff;
        }
        .card-header-dark { 
            background: linear-gradient(135deg, #1e293b, #0f172a); 
            border-radius: 24px 24px 0 0 !important; 
            padding: 30px; 
        }
        .table img { 
            border-radius: 12px; 
            object-fit: cover; 
            box-shadow: 0 6px 12px rgba(0,0,0,0.12); 
            transition: transform 0.2s;
        }
        .table img:hover {
            transform: scale(1.08);
        }
        .btn-action {
            padding: 10px 24px;
            font-weight: 600;
            font-size: 1rem;
            border-radius: 20px;
        }
    </style>
</head>
<body>

<div class="container-fluid px-md-5 py-5">
    <div class="row justify-content-center">
        <div class="col-xl-12">
            
            <div class="d-flex justify-content-start mb-4">
                <a href="index.html" class="btn btn-outline-dark px-5 py-3 rounded-pill fw-bold fs-5 shadow-sm bg-white">← Kembali ke Halaman Unggah</a>
            </div>

            <div class="card custom-card">
                <div class="card-header card-header-dark text-white d-flex justify-content-between align-items-center">
                    <h3 class="mb-0 fw-bold">Daftar Berkas yang Diunggah</h3>
                </div>
                <div class="card-body p-5">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle fs-4">
                            <thead class="table-light">
                                <tr class="text-secondary text-uppercase fs-5 border-bottom-2">
                                    <th style="width: 5%" class="ps-4">No</th>
                                    <th style="width: 18%">Pratinjau</th>
                                    <th style="width: 32%">Nama Berkas</th>
                                    <th style="width: 15%">Tipe Gambar</th>
                                    <th style="width: 12%">Ukuran</th>
                                    <th style="width: 18%" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if (is_dir($dir)) {
                                    $files = array_diff(scandir($dir), array('.', '..'));
                                    if (count($files) > 0) {
                                        $no = 1;
                                        foreach ($files as $file) {
                                            $file_path = $dir . $file;
                                            if (file_exists($file_path)) {
                                                $type = mime_content_type($file_path);
                                                $size = round(filesize($file_path) / 1024, 2) . " KB";
                                                
                                                echo "<tr>";
                                                echo "<td class='fw-bold text-muted ps-4'>{$no}</td>";
                                                // Ukuran thumbnail gambar diperbesar menjadi 140px x 90px
                                                echo "<td><img src='{$file_path}' style='width: 140px; height: 90px;'></td>";
                                                echo "<td class='fw-bold text-dark text-break'>htmlentities" . htmlspecialchars($file) . "</td>";
                                                echo "<td><span class='badge bg-light text-secondary border px-3 py-2 fs-5'>{$type}</span></td>";
                                                echo "<td class='text-muted fw-semibold'>{$size}</td>";
                                                echo "<td class='text-center'>
                                                        <a href='{$file_path}' download='" . htmlspecialchars($file) . "' class='btn btn-success btn-action me-2 shadow-sm'>Unduh</a>
                                                        <a href='lihat.php?action=hapus&file=" . urlencode($file) . "' onclick='return confirm(\"Apakah Anda yakin ingin menghapus gambar ini?\")' class='btn btn-danger btn-action shadow-sm'>Hapus</a>
                                                      </td>";
                                                echo "</tr>";
                                                $no++;
                                            }
                                        }
                                    } else {
                                        echo "<tr><td colspan='6' class='text-center text-muted py-5 fs-3'>Belum ada berkas yang diunggah.</td></tr>";
                                    }
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>