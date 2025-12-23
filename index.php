<?php
require('conn.php');

// Ambil data statistik
$total_pesanan = mysqli_fetch_assoc(mysqli_query($con, "
    SELECT COUNT(*) as total FROM memesan
    UNION ALL
    SELECT COUNT(*) as total FROM pemesanan_online
"))['total'] ?? 0;

$total_pelanggan = mysqli_fetch_assoc(mysqli_query($con, "
    SELECT COUNT(*) as total FROM pelanggan
"))['total'] ?? 0;

$total_meja_tersedia = mysqli_fetch_assoc(mysqli_query($con, "
    SELECT COUNT(*) as total FROM jenis_meja 
    WHERE ID_MEJA NOT IN (
        SELECT ID_MEJA FROM memesan 
        WHERE ID_MEJA IS NOT NULL
    )
"))['total'] ?? 0;

$total_pelayan = mysqli_fetch_assoc(mysqli_query($con, "
    SELECT COUNT(*) as total FROM pelayan
"))['total'] ?? 0;

$total_menu = mysqli_fetch_assoc(mysqli_query($con, "
    SELECT COUNT(*) as total FROM menu
"))['total'] ?? 0;

$pendapatan_hari_ini = mysqli_fetch_assoc(mysqli_query($con, "
    SELECT SUM(TOTAL_PEMBAYARAN) as total FROM pembayaran 
    WHERE DATE(NOW()) = DATE(NOW())
"))['total'] ?? 0;

// Pesanan hari ini
$pesanan_hari_ini = mysqli_fetch_assoc(mysqli_query($con, "
    SELECT COUNT(*) as total FROM memesan 
    WHERE DATE(TANGGAL_PESAN) = CURDATE()
"))['total'] ?? 0;

// Pesanan online aktif
$pesanan_online_aktif = mysqli_fetch_assoc(mysqli_query($con, "
    SELECT COUNT(*) as total FROM pemesanan_online
"))['total'] ?? 0;

// Meja terisi
$meja_terisi = mysqli_fetch_assoc(mysqli_query($con, "
    SELECT COUNT(*) as total FROM memesan 
    WHERE ID_MEJA IS NOT NULL
"))['total'] ?? 0;

// Pelayan sedang bertugas
$pelayan_bertugas = mysqli_fetch_assoc(mysqli_query($con, "
    SELECT COUNT(DISTINCT ID_PELAYAN) as total FROM pelayan_melayani_pemesanan
"))['total'] ?? 0;

// Data untuk chart sederhana (pesanan 7 hari terakhir)
$pesanan_7hari = mysqli_query($con, "
    SELECT 
        DATE(TANGGAL_PESAN) as tanggal,
        COUNT(*) as jumlah
    FROM memesan 
    WHERE TANGGAL_PESAN >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
    GROUP BY DATE(TANGGAL_PESAN)
    ORDER BY tanggal
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Mie Juara</title>
    <link href="css/app.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Inter', sans-serif;
        }
        .dashboard-container {
            padding: 20px;
        }
        .stat-card {
            background: white;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        .stat-title {
            font-size: 14px;
            color: #6c757d;
            margin-bottom: 8px;
        }
        .stat-value {
            font-size: 24px;
            font-weight: 600;
            color: #212529;
        }
        .stat-change {
            font-size: 12px;
            color: #6c757d;
            margin-top: 5px;
        }
        .section-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 20px;
            color: #212529;
        }
        .table-container {
            background: white;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        .simple-chart {
            background: white;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        .chart-bar {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
        }
        .chart-label {
            width: 100px;
            font-size: 12px;
            color: #6c757d;
        }
        .chart-value {
            flex-grow: 1;
            height: 20px;
            background: #e9ecef;
            border-radius: 4px;
            overflow: hidden;
        }
        .chart-fill {
            height: 100%;
            background: #6c757d;
        }
    </style>
</head>
<body>
    <div class="d-flex">
        <?php include('sidebar.php'); ?>
        <div class="main">
            <?php include('navbar.php'); ?>
            
            <div class="dashboard-container">
                <h3>Dashboard</h3>
                <p class="text-muted mb-4">Ringkasan data dan statistik</p>
                
                <!-- Statistik Utama -->
                <div class="row">
                    <div class="col-md-3">
                        <div class="stat-card">
                            <div class="stat-title">Total Pesanan</div>
                            <div class="stat-value"><?php echo $total_pesanan + $pesanan_online_aktif; ?></div>
                            <div class="stat-change">Hari ini: <?php echo $pesanan_hari_ini; ?> pesanan</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <div class="stat-title">Total Pelanggan</div>
                            <div class="stat-value"><?php echo $total_pelanggan; ?></div>
                            <div class="stat-change">Database pelanggan</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <div class="stat-title">Pendapatan Hari Ini</div>
                            <div class="stat-value">Rp <?php echo number_format($pendapatan_hari_ini); ?></div>
                            <div class="stat-change">Total pembayaran hari ini</div>
                        </div>
                    </div>
                </div>
                
                <!-- Row Kedua -->
                <div class="row mt-3">
                    <div class="col-md-3">
                        <div class="stat-card">
                            <div class="stat-title">Total Pelayan</div>
                            <div class="stat-value"><?php echo $total_pelayan; ?></div>
                            <div class="stat-change"><?php echo $pelayan_bertugas; ?> sedang bertugas</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <div class="stat-title">Menu Tersedia</div>
                            <div class="stat-value"><?php echo $total_menu; ?></div>
                            <div class="stat-change">Daftar menu</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <div class="stat-title">Total Pembayaran</div>
                            <?php 
                            $total_pembayaran = mysqli_fetch_assoc(mysqli_query($con, "
                                SELECT COUNT(*) as total FROM pembayaran
                            "))['total'] ?? 0;
                            ?>
                            <div class="stat-value"><?php echo $total_pembayaran; ?></div>
                            <div class="stat-change">Transaksi tercatat</div>
                        </div>
                    </div>
                </div>
                
                <!-- Grafik Sederhana -->
                <div class="row mt-4">
                    <div class="col-md-6">
                        <div class="simple-chart">
                            <div class="section-title">Pesanan 7 Hari Terakhir</div>
                            <?php
                            if (mysqli_num_rows($pesanan_7hari) > 0):
                                $max_value = 0;
                                $data_points = [];
                                while ($row = mysqli_fetch_assoc($pesanan_7hari)) {
                                    $data_points[] = $row;
                                    if ($row['jumlah'] > $max_value) {
                                        $max_value = $row['jumlah'];
                                    }
                                }
                                
                                foreach ($data_points as $data):
                                    $percentage = $max_value > 0 ? ($data['jumlah'] / $max_value) * 100 : 0;
                            ?>
                            <div class="chart-bar">
                                <div class="chart-label">
                                    <?php echo date('d/m', strtotime($data['tanggal'])); ?>
                                </div>
                                <div class="chart-value">
                                    <div class="chart-fill" style="width: <?php echo $percentage; ?>%"></div>
                                </div>
                                <div style="width: 40px; text-align: right; font-size: 12px; color: #6c757d;">
                                    <?php echo $data['jumlah']; ?>
                                </div>
                            </div>
                            <?php endforeach; ?>
                            <?php else: ?>
                                <p class="text-muted">Tidak ada data pesanan 7 hari terakhir</p>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="table-container">
                            <div class="section-title">Pesanan Terbaru</div>
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Pelanggan</th>
                                            <th>Tanggal</th>
                                            <th>Meja</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $pesanan_terbaru = mysqli_query($con, "
                                            SELECT m.ID_PEMESANAN, p.NAMA_PELANGGAN, m.TANGGAL_PESAN, j.NO_MEJA
                                            FROM memesan m
                                            LEFT JOIN pelanggan p ON m.ID_PELANGGAN = p.ID_PELANGGAN
                                            LEFT JOIN jenis_meja j ON m.ID_MEJA = j.ID_MEJA
                                            ORDER BY m.TANGGAL_PESAN DESC
                                            LIMIT 5
                                        ");
                                        
                                        if (mysqli_num_rows($pesanan_terbaru) > 0):
                                            while ($row = mysqli_fetch_assoc($pesanan_terbaru)):
                                        ?>
                                        <tr>
                                            <td><?php echo substr($row['ID_PEMESANAN'], 0, 8) . '...'; ?></td>
                                            <td><?php echo $row['NAMA_PELANGGAN']; ?></td>
                                            <td><?php echo date('H:i', strtotime($row['TANGGAL_PESAN'])); ?></td>
                                            <td>
                                                <?php if ($row['NO_MEJA']): ?>
                                                    Meja <?php echo $row['NO_MEJA']; ?>
                                                <?php else: ?>
                                                    Take Away
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                        <?php 
                                            endwhile;
                                        else:
                                        ?>
                                        <tr>
                                            <td colspan="4" class="text-center text-muted">Tidak ada pesanan terbaru</td>
                                        </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        
                        <div class="table-container mt-3">
                            <div class="section-title">Pesanan Online Aktif</div>
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Antrian</th>
                                            <th>ID Pesanan</th>
                                            <th>Platform</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $pesanan_online_list = mysqli_query($con, "
                                            SELECT po.ID_PEMESANAN_ONLINE, po.NO_ANTRIAN,
                                                   CASE 
                                                       WHEN pl.GRABFOOD = 1 THEN 'GrabFood'
                                                       WHEN pl.GOFOOD = 1 THEN 'GoFood' 
                                                       WHEN pl.SHOPEEFOOD = 1 THEN 'ShopeeFood'
                                                   END as platform
                                            FROM pemesanan_online po
                                            LEFT JOIN platform_memesan_pemesanan_online pmp ON po.ID_PEMESANAN_ONLINE = pmp.ID_PEMESANAN_ONLINE
                                            LEFT JOIN platform pl ON pmp.ID_PLATFORM = pl.ID_PLATFORM
                                            ORDER BY po.NO_ANTRIAN ASC
                                            LIMIT 5
                                        ");
                                        
                                        if (mysqli_num_rows($pesanan_online_list) > 0):
                                            while ($row = mysqli_fetch_assoc($pesanan_online_list)):
                                        ?>
                                        <tr>
                                            <td>#<?php echo $row['NO_ANTRIAN']; ?></td>
                                            <td><?php echo substr($row['ID_PEMESANAN_ONLINE'], 0, 8) . '...'; ?></td>
                                            <td><?php echo $row['platform'] ?: '-'; ?></td>
                                        </tr>
                                        <?php 
                                            endwhile;
                                        else:
                                        ?>
                                        <tr>
                                            <td colspan="3" class="text-center text-muted">Tidak ada pesanan online aktif</td>
                                        </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Ringkasan -->
                <div class="row mt-4">
                    <div class="col-md-12">
                        <div class="table-container">
                            <div class="section-title">Ringkasan Data</div>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <div class="text-muted small">Total Meja</div>
                                        <div class="fw-bold"><?php echo $total_meja_tersedia + $meja_terisi; ?></div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <div class="text-muted small">Meja Terisi</div>
                                        <div class="fw-bold"><?php echo $meja_terisi; ?></div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <div class="text-muted small">Meja Tersedia</div>
                                        <div class="fw-bold"><?php echo $total_meja_tersedia; ?></div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <div class="text-muted small">Pelayan Bertugas</div>
                                        <div class="fw-bold"><?php echo $pelayan_bertugas; ?> / <?php echo $total_pelayan; ?></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
	<script src="js/app.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>
</body>
</html>