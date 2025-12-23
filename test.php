<?php
require('conn.php');

$current_view = isset($_GET['view']) ? $_GET['view'] : 'offline';

// Fungsi untuk pesanan offline
if (isset($_POST['tambah_pesanan_offline'])) {
    $id_pemesanan = mysqli_real_escape_string($con, $_POST['id_pemesanan']);
    $id_pelanggan = mysqli_real_escape_string($con, $_POST['id_pelanggan']);
    $id_meja = mysqli_real_escape_string($con, $_POST['id_meja']);
    $tanggal_pesan = date('Y-m-d H:i:s');
    $id_menu = $_POST['id_menu'];
    $jumlah = $_POST['jumlah'];

    // Hitung jumlah total pesanan
    $jumlah_pesanan = array_sum($jumlah);

    // Insert ke tabel memesan
    $query = "INSERT INTO memesan (ID_PEMESANAN, ID_PELANGGAN, ID_MEJA, TANGGAL_PESAN, JUMLAH_PESANAN) 
              VALUES ('$id_pemesanan', '$id_pelanggan', '$id_meja', '$tanggal_pesan', '$jumlah_pesanan')";

    if (mysqli_query($con, $query)) {
        // Insert ke tabel memesan_menu
        foreach ($id_menu as $index => $menu_id) {
            $menu_id = mysqli_real_escape_string($con, $menu_id);
            $jumlah_menu = intval($jumlah[$index]);

            for ($i = 0; $i < $jumlah_menu; $i++) {
                $query_detail = "INSERT INTO memesan_menu (ID_PEMESANAN, ID_MENU) 
                                 VALUES ('$id_pemesanan', '$menu_id')";
                mysqli_query($con, $query_detail);
            }
        }
        $_SESSION['success'] = "Pesanan offline berhasil ditambahkan!";
    } else {
        $_SESSION['error'] = "Gagal menambahkan pesanan: " . mysqli_error($con);
    }
}

// Fungsi untuk pesanan online
if (isset($_POST['tambah_pesanan_online'])) {
    $id_pemesanan_online = mysqli_real_escape_string($con, $_POST['id_pemesanan_online']);
    $id_platform = mysqli_real_escape_string($con, $_POST['id_platform']);
    $id_menu = $_POST['id_menu'];
    $jumlah = $_POST['jumlah'];

    // Generate nomor antrian
    $max_antrian = mysqli_query($con, "SELECT MAX(NO_ANTRIAN) as max FROM pemesanan_online");
    $row = mysqli_fetch_assoc($max_antrian);
    $no_antrian = $row['max'] ? $row['max'] + 1 : 1;

    // Insert ke tabel pemesanan_online
    $query = "INSERT INTO pemesanan_online (ID_PEMESANAN_ONLINE, NO_ANTRIAN) 
              VALUES ('$id_pemesanan_online', '$no_antrian')";

    if (mysqli_query($con, $query)) {
        $query_platform = "INSERT INTO platform_memesan_pemesanan_online (ID_PLATFORM, ID_PEMESANAN_ONLINE) 
                           VALUES ('$id_platform', '$id_pemesanan_online')";
        mysqli_query($con, $query_platform);

        foreach ($id_menu as $index => $menu_id) {
            $menu_id = mysqli_real_escape_string($con, $menu_id);
            $jumlah_menu = intval($jumlah[$index]);

            for ($i = 0; $i < $jumlah_menu; $i++) {
                $query_detail = "INSERT INTO pemesanan_online_memesan_menu (ID_PEMESANAN_ONLINE, ID_MENU) 
                                 VALUES ('$id_pemesanan_online', '$menu_id')";
                mysqli_query($con, $query_detail);
            }
        }
        $_SESSION['success'] = "Pesanan online berhasil ditambahkan! Antrian #$no_antrian";
    } else {
        $_SESSION['error'] = "Gagal menambahkan pesanan: " . mysqli_error($con);
    }
}

// Fungsi hapus pesanan
if (isset($_POST['hapus_pesanan'])) {
    $id_pemesanan = mysqli_real_escape_string($con, $_POST['id_pemesanan']);
    $jenis = $_POST['jenis'];

    if ($jenis == 'offline') {
        mysqli_query($con, "DELETE FROM memesan_menu WHERE ID_PEMESANAN = '$id_pemesanan'");
        mysqli_query($con, "DELETE FROM pelayan_melayani_pemesanan WHERE ID_PEMESANAN = '$id_pemesanan'");
        mysqli_query($con, "DELETE FROM memesan WHERE ID_PEMESANAN = '$id_pemesanan'");
        $_SESSION['success'] = "Pesanan offline berhasil dihapus!";
    } else {
        mysqli_query($con, "DELETE FROM pemesanan_online_memesan_menu WHERE ID_PEMESANAN_ONLINE = '$id_pemesanan'");
        mysqli_query($con, "DELETE FROM platform_memesan_pemesanan_online WHERE ID_PEMESANAN_ONLINE = '$id_pemesanan'");
        mysqli_query($con, "DELETE FROM pemesanan_online WHERE ID_PEMESANAN_ONLINE = '$id_pemesanan'");
        $_SESSION['success'] = "Pesanan online berhasil dihapus!";
    }
}

// Fungsi assign pelayan ke pesanan offline
if (isset($_POST['assign_pelayan'])) {
    $id_pemesanan = mysqli_real_escape_string($con, $_POST['id_pemesanan']);
    $id_pelayan = mysqli_real_escape_string($con, $_POST['id_pelayan']);

    // Cek apakah sudah ada pelayan
    $cek = mysqli_query($con, "SELECT * FROM pelayan_melayani_pemesanan WHERE ID_PEMESANAN = '$id_pemesanan'");

    if (mysqli_num_rows($cek) > 0) {
        // Update jika sudah ada
        $query = "UPDATE pelayan_melayani_pemesanan SET ID_PELAYAN = '$id_pelayan' WHERE ID_PEMESANAN = '$id_pemesanan'";
    } else {
        // Insert jika belum ada
        $query = "INSERT INTO pelayan_melayani_pemesanan (ID_PELAYAN, ID_PEMESANAN) 
                  VALUES ('$id_pelayan', '$id_pemesanan')";
    }

    if (mysqli_query($con, $query)) {
        $_SESSION['success'] = "Pelayan berhasil diassign!";
    } else {
        $_SESSION['error'] = "Gagal assign pelayan: " . mysqli_error($con);
    }
}

// Fungsi pembayaran
if (isset($_POST['bayar_pesanan'])) {
    $id_pembayaran = mysqli_real_escape_string($con, $_POST['id_pembayaran']);
    $id_pelanggan = mysqli_real_escape_string($con, $_POST['id_pelanggan']);
    $id_pelayan = mysqli_real_escape_string($con, $_POST['id_pelayan']);
    $total_pembayaran = floatval($_POST['total_pembayaran']);
    $metode_pembayaran = mysqli_real_escape_string($con, $_POST['metode_pembayaran']);

    $query = "INSERT INTO pembayaran (ID_PEMBAYARAN, ID_PELANGGAN, ID_PELAYAN, TOTAL_PEMBAYARAN, METODE_PEMBAYARAN) 
              VALUES ('$id_pembayaran', '$id_pelanggan', '$id_pelayan', '$total_pembayaran', '$metode_pembayaran')";

    if (mysqli_query($con, $query)) {
        $_SESSION['success'] = "Pembayaran berhasil dicatat!";
    } else {
        $_SESSION['error'] = "Gagal mencatat pembayaran: " . mysqli_error($con);
    }
}

// Query data pesanan offline
$pesanan_offline = mysqli_query($con, "
    SELECT m.*, p.NAMA_PELANGGAN, j.NO_MEJA, 
           GROUP_CONCAT(DISTINCT py.NAMA_PELAYAN SEPARATOR ', ') as pelayan,
           COUNT(DISTINCT mm.ID_MENU) as total_menu,
           SUM(menu.HARGA_MENU) as total_harga
    FROM memesan m
    LEFT JOIN pelanggan p ON m.ID_PELANGGAN = p.ID_PELANGGAN
    LEFT JOIN jenis_meja j ON m.ID_MEJA = j.ID_MEJA
    LEFT JOIN pelayan_melayani_pemesanan pmp ON m.ID_PEMESANAN = pmp.ID_PEMESANAN
    LEFT JOIN pelayan py ON pmp.ID_PELAYAN = py.ID_PELAYAN
    LEFT JOIN memesan_menu mm ON m.ID_PEMESANAN = mm.ID_PEMESANAN
    LEFT JOIN menu ON mm.ID_MENU = menu.ID_MENU
    GROUP BY m.ID_PEMESANAN
    ORDER BY m.TANGGAL_PESAN DESC
");

// Query data pesanan online
$pesanan_online = mysqli_query($con, "
    SELECT po.*, 
           GROUP_CONCAT(DISTINCT 
               CASE 
                   WHEN pl.GRABFOOD = 1 THEN 'GrabFood'
                   WHEN pl.GOFOOD = 1 THEN 'GoFood' 
                   WHEN pl.SHOPEEFOOD = 1 THEN 'ShopeeFood'
               END SEPARATOR ', '
           ) as platform,
           COUNT(DISTINCT pomm.ID_MENU) as total_menu,
           SUM(menu.HARGA_MENU) as total_harga
    FROM pemesanan_online po
    LEFT JOIN platform_memesan_pemesanan_online pmp ON po.ID_PEMESANAN_ONLINE = pmp.ID_PEMESANAN_ONLINE
    LEFT JOIN platform pl ON pmp.ID_PLATFORM = pl.ID_PLATFORM
    LEFT JOIN pemesanan_online_memesan_menu pomm ON po.ID_PEMESANAN_ONLINE = pomm.ID_PEMESANAN_ONLINE
    LEFT JOIN menu ON pomm.ID_MENU = menu.ID_MENU
    GROUP BY po.ID_PEMESANAN_ONLINE
    ORDER BY po.NO_ANTRIAN ASC
");

// Data dropdown
$pelanggan = mysqli_query($con, "SELECT * FROM pelanggan");
$meja = mysqli_query($con, "SELECT * FROM jenis_meja WHERE ID_MEJA NOT IN (SELECT ID_MEJA FROM memesan WHERE ID_MEJA IS NOT NULL)");
$menu = mysqli_query($con, "SELECT * FROM menu");
$pelayan = mysqli_query($con, "SELECT * FROM pelayan");
$platform = mysqli_query($con, "SELECT * FROM platform");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemesanan - Mie Juara</title>
    <link href="css/app.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
    <style>
        .status-badge {
            font-size: 0.8rem;
            padding: 0.25rem 0.5rem;
        }

        .table-hover tbody tr:hover {
            background-color: rgba(0, 123, 255, 0.05);
        }

        .action-buttons {
            min-width: 120px;
        }

        .meja-tersedia {
            background-color: #d4edda !important;
        }

        .meja-terisi {
            background-color: #f8d7da !important;
        }

        .select2-container--bootstrap-5 .select2-selection {
            min-height: 38px;
        }

        .select2-container--bootstrap-5 .select2-selection--single .select2-selection__rendered {
            padding-top: 0.25rem;
        }

        .card-header {
            border-bottom: 2px solid rgba(0, 0, 0, .125);
        }

        .modal-header {
            border-bottom: none;
            padding-bottom: 0;
        }

        .modal-footer {
            border-top: none;
            padding-top: 0;
        }

        .summary-card {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-left: 4px solid #0d6efd;
        }

        .summary-card.online {
            border-left-color: #198754;
        }

        .menu-item-card {
            border: 1px solid #dee2e6;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .menu-item-card:hover {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15);
        }

        .total-display {
            font-size: 1.25rem;
            font-weight: bold;
            color: #198754;
        }

        .platform-badge {
            font-size: 0.75rem;
            padding: 0.35rem 0.65rem;
        }

        .antrian-badge {
            font-size: 1rem;
            padding: 0.5rem 0.75rem;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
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
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?php echo $_SESSION['success'];
                        unset($_SESSION['success']); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?php echo $_SESSION['error'];
                        unset($_SESSION['error']); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3><i class="bi bi-cart me-2"></i> Pemesanan</h3>
                    <div class="btn-group" role="group">
                        <a href="?view=offline" class="btn btn-<?php echo $current_view == 'offline' ? 'primary' : 'outline-primary'; ?>">
                            <i class="bi bi-shop"></i> Pesanan Offline
                        </a>
                        <a href="?view=online" class="btn btn-<?php echo $current_view == 'online' ? 'primary' : 'outline-primary'; ?>">
                            <i class="bi bi-phone"></i> Pesanan Online
                        </a>
                        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalPembayaran">
                            <i class="bi bi-cash-coin"></i> Pembayaran
                        </button>
                    </div>
                </div>

                <!-- Pesanan Offline -->
                <?php if ($current_view == 'offline'): ?>
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                            <h5 class="mb-0 text-primary"><i class="bi bi-shop me-2"></i>Daftar Pesanan Offline</h5>
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahOffline">
                                <i class="bi bi-plus-circle me-1"></i> Tambah Pesanan
                            </button>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>ID Pesanan</th>
                                            <th>Pelanggan</th>
                                            <th>Meja</th>
                                            <th>Tanggal</th>
                                            <th>Total</th>
                                            <th>Status</th>
                                            <th class="text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if (mysqli_num_rows($pesanan_offline) > 0):
                                            mysqli_data_seek($pesanan_offline, 0);
                                            while ($row = mysqli_fetch_assoc($pesanan_offline)):
                                        ?>
                                                <tr>
                                                    <td>
                                                        <div class="fw-bold text-primary"><?php echo $row['ID_PEMESANAN']; ?></div>
                                                        <small class="text-muted"><?php echo $row['total_menu']; ?> item</small>
                                                    </td>
                                                    <td>
                                                        <div class="fw-semibold"><?php echo $row['NAMA_PELANGGAN']; ?></div>
                                                    </td>
                                                    <td>
                                                        <?php if ($row['NO_MEJA']): ?>
                                                            <span class="badge bg-info bg-opacity-10 text-info border border-info">
                                                                <i class="bi bi-table me-1"></i>Meja <?php echo $row['NO_MEJA']; ?>
                                                            </span>
                                                        <?php else: ?>
                                                            <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary">
                                                                <i class="bi bi-bag me-1"></i>Take Away
                                                            </span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <div><?php echo date('d/m/Y', strtotime($row['TANGGAL_PESAN'])); ?></div>
                                                        <small class="text-muted"><?php echo date('H:i', strtotime($row['TANGGAL_PESAN'])); ?></small>
                                                    </td>
                                                    <td class="fw-bold">Rp <?php echo number_format($row['total_harga'] ?? 0); ?></td>
                                                    <td>
                                                        <?php if ($row['pelayan']): ?>
                                                            <span class="badge bg-success bg-opacity-10 text-success border border-success">
                                                                <i class="bi bi-person-check me-1"></i><?php echo $row['pelayan']; ?>
                                                            </span>
                                                        <?php else: ?>
                                                            <span class="badge bg-warning bg-opacity-10 text-warning border border-warning">
                                                                <i class="bi bi-clock me-1"></i>Menunggu
                                                            </span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex justify-content-center gap-2">
                                                            <button class="btn btn-sm btn-outline-info" data-bs-toggle="modal"
                                                                data-bs-target="#modalDetailPesanan"
                                                                data-id="<?php echo $row['ID_PEMESANAN']; ?>"
                                                                data-jenis="offline">
                                                                <i class="bi bi-eye"></i>
                                                            </button>
                                                            <?php if (!$row['pelayan']): ?>
                                                                <button class="btn btn-sm btn-outline-warning" data-bs-toggle="modal"
                                                                    data-bs-target="#modalAssignPelayan"
                                                                    data-id="<?php echo $row['ID_PEMESANAN']; ?>">
                                                                    <i class="bi bi-person-plus"></i>
                                                                </button>
                                                            <?php endif; ?>
                                                            <form method="POST" class="d-inline"
                                                                onsubmit="return confirm('Hapus pesanan ini?')">
                                                                <input type="hidden" name="id_pemesanan" value="<?php echo $row['ID_PEMESANAN']; ?>">
                                                                <input type="hidden" name="jenis" value="offline">
                                                                <button type="submit" name="hapus_pesanan" class="btn btn-sm btn-outline-danger">
                                                                    <i class="bi bi-trash"></i>
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php
                                            endwhile;
                                        else:
                                            ?>
                                            <tr>
                                                <td colspan="7" class="text-center py-5">
                                                    <div class="text-muted">
                                                        <i class="bi bi-inbox display-6 mb-3"></i>
                                                        <p class="fs-5">Belum ada pesanan offline</p>
                                                        <p class="text-muted">Mulai dengan menambahkan pesanan baru</p>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Pesanan Online -->
                <?php if ($current_view == 'online'): ?>
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                            <h5 class="mb-0 text-success"><i class="bi bi-phone me-2"></i>Daftar Pesanan Online</h5>
                            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalTambahOnline">
                                <i class="bi bi-plus-circle me-1"></i> Tambah Pesanan
                            </button>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Antrian</th>
                                            <th>ID Pesanan</th>
                                            <th>Platform</th>
                                            <th>Total</th>
                                            <th>Status</th>
                                            <th class="text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if (mysqli_num_rows($pesanan_online) > 0):
                                            mysqli_data_seek($pesanan_online, 0);
                                            while ($row = mysqli_fetch_assoc($pesanan_online)):
                                        ?>
                                                <tr>
                                                    <td>
                                                        <div class="antrian-badge bg-primary text-white mx-auto">
                                                            #<?php echo $row['NO_ANTRIAN']; ?>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="fw-bold text-success"><?php echo $row['ID_PEMESANAN_ONLINE']; ?></div>
                                                        <small class="text-muted"><?php echo $row['total_menu']; ?> item</small>
                                                    </td>
                                                    <td>
                                                        <span class="platform-badge bg-warning text-dark border border-warning">
                                                            <i class="bi bi-phone me-1"></i><?php echo $row['platform'] ?: 'Tidak diketahui'; ?>
                                                        </span>
                                                    </td>
                                                    <td class="fw-bold">Rp <?php echo number_format($row['total_harga'] ?? 0); ?></td>
                                                    <td>
                                                        <?php if ($row['total_menu'] > 0): ?>
                                                            <span class="badge bg-success bg-opacity-10 text-success border border-success">
                                                                <i class="bi bi-check-circle me-1"></i>Siap Diantar
                                                            </span>
                                                        <?php else: ?>
                                                            <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary">
                                                                <i class="bi bi-clock me-1"></i>Menunggu
                                                            </span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex justify-content-center gap-2">
                                                            <button class="btn btn-sm btn-outline-info" data-bs-toggle="modal"
                                                                data-bs-target="#modalDetailPesanan"
                                                                data-id="<?php echo $row['ID_PEMESANAN_ONLINE']; ?>"
                                                                data-jenis="online">
                                                                <i class="bi bi-eye"></i>
                                                            </button>
                                                            <form method="POST" class="d-inline"
                                                                onsubmit="return confirm('Hapus pesanan ini?')">
                                                                <input type="hidden" name="id_pemesanan" value="<?php echo $row['ID_PEMESANAN_ONLINE']; ?>">
                                                                <input type="hidden" name="jenis" value="online">
                                                                <button type="submit" name="hapus_pesanan" class="btn btn-sm btn-outline-danger">
                                                                    <i class="bi bi-trash"></i>
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php
                                            endwhile;
                                        else:
                                            ?>
                                            <tr>
                                                <td colspan="6" class="text-center py-5">
                                                    <div class="text-muted">
                                                        <i class="bi bi-phone display-6 mb-3"></i>
                                                        <p class="fs-5">Belum ada pesanan online</p>
                                                        <p class="text-muted">Mulai dengan menambahkan pesanan baru</p>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Statistik -->
                <div class="row mt-4">
                    <div class="col-md-8">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title mb-4"><i class="bi bi-bar-chart me-2"></i>Statistik Pesanan</h5>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="card summary-card">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <h6 class="text-muted mb-2">Offline Hari Ini</h6>
                                                        <h3 class="text-primary mb-0">
                                                            <?php
                                                            $today = date('Y-m-d');
                                                            $offline_today = mysqli_query($con, "SELECT COUNT(*) as total FROM memesan WHERE DATE(TANGGAL_PESAN) = '$today'");
                                                            $row = mysqli_fetch_assoc($offline_today);
                                                            echo $row['total'];
                                                            ?>
                                                        </h3>
                                                    </div>
                                                    <div class="bg-primary bg-opacity-10 p-3 rounded-circle">
                                                        <i class="bi bi-shop text-primary fs-4"></i>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="card summary-card online">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <h6 class="text-muted mb-2">Online Hari Ini</h6>
                                                        <h3 class="text-success mb-0">
                                                            <?php
                                                            $online_today = mysqli_query($con, "SELECT COUNT(*) as total FROM pemesanan_online");
                                                            $row = mysqli_fetch_assoc($online_today);
                                                            echo $row['total'];
                                                            ?>
                                                        </h3>
                                                    </div>
                                                    <div class="bg-success bg-opacity-10 p-3 rounded-circle">
                                                        <i class="bi bi-phone text-success fs-4"></i>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title mb-3"><i class="bi bi-table me-2"></i>Status Meja</h5>
                                <div class="d-flex flex-column gap-2">
                                    <?php
                                    $meja_tersedia = mysqli_query($con, "
                                        SELECT j.*, 
                                               CASE WHEN m.ID_PEMESANAN IS NULL THEN 'tersedia' ELSE 'terisi' END as status
                                        FROM jenis_meja j
                                        LEFT JOIN memesan m ON j.ID_MEJA = m.ID_MEJA AND m.ID_MEJA IS NOT NULL
                                        ORDER BY j.NO_MEJA
                                    ");
                                    while ($m = mysqli_fetch_assoc($meja_tersedia)):
                                    ?>
                                        <div class="d-flex justify-content-between align-items-center p-2 border rounded <?php echo $m['status'] == 'tersedia' ? 'bg-success bg-opacity-10' : 'bg-danger bg-opacity-10'; ?>">
                                            <div>
                                                <span class="fw-semibold">Meja <?php echo $m['NO_MEJA']; ?></span>
                                                <small class="text-muted ms-2">(<?php echo $m['KAPASITAS_MEJA']; ?> kursi)</small>
                                            </div>
                                            <span class="badge <?php echo $m['status'] == 'tersedia' ? 'bg-success' : 'bg-danger'; ?>">
                                                <?php echo $m['status'] == 'tersedia' ? 'Tersedia' : 'Terisi'; ?>
                                            </span>
                                        </div>
                                    <?php endwhile; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Pesanan Offline -->
    <div class="modal fade" id="modalTambahOffline" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content border-0 shadow-lg">
                <form method="POST" action="">
                    <div class="modal-header bg-primary text-white rounded-top">
                        <h5 class="modal-title"><i class="bi bi-shop me-2"></i>Tambah Pesanan Offline</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">ID Pesanan</label>
                                <input type="text" name="id_pemesanan" class="form-control fw-bold text-primary" required
                                    value="OF<?php echo substr(date('YmdHis'), 2, 12); ?>" readonly>
                                <small class="text-muted">ID otomatis generated</small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Pelanggan</label>
                                <select name="id_pelanggan" class="form-control select2-pelanggan" required
                                    data-placeholder="Pilih atau ketik nama pelanggan...">
                                    <option value=""></option>
                                    <?php
                                    mysqli_data_seek($pelanggan, 0);
                                    while ($p = mysqli_fetch_assoc($pelanggan)):
                                        $membership = $p['MEMBERSHIP_PELANGGAN'] ? ' (Member)' : '';
                                        $jenis_kelamin = $p['JENIS_KELAMIN_PELANGGAN'] ? '♂' : '♀';
                                    ?>
                                        <option value="<?php echo $p['ID_PELANGGAN']; ?>"
                                            data-nama="<?php echo $p['NAMA_PELANGGAN']; ?>"
                                            data-nohp="<?php echo $p['NOHP_PELANGGAN']; ?>"
                                            data-email="<?php echo $p['EMAIL_PELANGGAN']; ?>"
                                            data-member="<?php echo $p['MEMBERSHIP_PELANGGAN']; ?>">
                                            <?php echo $jenis_kelamin . ' ' . $p['NAMA_PELANGGAN'] . $membership . ' - ' . $p['NOHP_PELANGGAN']; ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                                <div id="info-pelanggan" class="mt-2 p-2 bg-light rounded d-none">
                                    <small class="text-muted">Info: <span id="pelanggan-detail"></span></small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Meja <small class="text-muted">(Opsional untuk Take Away)</small></label>
                                <select name="id_meja" class="form-control select2-meja"
                                    data-placeholder="Pilih meja atau biarkan kosong untuk Take Away...">
                                    <option value=""></option>
                                    <?php
                                    mysqli_data_seek($meja, 0);
                                    while ($m = mysqli_fetch_assoc($meja)):
                                    ?>
                                        <option value="<?php echo $m['ID_MEJA']; ?>"
                                            data-kapasitas="<?php echo $m['KAPASITAS_MEJA']; ?>">
                                            Meja <?php echo $m['NO_MEJA']; ?> (Kapasitas: <?php echo $m['KAPASITAS_MEJA']; ?> orang)
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                        </div>

                        <hr class="my-4">

                        <h5 class="mb-3"><i class="bi bi-menu-button me-2"></i>Menu Pesanan</h5>
                        <div id="menu-container-offline">
                            <div class="menu-item-card p-3 mb-3">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Menu</label>
                                        <select name="id_menu[]" class="form-control menu-select select2-menu" required
                                            data-placeholder="Pilih menu...">
                                            <option value=""></option>
                                            <?php
                                            mysqli_data_seek($menu, 0);
                                            while ($mn = mysqli_fetch_assoc($menu)):
                                            ?>
                                                <option value="<?php echo $mn['ID_MENU']; ?>"
                                                    data-harga="<?php echo $mn['HARGA_MENU']; ?>"
                                                    data-jenis="<?php echo $mn['JENIS_MENU']; ?>">
                                                    <?php echo $mn['NAMA_MENU']; ?> - Rp <?php echo number_format($mn['HARGA_MENU']); ?>
                                                    <small class="text-muted">(<?php echo $mn['JENIS_MENU']; ?>)</small>
                                                </option>
                                            <?php endwhile; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">Jumlah</label>
                                        <div class="input-group">
                                            <button type="button" class="btn btn-outline-secondary btn-qty-minus">-</button>
                                            <input type="number" name="jumlah[]" class="form-control qty text-center" value="1" min="1" required>
                                            <button type="button" class="btn btn-outline-secondary btn-qty-plus">+</button>
                                        </div>
                                    </div>
                                    <div class="col-md-2 d-flex align-items-end">
                                        <button type="button" class="btn btn-danger btn-sm w-100 remove-menu">
                                            <i class="bi bi-trash me-1"></i> Hapus
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <button type="button" id="tambah-menu-offline" class="btn btn-outline-primary btn-sm mt-2">
                            <i class="bi bi-plus-circle me-1"></i> Tambah Menu Lain
                        </button>

                        <div class="mt-4 p-4 bg-light rounded border">
                            <h6 class="mb-3"><i class="bi bi-receipt me-2"></i>Ringkasan Pesanan</h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <p class="mb-2">Total Item: <span class="badge bg-primary" id="total-item">1</span></p>
                                    <p class="mb-0">Jumlah Menu: <span class="fw-semibold" id="jumlah-menu">1</span> jenis</p>
                                </div>
                                <div class="col-md-6 text-end">
                                    <h5 class="total-display mb-0" id="total-harga-offline">Rp 0</h5>
                                    <small class="text-muted">Belum termasuk PPN</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="bi bi-x-circle me-1"></i> Batal
                        </button>
                        <button type="submit" name="tambah_pesanan_offline" class="btn btn-primary">
                            <i class="bi bi-check-circle me-1"></i> Simpan Pesanan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Pesanan Online -->
    <div class="modal fade" id="modalTambahOnline" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content border-0 shadow-lg">
                <form method="POST" action="">
                    <div class="modal-header bg-success text-white rounded-top">
                        <h5 class="modal-title"><i class="bi bi-phone me-2"></i>Tambah Pesanan Online</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">ID Pesanan Online</label>
                                <input type="text" name="id_pemesanan_online" class="form-control fw-bold text-success" required
                                    value="ON<?php echo substr(date('YmdHis'), 2, 12); ?>" readonly>
                                <small class="text-muted">ID otomatis generated</small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Platform</label>
                                <select name="id_platform" class="form-control select2-platform" required
                                    data-placeholder="Pilih platform...">
                                    <option value=""></option>
                                    <?php
                                    mysqli_data_seek($platform, 0);
                                    while ($pl = mysqli_fetch_assoc($platform)):
                                        $platform_name = '';
                                        if ($pl['GRABFOOD']) $platform_name = 'GrabFood';
                                        if ($pl['GOFOOD']) $platform_name = 'GoFood';
                                        if ($pl['SHOPEEFOOD']) $platform_name = 'ShopeeFood';
                                    ?>
                                        <option value="<?php echo $pl['ID_PLATFORM']; ?>">
                                            <i class="bi bi-phone me-1"></i><?php echo $platform_name; ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                        </div>

                        <hr class="my-4">

                        <h5 class="mb-3"><i class="bi bi-menu-button me-2"></i>Menu Pesanan</h5>
                        <div id="menu-container-online">
                            <div class="menu-item-card p-3 mb-3">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Menu</label>
                                        <select name="id_menu[]" class="form-control menu-select select2-menu-online" required
                                            data-placeholder="Pilih menu...">
                                            <option value=""></option>
                                            <?php
                                            mysqli_data_seek($menu, 0);
                                            while ($mn = mysqli_fetch_assoc($menu)):
                                            ?>
                                                <option value="<?php echo $mn['ID_MENU']; ?>"
                                                    data-harga="<?php echo $mn['HARGA_MENU']; ?>"
                                                    data-jenis="<?php echo $mn['JENIS_MENU']; ?>">
                                                    <?php echo $mn['NAMA_MENU']; ?> - Rp <?php echo number_format($mn['HARGA_MENU']); ?>
                                                    <small class="text-muted">(<?php echo $mn['JENIS_MENU']; ?>)</small>
                                                </option>
                                            <?php endwhile; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">Jumlah</label>
                                        <div class="input-group">
                                            <button type="button" class="btn btn-outline-secondary btn-qty-minus">-</button>
                                            <input type="number" name="jumlah[]" class="form-control qty text-center" value="1" min="1" required>
                                            <button type="button" class="btn btn-outline-secondary btn-qty-plus">+</button>
                                        </div>
                                    </div>
                                    <div class="col-md-2 d-flex align-items-end">
                                        <button type="button" class="btn btn-danger btn-sm w-100 remove-menu">
                                            <i class="bi bi-trash me-1"></i> Hapus
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <button type="button" id="tambah-menu-online" class="btn btn-outline-success btn-sm mt-2">
                            <i class="bi bi-plus-circle me-1"></i> Tambah Menu Lain
                        </button>

                        <div class="mt-4 p-4 bg-light rounded border">
                            <h6 class="mb-3"><i class="bi bi-receipt me-2"></i>Ringkasan Pesanan</h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <p class="mb-2">Total Item: <span class="badge bg-success" id="total-item-online">1</span></p>
                                    <p class="mb-0">Jumlah Menu: <span class="fw-semibold" id="jumlah-menu-online">1</span> jenis</p>
                                </div>
                                <div class="col-md-6 text-end">
                                    <h5 class="total-display mb-0" id="total-harga-online">Rp 0</h5>
                                    <small class="text-muted">Belum termasuk PPN</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="bi bi-x-circle me-1"></i> Batal
                        </button>
                        <button type="submit" name="tambah_pesanan_online" class="btn btn-success">
                            <i class="bi bi-check-circle me-1"></i> Simpan Pesanan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Assign Pelayan -->
    <div class="modal fade" id="modalAssignPelayan" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content border-0 shadow-lg">
                <form method="POST" action="">
                    <div class="modal-header bg-warning text-dark rounded-top">
                        <h5 class="modal-title"><i class="bi bi-person-plus me-2"></i>Assign Pelayan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="id_pemesanan" id="assign_pemesanan_id">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Pilih Pelayan</label>
                            <select name="id_pelayan" class="form-control select2-pelayan" required
                                data-placeholder="Pilih atau ketik nama pelayan...">
                                <option value=""></option>
                                <?php
                                mysqli_data_seek($pelayan, 0);
                                while ($py = mysqli_fetch_assoc($pelayan)):
                                    $jenis_kelamin = $py['JENIS_KELAMIN_PELAYAN'] ? '♂' : '♀';
                                ?>
                                    <option value="<?php echo $py['ID_PELAYAN']; ?>"
                                        data-jabatan="<?php echo $py['JABATAN_PELAYAN']; ?>"
                                        data-nohp="<?php echo $py['NOHP_PELAYAN']; ?>">
                                        <?php echo $jenis_kelamin . ' ' . $py['NAMA_PELAYAN']; ?> - <?php echo $py['JABATAN_PELAYAN']; ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div id="info-pelayan" class="mt-2 p-2 bg-light rounded d-none">
                            <small class="text-muted">Info: <span id="pelayan-detail"></span></small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="bi bi-x-circle me-1"></i> Batal
                        </button>
                        <button type="submit" name="assign_pelayan" class="btn btn-warning">
                            <i class="bi bi-person-check me-1"></i> Assign Pelayan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Pembayaran -->
    <div class="modal fade" id="modalPembayaran" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content border-0 shadow-lg">
                <form method="POST" action="">
                    <div class="modal-header bg-success text-white rounded-top">
                        <h5 class="modal-title"><i class="bi bi-cash-coin me-2"></i>Pembayaran</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label fw-semibold">ID Pembayaran</label>
                                <input type="text" name="id_pembayaran" class="form-control fw-bold text-success" required
                                    value="PAY-<?php echo date('YmdHis'); ?>">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Pelanggan</label>
                                <select name="id_pelanggan" class="form-control select2-pelanggan" required
                                    data-placeholder="Pilih atau ketik nama pelanggan...">
                                    <option value=""></option>
                                    <?php
                                    mysqli_data_seek($pelanggan, 0);
                                    while ($p = mysqli_fetch_assoc($pelanggan)):
                                    ?>
                                        <option value="<?php echo $p['ID_PELANGGAN']; ?>">
                                            <?php echo $p['NAMA_PELANGGAN']; ?> - <?php echo $p['NOHP_PELANGGAN']; ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Pelayan</label>
                                <select name="id_pelayan" class="form-control select2-pelayan-bayar" required
                                    data-placeholder="Pilih atau ketik nama pelayan...">
                                    <option value=""></option>
                                    <?php
                                    mysqli_data_seek($pelayan, 0);
                                    while ($py = mysqli_fetch_assoc($pelayan)):
                                    ?>
                                        <option value="<?php echo $py['ID_PELAYAN']; ?>">
                                            <?php echo $py['NAMA_PELAYAN']; ?> - <?php echo $py['JABATAN_PELAYAN']; ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Total Pembayaran</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" name="total_pembayaran" class="form-control" required min="0" step="500">
                                </div>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Metode Pembayaran</label>
                                <select name="metode_pembayaran" class="form-control select2-metode" required>
                                    <option value="cash">Cash (Tunai)</option>
                                    <option value="debit">Kartu Debit</option>
                                    <option value="kredit">Kartu Kredit</option>
                                    <option value="qris">QRIS</option>
                                    <option value="ewallet">E-Wallet</option>
                                    <option value="transfer">Transfer Bank</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="bi bi-x-circle me-1"></i> Batal
                        </button>
                        <button type="submit" name="bayar_pesanan" class="btn btn-success">
                            <i class="bi bi-check-circle me-1"></i> Simpan Pembayaran
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Detail Pesanan -->
    <div class="modal fade" id="modalDetailPesanan" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-info text-white rounded-top">
                    <h5 class="modal-title"><i class="bi bi-info-circle me-2"></i>Detail Pesanan</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="detail-pesanan-content">
                    <div class="text-center py-5">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2">Memuat detail pesanan...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript Libraries -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        $(document).ready(function() {
            $('.select2-pelanggan').select2({
                dropdownParent: $('#modalTambahOffline'),
                theme: 'bootstrap-5',
                width: '100%',
                allowClear: true,
                tags: true,
                language: {
                    noResults: function() {
                        return "Tidak ditemukan, ketik untuk mencari...";
                    }
                },
                templateResult: formatPelanggan,
                templateSelection: formatPelangganSelection
            });

            // Initialize Select2 for pelayan
            $('.select2-pelayan-offline').select2({
                dropdownParent: $('#modalTambahOffline'),
                theme: 'bootstrap-5',
                width: '100%',
                allowClear: true,
                language: {
                    noResults: function() {
                        return "Tidak ditemukan, ketik untuk mencari...";
                    }
                },
                templateResult: formatPelayan,
                templateSelection: formatPelayanSelection
            });

            $('.select2-pelayan').select2({
                dropdownParent: $('#modalAssignPelayan'),
                theme: 'bootstrap-5',
                width: '100%',
                allowClear: true,
                language: {
                    noResults: function() {
                        return "Tidak ditemukan, ketik untuk mencari...";
                    }
                },
                templateResult: formatPelayan,
                templateSelection: formatPelayanSelection
            });

            $('.select2-pelayan-bayar').select2({
                dropdownParent: $('#modalPembayaran'),
                theme: 'bootstrap-5',
                width: '100%',
                allowClear: true,
                language: {
                    noResults: function() {
                        return "Tidak ditemukan, ketik untuk mencari...";
                    }
                },
                templateResult: formatPelayan,
                templateSelection: formatPelayanSelection
            });

            // Initialize Select2 for menu
            $('.select2-menu').select2({
                dropdownParent: $('#modalTambahOffline'),
                theme: 'bootstrap-5',
                width: '100%',
                allowClear: true,
                language: {
                    noResults: function() {
                        return "Tidak ditemukan, ketik untuk mencari...";
                    }
                },
                templateResult: formatMenu,
                templateSelection: formatMenuSelection
            });

            $('.select2-menu-online').select2({
                dropdownParent: $('#modalTambahOnline'),
                theme: 'bootstrap-5',
                width: '100%',
                allowClear: true,
                language: {
                    noResults: function() {
                        return "Tidak ditemukan, ketik untuk mencari...";
                    }
                },
                templateResult: formatMenu,
                templateSelection: formatMenuSelection
            });

            // Initialize Select2 for meja
            $('.select2-meja').select2({
                dropdownParent: $('#modalTambahOffline'),
                theme: 'bootstrap-5',
                width: '100%',
                placeholder: "Pilih meja atau biarkan kosong untuk Take Away",
                allowClear: true
            });

            // Initialize Select2 for platform
            $('.select2-platform').select2({
                dropdownParent: $('#modalTambahOnline'),
                theme: 'bootstrap-5',
                width: '100%',
                placeholder: "Pilih platform",
                allowClear: false
            });

            // Initialize Select2 for metode pembayaran
            $('.select2-metode').select2({
                dropdownParent: $('#modalPembayaran'),
                theme: 'bootstrap-5',
                width: '100%',
                placeholder: "Pilih metode pembayaran",
                allowClear: false,
                minimumResultsForSearch: -1
            });

            // Format display for pelanggan dropdown
            function formatPelanggan(pelanggan) {
                if (!pelanggan.id) {
                    return pelanggan.text;
                }

                const $wrapper = $('<span></span>');
                const nama = $(pelanggan.element).data('nama') || '';
                const nohp = $(pelanggan.element).data('nohp') || '';
                const member = $(pelanggan.element).data('member');

                $wrapper.append('<span class="fw-semibold">' + pelanggan.text + '</span>');

                if (member == 1) {
                    $wrapper.append(' <span class="badge bg-success ms-1">Member</span>');
                }

                return $wrapper;
            }

            function formatPelangganSelection(pelanggan) {
                if (!pelanggan.id) {
                    return pelanggan.text;
                }
                const nama = $(pelanggan.element).data('nama') || pelanggan.text;
                return nama;
            }

            // Format display for pelayan dropdown
            function formatPelayan(pelayan) {
                if (!pelayan.id) {
                    return pelayan.text;
                }

                const $wrapper = $('<span></span>');
                const jabatan = $(pelayan.element).data('jabatan') || '';

                $wrapper.append('<span class="fw-semibold">' + pelayan.text + '</span>');

                if (jabatan) {
                    $wrapper.append(' <span class="badge bg-info ms-1">' + jabatan + '</span>');
                }

                return $wrapper;
            }

            function formatPelayanSelection(pelayan) {
                if (!pelayan.id) {
                    return pelayan.text;
                }
                return pelayan.text.split(' - ')[0];
            }

            // Format display for menu dropdown
            function formatMenu(menu) {
                if (!menu.id) {
                    return menu.text;
                }

                const $wrapper = $('<span></span>');
                const harga = $(menu.element).data('harga') || 0;
                const jenis = $(menu.element).data('jenis') || '';

                $wrapper.append('<span class="fw-semibold">' + menu.text.split(' - ')[0] + '</span>');
                $wrapper.append('<br><small class="text-muted">Rp ' + harga.toLocaleString('id-ID') + '</small>');

                if (jenis) {
                    $wrapper.append(' <span class="badge bg-secondary ms-1">' + jenis + '</span>');
                }

                return $wrapper;
            }

            function formatMenuSelection(menu) {
                if (!menu.id) {
                    return menu.text;
                }
                return menu.text.split(' - ')[0];
            }

            // Show pelanggan info when selected
            $(document).on('change', '.select2-pelanggan', function() {
                const selected = $(this).find('option:selected');
                const nama = selected.data('nama');
                const nohp = selected.data('nohp');
                const email = selected.data('email');
                const member = selected.data('member');

                if (nama) {
                    let info = nama;
                    if (nohp) info += ' | ' + nohp;
                    if (email) info += ' | ' + email;
                    if (member == 1) info += ' | Member';

                    $('#pelanggan-detail').text(info);
                    $('#info-pelanggan').removeClass('d-none');
                } else {
                    $('#info-pelanggan').addClass('d-none');
                }
            });

            // Show pelayan info when selected
            $(document).on('change', '.select2-pelayan', function() {
                const selected = $(this).find('option:selected');
                const jabatan = selected.data('jabatan');
                const nohp = selected.data('nohp');

                if (jabatan) {
                    let info = jabatan;
                    if (nohp) info += ' | ' + nohp;

                    $('#pelayan-detail').text(info);
                    $('#info-pelayan').removeClass('d-none');
                } else {
                    $('#info-pelayan').addClass('d-none');
                }
            });

            // Hitung total harga
            function hitungTotal(containerId, totalItemId, totalHargaId, jumlahMenuId) {
                let totalItem = 0;
                let totalHarga = 0;
                let jumlahMenu = 0;

                $(`#${containerId} .menu-item-card`).each(function() {
                    const select = $(this).find('.menu-select');
                    const selectedOption = select.find('option:selected');
                    const harga = selectedOption.data('harga') || 0;
                    const qty = parseInt($(this).find('.qty').val()) || 0;

                    if (selectedOption.val()) {
                        totalItem += qty;
                        totalHarga += harga * qty;
                        jumlahMenu++;
                    }
                });

                $(`#${totalItemId}`).text(totalItem);
                $(`#${totalHargaId}`).text('Rp ' + totalHarga.toLocaleString('id-ID'));
                if (jumlahMenuId) {
                    $(`#${jumlahMenuId}`).text(jumlahMenu);
                }
            }

            // Initialize calculation
            setTimeout(function() {
                hitungTotal('menu-container-offline', 'total-item', 'total-harga-offline', 'jumlah-menu');
                hitungTotal('menu-container-online', 'total-item-online', 'total-harga-online', 'jumlah-menu-online');
            }, 500);

            // Quantity buttons
            $(document).on('click', '.btn-qty-minus', function() {
                const input = $(this).siblings('.qty');
                const current = parseInt(input.val()) || 1;
                if (current > 1) {
                    input.val(current - 1);
                    input.trigger('change');
                }
            });

            $(document).on('click', '.btn-qty-plus', function() {
                const input = $(this).siblings('.qty');
                const current = parseInt(input.val()) || 1;
                input.val(current + 1);
                input.trigger('change');
            });

            // Tambah menu item untuk offline
            $('#tambah-menu-offline').click(function() {
                const menuItem = `
                <div class="menu-item-card p-3 mb-3">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Menu</label>
                            <select name="id_menu[]" class="form-control menu-select select2-menu" required
                                    data-placeholder="Pilih menu...">
                                <option value=""></option>
                                <?php
                                mysqli_data_seek($menu, 0);
                                while ($mn = mysqli_fetch_assoc($menu)):
                                ?>
                                    <option value="<?php echo $mn['ID_MENU']; ?>" 
                                            data-harga="<?php echo $mn['HARGA_MENU']; ?>"
                                            data-jenis="<?php echo $mn['JENIS_MENU']; ?>">
                                        <?php echo $mn['NAMA_MENU']; ?> - Rp <?php echo number_format($mn['HARGA_MENU']); ?>
                                        <small class="text-muted">(<?php echo $mn['JENIS_MENU']; ?>)</small>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Jumlah</label>
                            <div class="input-group">
                                <button type="button" class="btn btn-outline-secondary btn-qty-minus">-</button>
                                <input type="number" name="jumlah[]" class="form-control qty text-center" value="1" min="1" required>
                                <button type="button" class="btn btn-outline-secondary btn-qty-plus">+</button>
                            </div>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="button" class="btn btn-danger btn-sm w-100 remove-menu">
                                <i class="bi bi-trash me-1"></i> Hapus
                            </button>
                        </div>
                    </div>
                </div>`;
                $('#menu-container-offline').append(menuItem);

                // Initialize Select2 for new menu
                $('#menu-container-offline .menu-item-card:last .select2-menu').select2({
                    theme: 'bootstrap-5',
                    width: '100%',
                    allowClear: true,
                    language: {
                        noResults: function() {
                            return "Tidak ditemukan, ketik untuk mencari...";
                        }
                    },
                    templateResult: formatMenu,
                    templateSelection: formatMenuSelection
                });

                hitungTotal('menu-container-offline', 'total-item', 'total-harga-offline', 'jumlah-menu');
            });

            // Tambah menu item untuk online
            $('#tambah-menu-online').click(function() {
                const menuItem = `
                <div class="menu-item-card p-3 mb-3">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Menu</label>
                            <select name="id_menu[]" class="form-control menu-select select2-menu" required
                                    data-placeholder="Pilih menu...">
                                <option value=""></option>
                                <?php
                                mysqli_data_seek($menu, 0);
                                while ($mn = mysqli_fetch_assoc($menu)):
                                ?>
                                    <option value="<?php echo $mn['ID_MENU']; ?>" 
                                            data-harga="<?php echo $mn['HARGA_MENU']; ?>"
                                            data-jenis="<?php echo $mn['JENIS_MENU']; ?>">
                                        <?php echo $mn['NAMA_MENU']; ?> - Rp <?php echo number_format($mn['HARGA_MENU']); ?>
                                        <small class="text-muted">(<?php echo $mn['JENIS_MENU']; ?>)</small>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Jumlah</label>
                            <div class="input-group">
                                <button type="button" class="btn btn-outline-secondary btn-qty-minus">-</button>
                                <input type="number" name="jumlah[]" class="form-control qty text-center" value="1" min="1" required>
                                <button type="button" class="btn btn-outline-secondary btn-qty-plus">+</button>
                            </div>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="button" class="btn btn-danger btn-sm w-100 remove-menu">
                                <i class="bi bi-trash me-1"></i> Hapus
                            </button>
                        </div>
                    </div>
                </div>`;
                $('#menu-container-online').append(menuItem);

                // Initialize Select2 for new menu
                $('#menu-container-online .menu-item-card:last .select2-menu').select2({
                    theme: 'bootstrap-5',
                    width: '100%',
                    allowClear: true,
                    language: {
                        noResults: function() {
                            return "Tidak ditemukan, ketik untuk mencari...";
                        }
                    },
                    templateResult: formatMenu,
                    templateSelection: formatMenuSelection
                });

                hitungTotal('menu-container-online', 'total-item-online', 'total-harga-online', 'jumlah-menu-online');
            });

            // Hapus menu item
            $(document).on('click', '.remove-menu', function() {
                const container = $(this).closest('#menu-container-offline, #menu-container-online');
                if (container.find('.menu-item-card').length > 1) {
                    $(this).closest('.menu-item-card').remove();

                    if (container.attr('id') === 'menu-container-offline') {
                        hitungTotal('menu-container-offline', 'total-item', 'total-harga-offline', 'jumlah-menu');
                    } else {
                        hitungTotal('menu-container-online', 'total-item-online', 'total-harga-online', 'jumlah-menu-online');
                    }
                } else {
                    alert('Minimal harus ada 1 menu pesanan');
                }
            });

            // Update total ketika pilih menu atau ubah jumlah
            $(document).on('change', '.menu-select, .qty', function() {
                const container = $(this).closest('#menu-container-offline, #menu-container-online');
                if (container.attr('id') === 'menu-container-offline') {
                    hitungTotal('menu-container-offline', 'total-item', 'total-harga-offline', 'jumlah-menu');
                } else {
                    hitungTotal('menu-container-online', 'total-item-online', 'total-harga-online', 'jumlah-menu-online');
                }
            });

            // Modal assign pelayan
            $('#modalAssignPelayan').on('show.bs.modal', function(event) {
                const button = $(event.relatedTarget);
                const idPemesanan = button.data('id');
                $(this).find('#assign_pemesanan_id').val(idPemesanan);

                // Reset and initialize select2
                $(this).find('.select2-pelayan').val(null).trigger('change');
                $('#info-pelayan').addClass('d-none');
            });

            // Modal detail pesanan
            // Di file pesanan.php, ubah bagian AJAX:
            $('#modalDetailPesanan').on('show.bs.modal', function(event) {
                const button = $(event.relatedTarget);
                const idPemesanan = button.data('id');
                const jenis = button.data('jenis');

                $.ajax({
                    url: 'detail_pesanan.php', // Ganti dengan nama file detail yang benar
                    type: 'GET', // Gunakan GET jika menggunakan $_GET
                    data: {
                        id: idPemesanan,
                        jenis: jenis
                    },
                    beforeSend: function() {
                        $('#detail-pesanan-content').html(`
            <div class="text-center py-5">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-2">Memuat detail pesanan...</p>
            </div>
        `);
                    },
                    success: function(response) {
                        $('#detail-pesanan-content').html(response);
                    },
                    error: function() {
                        $('#detail-pesanan-content').html(`
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-triangle"></i>
                Gagal memuat detail pesanan. Silakan coba lagi.
            </div>
        `);
                    }
                });
            });

            // Reset modals when closed
            $('.modal').on('hidden.bs.modal', function() {
                // Reset forms except for detail modal
                if (!$(this).attr('id').includes('Detail')) {
                    $(this).find('form')[0].reset();

                    // Reset Select2
                    $(this).find('.select2').val(null).trigger('change');

                    // Hide info panels
                    $(this).find('.bg-light').addClass('d-none');

                    // Reset menu containers to one item
                    if ($(this).attr('id').includes('Tambah')) {
                        const containerId = $(this).attr('id').includes('Offline') ? 'menu-container-offline' : 'menu-container-online';
                        const $container = $('#' + containerId);

                        // Keep only the first item
                        $container.find('.menu-item-card:gt(0)').remove();

                        // Reset the first item
                        $container.find('.menu-item-card:first .select2').val(null).trigger('change');
                        $container.find('.menu-item-card:first .qty').val(1);

                        // Recalculate
                        if (containerId === 'menu-container-offline') {
                            hitungTotal('menu-container-offline', 'total-item', 'total-harga-offline', 'jumlah-menu');
                        } else {
                            hitungTotal('menu-container-online', 'total-item-online', 'total-harga-online', 'jumlah-menu-online');
                        }
                    }
                }
            });

            // Auto close alert setelah 5 detik
            setTimeout(function() {
                $('.alert').alert('close');
            }, 5000);
        });
    </script>
</body>

</html>