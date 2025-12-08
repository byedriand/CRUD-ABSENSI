<?php
include 'koneksi.php';

$q = "";
if (isset($_GET['q'])) {
    $q = trim($_GET['q']);
}

// Query: jika ada kata kunci, cari berdasarkan nama_mahasiswa atau npm
if ($q !== "") {
    $like = "%{$q}%";
    $stmt = $koneksi->prepare("SELECT * FROM absensi_ukri WHERE nama_mahasiswa LIKE ? OR npm LIKE ? ORDER BY id ASC");
    $stmt->bind_param("ss", $like, $like);
} else {
    $stmt = $koneksi->prepare("SELECT * FROM absensi_ukri ORDER BY id ASC");
}

$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Absensi - UKRI</title>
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
            padding: 0;
            display: flex;
            flex-direction: row;
        }
        
        .sidebar {
            width: 280px;
            background: linear-gradient(180deg, #0f2140 0%, #1a1a2e 100%);
            border-right: 2px solid rgba(0, 212, 255, 0.3);
            padding: 25px 20px;
            min-height: 100vh;
            box-shadow: 4px 0 15px rgba(0, 0, 0, 0.5);
            transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            flex-shrink: 0;
        }
        
        .sidebar.minimized {
            width: 90px;
            padding: 20px 10px;
        }
        
        .sidebar-header {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 2px solid rgba(0, 212, 255, 0.3);
            gap: 12px;
            text-align: center;
        }
        
        .sidebar.minimized .sidebar-header {
            flex-direction: column;
            gap: 10px;
        }
        
        .sidebar-logo {
            width: 50px;
            height: 50px;
            background: transparent;
            border: none;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: all 0.35s ease;
            overflow: hidden;
            padding: 2px;
        }
        
        .sidebar-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            border-radius: 6px;
        }
        
        .sidebar.minimized .sidebar-logo {
            width: 55px;
            height: 55px;
        }
        
        .sidebar-title {
            color: #00d4ff;
            font-size: 16px;
            font-weight: 700;
            text-shadow: 0 0 8px rgba(0, 212, 255, 0.4);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            transition: opacity 0.35s ease;
        }
        
        .sidebar.minimized .sidebar-title {
            display: none;
        }
        
        .sidebar-toggle {
            background: transparent;
            border: none;
            color: #00d4ff;
            font-size: 18px;
            cursor: pointer;
            padding: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            opacity: 0.8;
        }
        
        .sidebar-toggle:hover {
            opacity: 1;
            transform: scale(1.1);
        }
        
        .sidebar.minimized .sidebar-toggle {
            width: 100%;
        }
        
        .main-content {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
            transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
            min-width: 0;
        }
        
        .header-top {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            margin-bottom: 20px;
            gap: 15px;
        }
        
        .home-icon {
            font-size: 28px;
            color: #00d4ff;
            cursor: pointer;
            transition: all 0.3s ease;
            flex-shrink: 0;
        }
        
        .home-icon:hover {
            transform: scale(1.2);
            text-shadow: 0 0 15px rgba(0, 212, 255, 0.6);
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
            width: 100%;
        }
        
        h1 {
            text-align: left;
            margin-bottom: 25px;
            color: #00d4ff;
            font-size: clamp(1.5em, 5vw, 2.2em);
            text-shadow: 0 0 10px rgba(0, 212, 255, 0.5);
            word-wrap: break-word;
        }
        
        .search-box {
            background: rgba(255, 255, 255, 0.05);
            border: 2px solid #00d4ff;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 25px;
            backdrop-filter: blur(10px);
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            align-items: center;
            justify-content: space-between;
        }
        
        .search-box form {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
            flex: 1;
            min-width: 280px;
        }
        
        .search-box input {
            flex: 1;
            min-width: 200px;
            padding: 12px 16px;
            background: #0f3460;
            border: 1px solid #00d4ff;
            color: #e0e0e0;
            border-radius: 6px;
            font-size: 15px;
            transition: all 0.3s ease;
        }
        
        .search-box input::placeholder {
            color: #888;
        }
        
        .search-box input:focus {
            outline: none;
            border-color: #00ff88;
            box-shadow: 0 0 10px rgba(0, 212, 255, 0.3);
        }
        
        .search-box button {
            padding: 12px 28px;
            background: linear-gradient(135deg, #00d4ff 0%, #0099cc 100%);
            color: #fff;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            font-size: 15px;
            transition: all 0.3s ease;
            white-space: nowrap;
            flex-shrink: 0;
        }
        
        .search-box button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 212, 255, 0.4);
        }
        
        .search-box a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 24px;
            background: #555;
            color: #e0e0e0;
            text-decoration: none;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 600;
            font-size: 15px;
            white-space: nowrap;
            flex-shrink: 0;
        }
        
        .search-box a:hover {
            background: #777;
            transform: translateY(-2px);
        }
        
        .btn-tambah {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 25px;
            padding: 14px 32px;
            background: linear-gradient(135deg, #00ff88 0%, #00cc66 100%);
            color: #000;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            font-size: 16px;
            transition: all 0.3s ease;
        }
        
        .btn-tambah:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 255, 136, 0.3);
        }
        
        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            background: rgba(15, 52, 96, 0.3);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 8px 32px rgba(0, 212, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(0, 212, 255, 0.2);
        }
        
        th {
            background: linear-gradient(135deg, #00d4ff 0%, #0099cc 100%);
            color: #fff;
            padding: 18px 16px;
            text-align: left;
            font-weight: 700;
            border-bottom: 2px solid #0099cc;
            font-size: 15px;
            white-space: nowrap;
        }
        
        td {
            padding: 16px;
            color: #e0e0e0;
            font-size: 15px;
            word-break: break-word;
        }
        
        tbody tr {
            transition: all 0.3s ease;
        }
        
        tbody tr:hover {
            background: rgba(0, 212, 255, 0.1);
            transform: translateX(5px);
        }
        
        tbody tr:last-child td {
            border-bottom: none;
        }
        
        img.thumb {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 8px;
            transition: all 0.3s ease;
            cursor: pointer;
            border: none;
            display: block;
            margin: 0 auto;
        }
        
        img.thumb:hover {
            transform: scale(1.15);
            box-shadow: 0 0 20px rgba(0, 212, 255, 0.6);
        }
        
        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            justify-content: center;
            align-items: center;
        }

        .actions a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 8px 14px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.2s ease;
            white-space: nowrap;
            min-height: 32px;
        }
        
        .actions a:nth-child(1) {
            background: #0099cc;
            color: #fff;
        }
        
        .actions a:nth-child(1):hover {
            background: #00d4ff;
            box-shadow: 0 0 10px rgba(0, 212, 255, 0.4);
            transform: translateY(-2px);
        }
        
        .actions a:nth-child(2) {
            background: #ff9500;
            color: #fff;
        }
        
        .actions a:nth-child(2):hover {
            background: #ffb833;
            box-shadow: 0 0 10px rgba(255, 149, 0, 0.4);
            transform: translateY(-2px);
        }
        
        .actions a:nth-child(3) {
            background: #ff3333;
            color: #fff;
        }
        
        .actions a:nth-child(3):hover {
            background: #ff5555;
            box-shadow: 0 0 10px rgba(255, 51, 51, 0.4);
            transform: translateY(-2px);
        }

        td.actions {
            text-align: center;
            padding: 16px;
        }
        
        .status-hadir {
            background: rgba(0, 255, 136, 0.2);
            color: #00ff88;
            padding: 8px 12px;
            border-radius: 4px;
            font-weight: 600;
            display: inline-block;
            white-space: nowrap;
        }
        
        .status-sakit {
            background: rgba(255, 149, 0, 0.2);
            color: #ffb833;
            padding: 8px 12px;
            border-radius: 4px;
            font-weight: 600;
            display: inline-block;
            white-space: nowrap;
        }
        
        .status-izin {
            background: rgba(0, 150, 255, 0.2);
            color: #00d4ff;
            padding: 8px 12px;
            border-radius: 4px;
            font-weight: 600;
            display: inline-block;
            white-space: nowrap;
        }
        
        .table-wrap {
            overflow-x: auto;
            padding-bottom: 6px;
            border-radius: 12px;
            -webkit-overflow-scrolling: touch;
        }

        tbody tr:nth-child(even) td {
            background: rgba(0,0,0,0.03);
        }

        tbody tr {
            border-bottom: 2px solid rgba(0,212,255,0.18);
            box-shadow: inset 0 -1px 0 rgba(0,0,0,0.22);
        }

        tbody tr:last-child {
            border-bottom: none;
        }
        
        /* Tablet Design - 1024px and below */
        @media (max-width: 1024px) {
            .main-content {
                padding: 18px;
            }
            
            h1 {
                font-size: clamp(1.4em, 4vw, 2em);
                margin-bottom: 20px;
            }
            
            .search-box {
                padding: 18px;
            }
            
            th {
                padding: 14px 12px;
                font-size: 14px;
            }
            
            td {
                padding: 14px 12px;
                font-size: 14px;
            }
            
            img.thumb {
                width: 90px;
                height: 90px;
            }
            
            .actions a {
                padding: 7px 12px;
                font-size: 12px;
            }
        }
        
        /* Tablet Design - 768px and below */
        @media (max-width: 768px) {
            body {
                flex-direction: column;
            }
            
            .sidebar {
                width: 100%;
                min-height: auto;
                border-right: none;
                border-bottom: 2px solid rgba(0, 212, 255, 0.3);
                padding: 15px;
                margin-bottom: 0;
            }
            
            .sidebar.minimized {
                width: 100%;
                padding: 12px 15px;
            }
            
            .sidebar-header {
                font-size: 14px;
                margin-bottom: 12px;
                padding-bottom: 12px;
                flex-direction: row;
                justify-content: space-between;
                gap: 8px;
                border-bottom: 2px solid rgba(0, 212, 255, 0.3);
            }
            
            .sidebar.minimized .sidebar-header {
                flex-direction: row;
                gap: 8px;
            }
            
            .sidebar-logo {
                width: 45px;
                height: 45px;
            }
            
            .sidebar-title {
                font-size: 15px;
                flex: 1;
                text-align: left;
            }
            
            .sidebar.minimized .sidebar-title {
                display: inline-block;
            }
            
            .sidebar-toggle {
                font-size: 20px;
                flex-shrink: 0;
            }
            
            .main-content {
                padding: 15px;
            }
            
            .header-top {
                margin-bottom: 15px;
            }
            
            h1 {
                font-size: clamp(1.3em, 5vw, 1.8em);
                margin-bottom: 18px;
            }
            
            .search-box {
                flex-direction: column;
                align-items: stretch;
                padding: 15px;
                gap: 10px;
            }
            
            .search-box form {
                flex-direction: column;
                align-items: stretch;
                min-width: 100%;
            }
            
            .search-box input {
                width: 100%;
                min-width: auto;
                padding: 12px 14px;
                font-size: 14px;
            }
            
            .search-box button,
            .search-box a {
                width: 100%;
                padding: 12px 16px;
                font-size: 14px;
            }
            
            .btn-tambah {
                width: 100%;
                padding: 12px 16px;
                font-size: 15px;
                margin-bottom: 20px;
            }
            
            th {
                padding: 12px 10px;
                font-size: 13px;
            }
            
            td {
                padding: 12px 10px;
                font-size: 13px;
            }
            
            img.thumb {
                width: 80px;
                height: 80px;
            }
            
            .actions {
                gap: 6px;
            }
            
            .actions a {
                padding: 6px 10px;
                font-size: 11px;
            }
        }
        
        /* Mobile Design - 480px and below */
        @media (max-width: 480px) {
            body {
                flex-direction: column;
            }
            
            .sidebar {
                width: 100%;
                padding: 10px;
                border-bottom: 2px solid rgba(0, 212, 255, 0.3);
            }
            
            .sidebar.minimized {
                padding: 10px;
            }
            
            .sidebar-header {
                flex-direction: row;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 8px;
                padding-bottom: 8px;
                gap: 5px;
            }
            
            .sidebar-logo {
                width: 40px;
                height: 40px;
            }
            
            .sidebar-title {
                font-size: 13px;
                flex: 1;
                text-align: left;
            }
            
            .sidebar.minimized .sidebar-title {
                display: inline-block;
            }
            
            .sidebar-toggle {
                font-size: 18px;
                padding: 4px;
            }
            
            .main-content {
                padding: 12px;
            }
            
            .header-top {
                margin-bottom: 12px;
                gap: 8px;
            }
            
            .home-icon {
                font-size: 24px;
            }
            
            h1 {
                font-size: 1.3em;
                margin-bottom: 15px;
            }
            
            .search-box {
                flex-direction: column;
                align-items: stretch;
                padding: 12px;
                gap: 8px;
                margin-bottom: 15px;
            }
            
            .search-box form {
                flex-direction: column;
                align-items: stretch;
                gap: 8px;
            }
            
            .search-box input {
                width: 100%;
                padding: 10px 12px;
                font-size: 14px;
                border-radius: 6px;
            }
            
            .search-box button {
                width: 100%;
                padding: 10px 12px;
                font-size: 14px;
            }
            
            .search-box a {
                width: 100%;
                padding: 10px 12px;
                font-size: 14px;
            }
            
            .btn-tambah {
                width: 100%;
                padding: 12px;
                font-size: 14px;
                margin-bottom: 15px;
            }
            
            .table-wrap table thead {
                display: none;
            }

            .table-wrap table, .table-wrap tbody, .table-wrap tr, .table-wrap td {
                display: block;
                width: 100%;
            }

            .table-wrap tr {
                margin-bottom: 15px;
                background: rgba(15,52,96,0.4);
                border-radius: 10px;
                padding: 12px;
                box-shadow: 0 4px 12px rgba(0,0,0,0.5);
                border: 1px solid rgba(0, 212, 255, 0.15);
                border-bottom: none;
            }

            .table-wrap td {
                padding: 10px 8px;
                border: none;
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 8px;
                min-height: 40px;
            }

            .table-wrap td::before {
                content: attr(data-label);
                color: #00d4ff;
                font-weight: 700;
                flex: 0 0 35%;
                text-align: left;
                font-size: 12px;
            }

            .table-wrap td img.thumb {
                width: 70px;
                height: 70px;
                margin: 0;
            }
            
            .actions {
                flex-direction: column;
                gap: 6px;
                justify-content: stretch;
            }
            
            .actions a {
                width: 100%;
                padding: 8px 10px;
                font-size: 12px;
            }
        }
    </style>
</head>
<body>
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-logo">
                <img src="Icon/ukri.png" alt="Logo UKRI">
            </div>
            <span class="sidebar-title">Absensi</span>
            <button class="sidebar-toggle" id="sidebarToggle" aria-label="Toggle sidebar">☰</button>
        </div>
    </div>
    
    <div class="main-content">
        <div class="container">
            <div class="header-top">
                <h1>Daftar Absensi Mahasiswa</h1>
            </div>

            <div class="search-box">
                <form method="get" style="display: inline;">
                    <input type="text" name="q" placeholder="Cari nama atau NPM..." value="<?php echo htmlspecialchars($q); ?>">
                    <button type="submit">🔍 Cari</button>
                    <a href="index.php">↺ Reset</a>
                </form>
            </div>

            <a href="tambah.php" class="btn-tambah">+ Tambah Absensi</a>

            <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NPM</th>
                        <th>Nama Mahasiswa</th>
                        <th>Kelas</th>
                        <th>Status</th>
                        <th>Bukti Foto</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $no = 1;
                while ($row = $result->fetch_assoc()):
                ?>
                    <tr>
                        <td data-label="No"><?php echo $no++; ?></td>
                        <td data-label="NPM"><?php echo htmlspecialchars($row['npm']); ?></td>
                        <td data-label="Nama"><?php echo htmlspecialchars($row['nama_mahasiswa']); ?></td>
                        <td data-label="Kelas"><?php echo htmlspecialchars($row['kelas']); ?></td>
                        <td data-label="Status">
                            <?php 
                            $status = $row['status_kehadiran'];
                            $statusClass = 'status-' . strtolower($status);
                            echo '<span class="' . $statusClass . '">' . htmlspecialchars($status) . '</span>';
                            ?>
                        </td>
                        <td data-label="Bukti" style="text-align:center">
                            <?php if (!empty($row['bukti_foto']) && file_exists('bukti/'.$row['bukti_foto'])): ?>
                                <a href="bukti/<?php echo rawurlencode($row['bukti_foto']); ?>" class="img-link">
                                    <img src="bukti/<?php echo rawurlencode($row['bukti_foto']); ?>" class="thumb" alt="bukti">
                                </a>
                            <?php else: ?>
                                <span style="color: #888;">-</span>
                            <?php endif; ?>
                        </td>
                        <td class="actions" data-label="Aksi">
                            <a href="detail.php?id=<?php echo $row['id']; ?>">Detail</a>
                            <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a>
                            <a href="hapus.php?id=<?php echo $row['id']; ?>" onclick="return confirm('hapus data?')">Hapus</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        </div>
    </div>

    <!-- Image preview modal -->
    <div id="imgModal" class="modal-overlay" aria-hidden="true" style="display:none">
        <div class="modal-content" role="dialog" aria-modal="true">
            <button id="modalClose" class="modal-close" aria-label="Tutup">✕</button>
            <img id="modalImage" src="" alt="Preview" />
            <div class="modal-actions">
                <button id="modalBack" class="modal-back">← Kembali</button>
            </div>
        </div>
    </div>

    <style>
        .modal-overlay {
            position: fixed;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(0,0,0,0.75);
            z-index: 9999;
            padding: 20px;
        }
        .modal-content {
            position: relative;
            max-width: 1100px;
            width: 100%;
            background: linear-gradient(180deg, rgba(10,20,40,0.6), rgba(10,20,40,0.9));
            border: 2px solid rgba(0,212,255,0.25);
            padding: 18px;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.6);
            display: flex;
            flex-direction: column;
            gap: 12px;
            align-items: center;
        }
        .modal-close {
            position: absolute;
            right: 12px;
            top: 12px;
            background: rgba(255,255,255,0.06);
            color: #fff;
            border: none;
            border-radius: 6px;
            padding: 8px 10px;
            cursor: pointer;
            font-size: 18px;
        }
        #modalImage {
            max-width: 100%;
            max-height: calc(100vh - 220px);
            border-radius: 8px;
            border: 2px solid rgba(0,212,255,0.4);
            object-fit: contain;
        }
        .modal-actions { width: 100%; display:flex; justify-content:flex-end }
        .modal-back {
            background: linear-gradient(135deg,#0099cc,#00d4ff);
            color: #fff;
            border: none;
            padding: 10px 16px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
        }
        @media (max-width:600px){ .modal-content{padding:12px} #modalImage{max-height:calc(100vh - 160px)} }
    </style>

    <script>
        (function(){
            // Sidebar minimize functionality
            const sidebar = document.getElementById('sidebar');
            const sidebarToggle = document.getElementById('sidebarToggle');
            const isMinimized = localStorage.getItem('sidebarMinimized') === 'true';
            
            if (isMinimized) {
                sidebar.classList.add('minimized');
                sidebarToggle.textContent = '☰';
            }
            
            sidebarToggle.addEventListener('click', function() {
                sidebar.classList.toggle('minimized');
                const minimized = sidebar.classList.contains('minimized');
                localStorage.setItem('sidebarMinimized', minimized);
                sidebarToggle.textContent = '☰';
            });
            
            // Image modal functionality
            const modal = document.getElementById('imgModal');
            const modalImage = document.getElementById('modalImage');
            const closeBtn = document.getElementById('modalClose');
            const backBtn = document.getElementById('modalBack');

            function openModal(src, alt){
                modalImage.src = src;
                modalImage.alt = alt || 'Preview';
                modal.style.display = 'flex';
                modal.setAttribute('aria-hidden','false');
                document.body.style.overflow = 'hidden';
            }

            function closeModal(){
                modal.style.display = 'none';
                modalImage.src = '';
                modal.setAttribute('aria-hidden','true');
                document.body.style.overflow = '';
            }

            // Delegate clicks on image links
            document.addEventListener('click', function(e){
                const a = e.target.closest('a.img-link');
                if(a){
                    e.preventDefault();
                    const href = a.getAttribute('href');
                    openModal(href, a.querySelector('img')?.alt || 'bukti');
                }
            });

            closeBtn.addEventListener('click', closeModal);
            backBtn.addEventListener('click', closeModal);

            // close when clicking outside the image content
            modal.addEventListener('click', function(e){
                if(e.target === modal) closeModal();
            });

            // close on Esc
            document.addEventListener('keydown', function(e){
                if(e.key === 'Escape' && modal.style.display === 'flex') closeModal();
            });
        })();
    </script>
</html>
<?php
$stmt->close();
$koneksi->close();
?>
