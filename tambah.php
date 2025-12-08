<?php
// form tambah
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Absensi</title>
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
            max-width: 500px;
            margin: 0 auto;
        }
        
        h1 {
            text-align: center;
            margin-bottom: 30px;
            color: #00d4ff;
            font-size: 2em;
            text-shadow: 0 0 10px rgba(0, 212, 255, 0.5);
        }
        
        .form-box {
            background: rgba(15, 52, 96, 0.4);
            border: 2px solid #00d4ff;
            border-radius: 10px;
            padding: 30px;
            backdrop-filter: blur(10px);
            box-shadow: 0 8px 32px rgba(0, 212, 255, 0.1);
        }
        
        .form-group {
            margin-bottom: 24px;
            padding-bottom: 24px;
            border-bottom: 2px solid rgba(0, 212, 255, 0.2);
        }
        
        .form-group:last-of-type {
            border-bottom: none;
        }
        
        label {
            display: block;
            margin-bottom: 10px;
            color: #00d4ff;
            font-weight: 600;
            font-size: 15px;
        }
        
        input[type="text"],
        input[type="file"],
        select {
            width: 100%;
            padding: 14px 16px;
            background: #0f3460;
            border: 2px solid rgba(0, 212, 255, 0.3);
            color: #e0e0e0;
            border-radius: 6px;
            font-size: 15px;
            transition: all 0.3s ease;
        }
        
        input[type="text"]:focus,
        input[type="file"]:focus,
        select:focus {
            outline: none;
            border-color: #00ff88;
            box-shadow: 0 0 10px rgba(0, 212, 255, 0.3);
        }
        
        input[type="text"]::placeholder {
            color: #666;
        }
        
        select {
            cursor: pointer;
        }
        
        select option {
            background: #0f3460;
            color: #e0e0e0;
        }
        
        input[type="file"] {
            padding: 8px 15px;
        }
        
        input[type="file"]::file-selector-button {
            background: linear-gradient(135deg, #00d4ff 0%, #0099cc 100%);
            color: #fff;
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 600;
            margin-right: 10px;
            transition: all 0.3s ease;
        }
        
        input[type="file"]::file-selector-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 212, 255, 0.3);
        }
        
        small {
            color: #888;
            font-size: 12px;
            display: block;
            margin-top: 4px;
        }
        
        .button-group {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }
        
        button[type="submit"],
        .btn-batal {
            flex: 1;
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            text-align: center;
            display: inline-block;
        }
        
        button[type="submit"] {
            background: linear-gradient(135deg, #00ff88 0%, #00cc66 100%);
            color: #000;
        }
        
        button[type="submit"]:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 255, 136, 0.3);
        }
        
        .btn-batal {
            background: linear-gradient(135deg, #ff6b6b 0%, #ff5252 100%);
            color: #fff;
        }
        
        .btn-batal:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(255, 107, 107, 0.3);
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📋 Tambah Absensi Mahasiswa</h1>
        
        <div class="form-box">
            <form method="post" action="proses_tambah.php" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Nama Mahasiswa</label>
                    <input type="text" name="nama_mahasiswa" required>
                </div>

                <div class="form-group">
                    <label>NPM</label>
                    <input type="text" name="npm" required>
                </div>

                <div class="form-group">
                    <label>Kelas</label>
                    <input type="text" name="kelas" required placeholder="">
                </div>

                <div class="form-group">
                    <label>Status Kehadiran</label>
                    <select name="status_kehadiran" required>
                        <option value="">-- Pilih --</option>
                        <option value="Hadir">Hadir</option>
                        <option value="Sakit">Sakit</option>
                        <option value="Izin">Izin</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Bukti Foto (Selfie / Surat)</label>
                    <input type="file" name="bukti" accept=".jpg,.jpeg,.png">
                    <small>Format: JPG, JPEG, PNG</small>
                </div>

                <div class="button-group">
                    <button type="submit">✓ Simpan</button>
                    <a href="index.php" class="btn-batal">✕ Batal</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
