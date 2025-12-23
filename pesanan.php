<?php
require('conn.php');
session_start();

$current_view = isset($_GET['view']) ? $_GET['view'] : 'offline';

if (isset($_POST['tambah_pesanan_offline'])) {
    $id_pemesanan = 'OF' . date('ymdHis');
    $id_pelanggan = $_POST['pelanggan'];
    $id_meja = $_POST['meja'] ?? '';
    $id_pelayan = $_POST['pelayan'];
    $metode_bayar = $_POST['metode_bayar'];
    $total_bayar = $_POST['total_bayar'];
    $uang_dibayar = $_POST['uang_dibayar'];
    $kembalian = $uang_dibayar - $total_bayar;

    $query = "INSERT INTO memesan (ID_PEMESANAN, ID_PELANGGAN, ID_MEJA, TANGGAL_PESAN) 
              VALUES ('$id_pemesanan', '$id_pelanggan', '$id_meja', NOW())";

    if (mysqli_query($con, $query)) {
        if (isset($_POST['menu_qty']) && is_array($_POST['menu_qty'])) {
            foreach ($_POST['menu_qty'] as $menu_id => $qty) {
                $qty = intval($qty);
                if ($qty > 0) {
                    $check_query = "SELECT * FROM memesan_menu WHERE ID_PEMESANAN = '$id_pemesanan' AND ID_MENU = '$menu_id'";
                    $check_result = mysqli_query($con, $check_query);
                    
                    if (mysqli_num_rows($check_result) > 0) {
                        $update_query = "UPDATE memesan_menu SET JUMLAH_MENU = JUMLAH_MENU + $qty WHERE ID_PEMESANAN = '$id_pemesanan' AND ID_MENU = '$menu_id'";
                        mysqli_query($con, $update_query);
                    } else {
                        $insert_query = "INSERT INTO memesan_menu (ID_PEMESANAN, ID_MENU, JUMLAH_MENU) 
                                        VALUES ('$id_pemesanan', '$menu_id', '$qty')";
                        mysqli_query($con, $insert_query);
                    }
                }
            }
        }
        $id_pembayaran = 'BY' . date('ymdHis');
        
        $query_pembayaran = "INSERT INTO pembayaran (ID_PEMBAYARAN, ID_PELANGGAN, ID_PELAYAN, TOTAL_PEMBAYARAN, METODE_PEMBAYARAN) 
                            VALUES ('$id_pembayaran', '$id_pelanggan', '$id_pelayan', '$total_bayar', '$metode_bayar')";
        mysqli_query($con, $query_pembayaran);
        mysqli_query($con, "INSERT INTO pelayan_melayani_pemesanan (ID_PELAYAN, ID_PEMESANAN) 
                           VALUES ('$id_pelayan', '$id_pemesanan')");

        $_SESSION['success'] = "Pesanan offline berhasil dibuat! ID: $id_pemesanan";
        $_SESSION['struk_id'] = $id_pemesanan;
        $_SESSION['pembayaran_id'] = $id_pembayaran;
    } else {
        $_SESSION['error'] = "Error: " . mysqli_error($con);
    }
    header("Location: pesanan.php?view=offline");
    exit();
}

if (isset($_POST['tambah_pesanan_online'])) {
    $id_pemesanan_online = 'ON' . date('ymdHis');
    $id_platform = $_POST['platform'];
    $id_pelayan = $_POST['pelayan'];

    $result = mysqli_query($con, "SELECT MAX(NO_ANTRIAN) as max FROM pemesanan_online");
    $row = mysqli_fetch_assoc($result);
    $no_antrian = $row['max'] ? $row['max'] + 1 : 1;
    $query = "INSERT INTO pemesanan_online (ID_PEMESANAN_ONLINE, NO_ANTRIAN) 
              VALUES ('$id_pemesanan_online', '$no_antrian')";

    if (mysqli_query($con, $query)) {
        mysqli_query($con, "INSERT INTO platform_memesan_pemesanan_online (ID_PLATFORM, ID_PEMESANAN_ONLINE) 
                            VALUES ('$id_platform', '$id_pemesanan_online')");

        if (isset($_POST['menu_qty_online']) && is_array($_POST['menu_qty_online'])) {
            foreach ($_POST['menu_qty_online'] as $menu_id => $qty) {
                $qty = intval($qty);
                if ($qty > 0) {
                    $check_query = "SELECT * FROM pemesanan_online_memesan_menu WHERE ID_PEMESANAN_ONLINE = '$id_pemesanan_online' AND ID_MENU = '$menu_id'";
                    $check_result = mysqli_query($con, $check_query);
                    
                    if (mysqli_num_rows($check_result) > 0) {
                        $update_query = "UPDATE pemesanan_online_memesan_menu SET JUMLAH_PESANAN_ONLINE = JUMLAH_PESANAN_ONLINE + $qty WHERE ID_PEMESANAN_ONLINE = '$id_pemesanan_online' AND ID_MENU = '$menu_id'";
                        mysqli_query($con, $update_query);
                    } else {
                        $insert_query = "INSERT INTO pemesanan_online_memesan_menu (ID_PEMESANAN_ONLINE, ID_MENU, JUMLAH_PESANAN_ONLINE) 
                                        VALUES ('$id_pemesanan_online', '$menu_id', '$qty')";
                        mysqli_query($con, $insert_query);
                    }
                }
            }
        }
        $id_pembayaran = 'BY' . date('ymdHis');
        $query_pembayaran = "INSERT INTO pembayaran (ID_PEMBAYARAN, ID_PELANGGAN, ID_PELAYAN, TOTAL_PEMBAYARAN, METODE_PEMBAYARAN) 
                            VALUES ('$id_pembayaran', 'PL000', '$id_pelayan', 0, 'ONLINE')";
        mysqli_query($con, $query_pembayaran);
        
        $_SESSION['success'] = "Pesanan online berhasil dibuat! Antrian #$no_antrian";
        $_SESSION['struk_id'] = $id_pemesanan_online;
    } else {
        $_SESSION['error'] = "Error: " . mysqli_error($con);
    }
    header("Location: pesanan.php?view=online");
    exit();
}

if (isset($_POST['hapus_pesanan'])) {
    $id_pemesanan = $_POST['id_pemesanan'];
    $jenis = $_POST['jenis'];

    if ($jenis == 'offline') {
        // memesan_menu
        mysqli_query($con, "DELETE FROM memesan_menu WHERE ID_PEMESANAN = '$id_pemesanan'");
        // pelayan_melayani_pemesanan
        mysqli_query($con, "DELETE FROM pelayan_melayani_pemesanan WHERE ID_PEMESANAN = '$id_pemesanan'");
        // memesan
        mysqli_query($con, "DELETE FROM memesan WHERE ID_PEMESANAN = '$id_pemesanan'");
    } else {
        // pemesanan_online_memesan_menu
        mysqli_query($con, "DELETE FROM pemesanan_online_memesan_menu WHERE ID_PEMESANAN_ONLINE = '$id_pemesanan'");
        // platform_memesan_pemesanan_online
        mysqli_query($con, "DELETE FROM platform_memesan_pemesanan_online WHERE ID_PEMESANAN_ONLINE = '$id_pemesanan'");
        // pemesanan_online
        mysqli_query($con, "DELETE FROM pemesanan_online WHERE ID_PEMESANAN_ONLINE = '$id_pemesanan'");
    }
    $_SESSION['success'] = "Pesanan berhasil dihapus!";
    header("Location: pesanan.php?view=$jenis");
    exit();
}

$pesanan_offline = mysqli_query($con, "
    SELECT m.ID_PEMESANAN, m.TANGGAL_PESAN, p.NAMA_PELANGGAN, j.NO_MEJA, py.NAMA_PELAYAN,
           COALESCE(SUM(mm.JUMLAH_MENU), 0) as total_item,
           COUNT(DISTINCT mm.ID_MENU) as jenis_item
    FROM memesan m
    LEFT JOIN pelanggan p ON m.ID_PELANGGAN = p.ID_PELANGGAN
    LEFT JOIN jenis_meja j ON m.ID_MEJA = j.ID_MEJA
    LEFT JOIN pelayan_melayani_pemesanan pmp ON m.ID_PEMESANAN = pmp.ID_PEMESANAN
    LEFT JOIN pelayan py ON pmp.ID_PELAYAN = py.ID_PELAYAN
    LEFT JOIN memesan_menu mm ON m.ID_PEMESANAN = mm.ID_PEMESANAN
    GROUP BY m.ID_PEMESANAN, m.TANGGAL_PESAN, p.NAMA_PELANGGAN, j.NO_MEJA, py.NAMA_PELAYAN
    ORDER BY m.TANGGAL_PESAN DESC
    LIMIT 50
");

$pesanan_online = mysqli_query($con, "
    SELECT po.ID_PEMESANAN_ONLINE, po.NO_ANTRIAN, 
           GROUP_CONCAT(DISTINCT 
               CASE 
                   WHEN pl.GRABFOOD = 1 THEN 'GrabFood'
                   WHEN pl.GOFOOD = 1 THEN 'GoFood' 
                   WHEN pl.SHOPEEFOOD = 1 THEN 'ShopeeFood'
               END SEPARATOR ', '
           ) as platform,
           COALESCE(SUM(pomm.JUMLAH_PESANAN_ONLINE), 0) as total_item,
           COUNT(DISTINCT pomm.ID_MENU) as jenis_item
    FROM pemesanan_online po
    LEFT JOIN platform_memesan_pemesanan_online pmp ON po.ID_PEMESANAN_ONLINE = pmp.ID_PEMESANAN_ONLINE
    LEFT JOIN platform pl ON pmp.ID_PLATFORM = pl.ID_PLATFORM
    LEFT JOIN pemesanan_online_memesan_menu pomm ON po.ID_PEMESANAN_ONLINE = pomm.ID_PEMESANAN_ONLINE
    GROUP BY po.ID_PEMESANAN_ONLINE, po.NO_ANTRIAN
    ORDER BY po.NO_ANTRIAN DESC
    LIMIT 50
");

// Data dropdown
$pelanggan = mysqli_query($con, "SELECT * FROM pelanggan LIMIT 50");
$meja = mysqli_query($con, "SELECT * FROM jenis_meja LIMIT 20");
$menu = mysqli_query($con, "SELECT * FROM menu LIMIT 50");
$pelayan = mysqli_query($con, "SELECT * FROM pelayan LIMIT 20");
$platform = mysqli_query($con, "SELECT * FROM platform LIMIT 10");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemesanan - Mie Juara</title>
    <link href="css/app.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .menu-item-card {
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
            transition: all 0.3s ease;
        }

        .menu-item-card:hover {
            border-color: #0d6efd;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .qty-control {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .qty-btn {
            width: 35px;
            height: 35px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 5px;
            border: 1px solid #ced4da;
            background: #fff;
            cursor: pointer;
            font-weight: bold;
        }

        .qty-btn:hover {
            background: #f8f9fa;
        }

        .qty-input {
            width: 70px;
            text-align: center;
            border: 1px solid #ced4da;
            border-radius: 5px;
            padding: 5px;
        }

        .total-box {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-top: 20px;
            border: 2px solid #e9ecef;
        }

        .badge-platform {
            font-size: 0.8em;
            padding: 5px 10px;
        }

        .menu-select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ced4da;
            border-radius: 5px;
            background: #fff;
        }

        .menu-select:focus {
            border-color: #86b7fe;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
        }

        .selected-menu-item {
            background-color: #e7f1ff;
            border-color: #0d6efd;
        }
        
        .payment-section {
            background: #f0f8ff;
            padding: 20px;
            border-radius: 10px;
            margin-top: 20px;
            border: 1px solid #cce5ff;
        }
        
        .payment-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
            padding: 10px 0;
            border-bottom: 1px solid #dee2e6;
        }
        
        .kembalian {
            color: #28a745;
            font-weight: bold;
        }
        
        .kembalian-negatif {
            color: #dc3545;
            font-weight: bold;
        }
        
        .item-counter {
            font-size: 0.8em;
            color: #6c757d;
            margin-top: 5px;
        }
        
        .item-list {
            max-height: 300px;
            overflow-y: auto;
            padding-right: 10px;
        }
        
        .badge-jenis {
            background-color: #6f42c1;
            font-size: 0.7em;
        }
        
        .badge-total {
            background-color: #20c997;
            font-size: 0.7em;
        }
    </style>
</head>

<body>
    <div class="d-flex">
        <?php include('sidebar.php'); ?>
        <div class="main">
            <?php include('navbar.php'); ?>

            <div class="content ms-3">
                <!-- Notifikasi -->
                <?php if (isset($_SESSION['success'])): ?>
                    <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
                        <?php echo $_SESSION['success'];
                        unset($_SESSION['success']); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
                        <?php echo $_SESSION['error'];
                        unset($_SESSION['error']); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3>Pemesanan</h3>
                    <div>
                        <a href="?view=offline" class="btn <?php echo $current_view == 'offline' ? 'btn-primary' : 'btn-outline-primary'; ?> me-2">
                            Offline
                        </a>
                        <a href="?view=online" class="btn <?php echo $current_view == 'online' ? 'btn-primary' : 'btn-outline-primary'; ?> me-2">
                            Online
                        </a>
                        <?php if ($current_view == 'offline'): ?>
                            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalOffline">
                                <i class="bi bi-plus-circle me-1"></i> Pesan Offline
                            </button>
                        <?php else: ?>
                            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalOnline">
                                <i class="bi bi-plus-circle me-1"></i> Pesan Online
                            </button>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Tabel Pesanan Offline -->
                <?php if ($current_view == 'offline'): ?>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID Pesanan</th>
                                    <th>Pelanggan</th>
                                    <th>Meja</th>
                                    <th>Item</th>
                                    <th>Pelayan</th>
                                    <th>Tanggal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = mysqli_fetch_array($pesanan_offline)): ?>
                                    <tr>
                                        <td><strong><?php echo $row['ID_PEMESANAN']; ?></strong></td>
                                        <td><?php echo $row['NAMA_PELANGGAN']; ?></td>
                                        <td><?php echo $row['NO_MEJA'] ? 'Meja ' . $row['NO_MEJA'] : '-'; ?></td>
                                        <td>
                                            <span class="badge bg-primary"><?php echo $row['total_item'] ?: 0; ?> item</span>
                                            <?php if ($row['jenis_item'] > 0): ?>
                                                <span class="badge badge-jenis"><?php echo $row['jenis_item']; ?> jenis</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo $row['NAMA_PELAYAN'] ?: '-'; ?></td>
                                        <td><?php echo date('d/m/Y H:i', strtotime($row['TANGGAL_PESAN'])); ?></td>
                                        <td>
                                            <div class="d-flex gap-2">
                                                <form method="POST" action="pesanan.php" style="display:inline;">
                                                    <input type="hidden" name="id_pemesanan" value="<?php echo $row['ID_PEMESANAN']; ?>">
                                                    <input type="hidden" name="jenis" value="offline">
                                                    <button type="submit" name="hapus_pesanan" class="btn btn-sm btn-danger"
                                                        onclick="return confirm('Hapus pesanan ini?')">
                                                        Hapus
                                                    </button>
                                                </form>
                                                <button class="btn btn-sm btn-info" onclick="cetakStruk('<?php echo $row['ID_PEMESANAN']; ?>')">
                                                    Struk
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>

                <!-- Tabel Pesanan Online -->
                <?php if ($current_view == 'online'): ?>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>Antrian</th>
                                    <th>ID Pesanan</th>
                                    <th>Platform</th>
                                    <th>Item</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = mysqli_fetch_array($pesanan_online)): ?>
                                    <tr>
                                        <td><strong class="fs-5">#<?php echo $row['NO_ANTRIAN']; ?></strong></td>
                                        <td><strong><?php echo $row['ID_PEMESANAN_ONLINE']; ?></strong></td>
                                        <td>
                                            <?php
                                            if (!empty($row['platform'])) {
                                                $platforms = explode(', ', $row['platform']);
                                                foreach ($platforms as $p) {
                                                    $color = 'secondary';
                                                    if ($p == 'GrabFood') $color = 'success';
                                                    if ($p == 'GoFood') $color = 'danger';
                                                    if ($p == 'ShopeeFood') $color = 'warning';
                                                    echo '<span class="badge bg-' . $color . ' badge-platform me-1">' . $p . '</span>';
                                                }
                                            } else {
                                                echo '<span class="badge bg-secondary">Unknown</span>';
                                            }
                                            ?>
                                        </td>
                                        <td>
                                            <span class="badge bg-primary"><?php echo $row['total_item'] ?: 0; ?> item</span>
                                            <?php if ($row['jenis_item'] > 0): ?>
                                                <span class="badge badge-jenis"><?php echo $row['jenis_item']; ?> jenis</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-2">
                                                <form method="POST" action="pesanan.php" style="display:inline;">
                                                    <input type="hidden" name="id_pemesanan" value="<?php echo $row['ID_PEMESANAN_ONLINE']; ?>">
                                                    <input type="hidden" name="jenis" value="online">
                                                    <button type="submit" name="hapus_pesanan" class="btn btn-sm btn-danger"
                                                        onclick="return confirm('Hapus pesanan ini?')">
                                                        Hapus
                                                    </button>
                                                </form>
                                                <button class="btn btn-sm btn-info" onclick="cetakStrukOnline('<?php echo $row['ID_PEMESANAN_ONLINE']; ?>')">
                                                    Struk
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Modal Pesan Offline dengan Pembayaran dan Pelayan -->
    <div class="modal fade" id="modalOffline" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form method="POST" action="pesanan.php" id="formOffline">
                    <div class="modal-header">
                        <h5 class="modal-title">Pesan Offline & Pembayaran</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row mb-4">
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Pelanggan *</label>
                                <select name="pelanggan" class="form-select" required>
                                    <option value="">Pilih Pelanggan</option>
                                    <?php
                                    mysqli_data_seek($pelanggan, 0);
                                    while ($p = mysqli_fetch_array($pelanggan)):
                                    ?>
                                        <option value="<?php echo $p['ID_PELANGGAN']; ?>">
                                            <?php echo $p['NAMA_PELANGGAN']; ?> (<?php echo $p['ID_PELANGGAN']; ?>)
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Meja (Opsional)</label>
                                <select name="meja" class="form-select">
                                    <option value="">Pilih Meja</option>
                                    <?php
                                    mysqli_data_seek($meja, 0);
                                    while ($m = mysqli_fetch_array($meja)):
                                    ?>
                                        <option value="<?php echo $m['ID_MEJA']; ?>">
                                            Meja <?php echo $m['NO_MEJA']; ?> (Kap: <?php echo $m['KAPASITAS_MEJA']; ?>)
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Pelayan *</label>
                                <select name="pelayan" class="form-select" required>
                                    <option value="">Pilih Pelayan</option>
                                    <?php
                                    mysqli_data_seek($pelayan, 0);
                                    while ($py = mysqli_fetch_array($pelayan)):
                                    ?>
                                        <option value="<?php echo $py['ID_PELAYAN']; ?>">
                                            <?php echo $py['NAMA_PELAYAN']; ?> (<?php echo $py['JABATAN_PELAYAN']; ?>)
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                        </div>

                        <h5 class="mb-3">Pilih Menu</h5>
                        <div class="mb-3">
                            <select class="form-select menu-select" id="selectMenuOffline" onchange="addSelectedMenu('offline')">
                                <option value="">-- Pilih Menu --</option>
                                <?php
                                mysqli_data_seek($menu, 0);
                                while ($mn = mysqli_fetch_array($menu)):
                                ?>
                                    <option value="<?php echo $mn['ID_MENU']; ?>"
                                        data-name="<?php echo htmlspecialchars($mn['NAMA_MENU']); ?>"
                                        data-price="<?php echo $mn['HARGA_MENU']; ?>"
                                        data-type="<?php echo $mn['JENIS_MENU']; ?>">
                                        <?php echo $mn['NAMA_MENU']; ?> - Rp <?php echo number_format($mn['HARGA_MENU'], 0, ',', '.'); ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div id="selectedMenuContainerOffline" class="mb-4 item-list">
                            <!-- Menu yang dipilih akan muncul di sini -->
                        </div>

                        <!-- Section Pembayaran -->
                        <div class="payment-section">
                            <h5 class="mb-3">Informasi Pembayaran</h5>
                            
                            <div class="payment-row">
                                <span>Total Pesanan:</span>
                                <span><strong id="totalPesananOffline">Rp 0</strong></span>
                                <input type="hidden" name="total_bayar" id="totalBayarInput" value="0">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Metode Pembayaran *</label>
                                <select name="metode_bayar" class="form-select" required>
                                    <option value="CASH">Cash (Tunai)</option>
                                    <option value="QRIS">QRIS</option>
                                    <option value="DEBIT">Kartu Debit</option>
                                    <option value="KREDIT">Kartu Kredit</option>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Uang Dibayarkan *</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" name="uang_dibayar" class="form-control" 
                                           id="uangDibayar" min="0" required oninput="hitungKembalian()">
                                </div>
                            </div>
                            
                            <div class="payment-row">
                                <span>Kembalian:</span>
                                <span id="kembalianText" class="kembalian">Rp 0</span>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" name="tambah_pesanan_offline" class="btn btn-primary">Simpan & Bayar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Pesan Online -->
    <div class="modal fade" id="modalOnline" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form method="POST" action="pesanan.php" id="formOnline">
                    <div class="modal-header">
                        <h5 class="modal-title">Pesan Online</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Platform *</label>
                                <select name="platform" class="form-select" required>
                                    <option value="">Pilih Platform</option>
                                    <?php
                                    mysqli_data_seek($platform, 0);
                                    while ($pl = mysqli_fetch_array($platform)):
                                        $name = '';
                                        if ($pl['GRABFOOD']) $name = 'GrabFood';
                                        elseif ($pl['GOFOOD']) $name = 'GoFood';
                                        elseif ($pl['SHOPEEFOOD']) $name = 'ShopeeFood';
                                    ?>
                                        <option value="<?php echo $pl['ID_PLATFORM']; ?>">
                                            <?php echo $name; ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Pelayan *</label>
                                <select name="pelayan" class="form-select" required>
                                    <option value="">Pilih Pelayan</option>
                                    <?php
                                    mysqli_data_seek($pelayan, 0);
                                    while ($py = mysqli_fetch_array($pelayan)):
                                    ?>
                                        <option value="<?php echo $py['ID_PELAYAN']; ?>">
                                            <?php echo $py['NAMA_PELAYAN']; ?> (<?php echo $py['JABATAN_PELAYAN']; ?>)
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                        </div>

                        <h5 class="mb-3">Pilih Menu</h5>
                        <div class="mb-3">
                            <select class="form-select menu-select" id="selectMenuOnline" onchange="addSelectedMenu('online')">
                                <option value="">-- Pilih Menu --</option>
                                <?php
                                mysqli_data_seek($menu, 0);
                                while ($mn = mysqli_fetch_array($menu)):
                                ?>
                                    <option value="<?php echo $mn['ID_MENU']; ?>"
                                        data-name="<?php echo htmlspecialchars($mn['NAMA_MENU']); ?>"
                                        data-price="<?php echo $mn['HARGA_MENU']; ?>"
                                        data-type="<?php echo $mn['JENIS_MENU']; ?>">
                                        <?php echo $mn['NAMA_MENU']; ?> - Rp <?php echo number_format($mn['HARGA_MENU'], 0, ',', '.'); ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div id="selectedMenuContainerOnline" class="mb-4 item-list">
                            <!-- Menu yang dipilih akan muncul di sini -->
                        </div>

                        <div class="total-box">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">Total Pesanan</h5>
                                <h4 class="text-primary mb-0" id="totalOnline">Rp 0</h4>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" name="tambah_pesanan_online" class="btn btn-primary">Simpan Pesanan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

	<script src="js/app.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>
    <script>
        // Object untuk menyimpan menu yang dipilih
        let selectedMenusOffline = {};
        let selectedMenusOnline = {};

        // Template untuk menu item
        const menuItemTemplate = (type, menuId, menuName, menuPrice, menuType, qty = 1) => {
            return `
                <div class="menu-item-card selected-menu-item" id="menuItem_${type}_${menuId}">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1">${menuName}</h6>
                            <small class="text-muted">${menuType} - Rp ${parseInt(menuPrice).toLocaleString('id-ID')}</small>
                        </div>
                        <div class="d-flex align-items-center">
                            <div class="qty-control">
                                <button type="button" class="qty-btn" onclick="updateQty('${type}', '${menuId}', -1)">-</button>
                                <input type="number" 
                                       name="${type === 'offline' ? 'menu_qty' : 'menu_qty_online'}[${menuId}]" 
                                       class="qty-input" 
                                       value="${qty}" 
                                       min="1" 
                                       onchange="updateQtyFromInput('${type}', '${menuId}', this.value)"
                                       id="qty_${type}_${menuId}">
                                <button type="button" class="qty-btn" onclick="updateQty('${type}', '${menuId}', 1)">+</button>
                            </div>
                            <button type="button" class="btn btn-sm btn-danger ms-3" onclick="removeMenu('${type}', '${menuId}')">
                                Hapus
                            </button>
                        </div>
                    </div>
                </div>
            `;
        };

        // Tambah menu yang dipilih
        function addSelectedMenu(type) {
            const selectId = type === 'offline' ? 'selectMenuOffline' : 'selectMenuOnline';
            const containerId = type === 'offline' ? 'selectedMenuContainerOffline' : 'selectedMenuContainerOnline';

            const select = document.getElementById(selectId);
            const selectedOption = select.options[select.selectedIndex];

            if (selectedOption.value) {
                const menuId = selectedOption.value;
                const menuName = selectedOption.dataset.name;
                const menuPrice = selectedOption.dataset.price;
                const menuType = selectedOption.dataset.type;

                // Simpan ke object
                if (type === 'offline') {
                    if (!selectedMenusOffline[menuId]) {
                        selectedMenusOffline[menuId] = {
                            name: menuName,
                            price: menuPrice,
                            type: menuType,
                            qty: 1
                        };
                        
                        // Tambahkan ke container
                        const container = document.getElementById(containerId);
                        container.innerHTML += menuItemTemplate(type, menuId, menuName, menuPrice, menuType, 1);
                    } else {
                        // Jika menu sudah ada, tambah quantity
                        selectedMenusOffline[menuId].qty += 1;
                        updateExistingQty(type, menuId);
                    }
                } else {
                    if (!selectedMenusOnline[menuId]) {
                        selectedMenusOnline[menuId] = {
                            name: menuName,
                            price: menuPrice,
                            type: menuType,
                            qty: 1
                        };
                        
                        // Tambahkan ke container
                        const container = document.getElementById(containerId);
                        container.innerHTML += menuItemTemplate(type, menuId, menuName, menuPrice, menuType, 1);
                    } else {
                        // Jika menu sudah ada, tambah quantity
                        selectedMenusOnline[menuId].qty += 1;
                        updateExistingQty(type, menuId);
                    }
                }

                // Reset select
                select.selectedIndex = 0;

                // Hitung total
                calculateTotal(type);
                
                // Untuk offline, hitung juga kembalian
                if (type === 'offline') {
                    hitungKembalian();
                }
            }
        }

        // Update quantity untuk menu yang sudah ada
        function updateExistingQty(type, menuId) {
            const input = document.getElementById(`qty_${type}_${menuId}`);
            if (input) {
                let currentQty = parseInt(input.value) || 0;
                input.value = currentQty + 1;
                
                // Update object
                if (type === 'offline' && selectedMenusOffline[menuId]) {
                    selectedMenusOffline[menuId].qty = currentQty + 1;
                } else if (type === 'online' && selectedMenusOnline[menuId]) {
                    selectedMenusOnline[menuId].qty = currentQty + 1;
                }
                
                calculateTotal(type);
                if (type === 'offline') hitungKembalian();
            }
        }

        // Update quantity
        function updateQty(type, menuId, change) {
            const input = document.getElementById(`qty_${type}_${menuId}`);
            let currentQty = parseInt(input.value) || 1;
            let newQty = currentQty + change;

            if (newQty < 1) newQty = 1;

            input.value = newQty;

            // Update object
            if (type === 'offline' && selectedMenusOffline[menuId]) {
                selectedMenusOffline[menuId].qty = newQty;
            } else if (type === 'online' && selectedMenusOnline[menuId]) {
                selectedMenusOnline[menuId].qty = newQty;
            }

            calculateTotal(type);
            
            // Untuk offline, hitung juga kembalian
            if (type === 'offline') {
                hitungKembalian();
            }
        }

        function updateQtyFromInput(type, menuId, value) {
            let qty = parseInt(value) || 1;
            if (qty < 1) qty = 1;

            document.getElementById(`qty_${type}_${menuId}`).value = qty;

            // Update object
            if (type === 'offline' && selectedMenusOffline[menuId]) {
                selectedMenusOffline[menuId].qty = qty;
            } else if (type === 'online' && selectedMenusOnline[menuId]) {
                selectedMenusOnline[menuId].qty = qty;
            }

            calculateTotal(type);
            
            // Untuk offline, hitung juga kembalian
            if (type === 'offline') {
                hitungKembalian();
            }
        }

        // Hapus menu
        function removeMenu(type, menuId) {
            const containerId = type === 'offline' ? 'selectedMenuContainerOffline' : 'selectedMenuContainerOnline';
            const item = document.getElementById(`menuItem_${type}_${menuId}`);

            if (item) {
                item.remove();

                // Hapus dari object
                if (type === 'offline') {
                    delete selectedMenusOffline[menuId];
                } else {
                    delete selectedMenusOnline[menuId];
                }

                calculateTotal(type);
                
                // Untuk offline, hitung juga kembalian
                if (type === 'offline') {
                    hitungKembalian();
                }
            }
        }

        // Hitung total
        function calculateTotal(type) {
            let total = 0;

            if (type === 'offline') {
                Object.values(selectedMenusOffline).forEach(menu => {
                    total += parseInt(menu.price) * menu.qty;
                });
                document.getElementById('totalOnline').textContent = 'Rp ' + total.toLocaleString('id-ID');
                document.getElementById('totalPesananOffline').textContent = 'Rp ' + total.toLocaleString('id-ID');
                document.getElementById('totalBayarInput').value = total;
            } else {
                Object.values(selectedMenusOnline).forEach(menu => {
                    total += parseInt(menu.price) * menu.qty;
                });
                document.getElementById('totalOnline').textContent = 'Rp ' + total.toLocaleString('id-ID');
            }
        }

        // Hitung kembalian untuk offline
        function hitungKembalian() {
            const totalBayar = parseFloat(document.getElementById('totalBayarInput').value) || 0;
            const uangDibayar = parseFloat(document.getElementById('uangDibayar').value) || 0;
            const kembalian = uangDibayar - totalBayar;
            
            const kembalianElement = document.getElementById('kembalianText');
            
            if (kembalian >= 0) {
                kembalianElement.textContent = 'Rp ' + kembalian.toLocaleString('id-ID');
                kembalianElement.className = 'kembalian';
            } else {
                kembalianElement.textContent = 'Rp -' + Math.abs(kembalian).toLocaleString('id-ID');
                kembalianElement.className = 'kembalian-negatif';
            }
        }

        // Reset modal saat ditutup
        document.getElementById('modalOffline')?.addEventListener('hidden.bs.modal', function() {
            document.getElementById('selectedMenuContainerOffline').innerHTML = '';
            document.getElementById('selectMenuOffline').selectedIndex = 0;
            document.getElementById('totalOnline').textContent = 'Rp 0';
            document.getElementById('totalPesananOffline').textContent = 'Rp 0';
            document.getElementById('uangDibayar').value = '';
            document.getElementById('kembalianText').textContent = 'Rp 0';
            document.getElementById('kembalianText').className = 'kembalian';
            selectedMenusOffline = {};
        });

        document.getElementById('modalOnline')?.addEventListener('hidden.bs.modal', function() {
            document.getElementById('selectedMenuContainerOnline').innerHTML = '';
            document.getElementById('selectMenuOnline').selectedIndex = 0;
            document.getElementById('totalOnline').textContent = 'Rp 0';
            selectedMenusOnline = {};
        });

        // Fungsi cetak struk
        function cetakStruk(id) {
            window.open('struk.php?id=' + id + '&type=offline', '_blank');
        }

        function cetakStrukOnline(id) {
            window.open('struk.php?id=' + id + '&type=online', '_blank');
        }

        // Auto close alert
        setTimeout(function() {
            document.querySelectorAll('.alert').forEach(alert => {
                new bootstrap.Alert(alert).close();
            });
        }, 5000);
        
        // Inisialisasi saat halaman dimuat
        document.addEventListener('DOMContentLoaded', function() {
            // Set minimum uang dibayar sesuai total
            document.getElementById('uangDibayar')?.addEventListener('input', hitungKembalian);
        });
    </script>
</body>

</html>