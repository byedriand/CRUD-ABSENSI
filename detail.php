<?php
include 'koneksi.php';
if (!isset($_GET['id'])) { header("Location: index.php"); exit; }
$id = intval($_GET['id']);
$stmt = $koneksi->prepare("SELECT * FROM absensi_ukri WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
$data = $res->fetch_assoc();
if (!$data) { die("Data tidak ditemukan."); }
$stmt->close();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Absensi</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            color: #e0e0e0;
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 600px;
            margin: 0 auto;
        }
        
        h1 {
            text-align: center;
            margin-bottom: 30px;
            color: #00d4ff;
            font-size: 2em;
            text-shadow: 0 0 10px rgba(0, 212, 255, 0.5);
        }
        
        .detail-box {
            background: rgba(15, 52, 96, 0.4);
            border: 2px solid #00d4ff;
            border-radius: 10px;
            padding: 30px;
            backdrop-filter: blur(10px);
            box-shadow: 0 8px 32px rgba(0, 212, 255, 0.1);
        }
        
        .detail-row {
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid rgba(0, 212, 255, 0.2);
        }
        
        .detail-row:last-of-type {
            border-bottom: none;
        }
        
        .detail-label {
            color: #00d4ff;
            font-weight: 600;
            font-size: 14px;
            margin-bottom: 6px;
        }
        
        .detail-value {
            color: #e0e0e0;
            font-size: 16px;
        }
        
        .photo-container {
            margin: 20px 0;
            padding: 20px;
            background: rgba(0, 0, 0, 0.2);
            border-radius: 8px;
            text-align: center;
        }
        
        .photo-container img {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            border: 2px solid #00d4ff;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .photo-container img:hover {
            transform: scale(1.05);
            box-shadow: 0 0 20px rgba(0, 212, 255, 0.5);
        }
        
        .no-photo {
            color: #888;
            font-style: italic;
            padding: 20px;
        }
        
        .button-group {
            margin-top: 30px;
            display: flex;
            gap: 10px;
        }
        
        .btn {
            flex: 1;
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            text-align: center;
            display: inline-block;
            transition: all 0.3s ease;
        }
        
        .btn-back {
            background: linear-gradient(135deg, #0099cc 0%, #00d4ff 100%);
            color: #fff;
        }
        
        .btn-back:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 212, 255, 0.3);
        }
        
        .status-hadir {
            background: rgba(0, 255, 136, 0.2);
            color: #00ff88;
            padding: 8px 12px;
            border-radius: 4px;
            display: inline-block;
            font-weight: 600;
        }
        
        .status-sakit {
            background: rgba(255, 149, 0, 0.2);
            color: #ffb833;
            padding: 8px 12px;
            border-radius: 4px;
            display: inline-block;
            font-weight: 600;
        }
        
        .status-izin {
            background: rgba(0, 150, 255, 0.2);
            color: #00d4ff;
            padding: 8px 12px;
            border-radius: 4px;
            display: inline-block;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📋 Detail Absensi</h1>
        
        <div class="detail-box">
            <div class="detail-row">
                <div class="detail-label">NPM</div>
                <div class="detail-value"><?php echo htmlspecialchars($data['npm']); ?></div>
            </div>
            
            <div class="detail-row">
                <div class="detail-label">Nama Mahasiswa</div>
                <div class="detail-value"><?php echo htmlspecialchars($data['nama_mahasiswa']); ?></div>
            </div>
            
            <div class="detail-row">
                <div class="detail-label">Kelas</div>
                <div class="detail-value"><?php echo htmlspecialchars($data['kelas']); ?></div>
            </div>
            
            <div class="detail-row">
                <div class="detail-label">Status Kehadiran</div>
                <div class="detail-value">
                    <?php 
                    $status = $data['status_kehadiran'];
                    $statusClass = 'status-' . strtolower($status);
                    echo '<span class="' . $statusClass . '">' . htmlspecialchars($status) . '</span>';
                    ?>
                </div>
            </div>
            
            <div class="detail-row">
                <div class="detail-label">Bukti Foto</div>
                <div class="photo-container">
                    <?php if (!empty($data['bukti_foto']) && file_exists('bukti/'.$data['bukti_foto'])): ?>
                        <a href="bukti/<?php echo rawurlencode($data['bukti_foto']); ?>" target="_blank">
                            <img src="bukti/<?php echo rawurlencode($data['bukti_foto']); ?>" alt="Bukti Absensi">
                        </a>
                    <?php else: ?>
                        <div class="no-photo">— Tidak ada bukti foto —</div>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="button-group">
                <a href="index.php" class="btn btn-back">← Kembali ke Daftar</a>
            </div>
        </div>
    </div>
</body>
</html>
<?php $koneksi->close(); ?>
