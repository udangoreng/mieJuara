<?php
require('conn.php');
session_start();

$id_pemesanan = $_GET['id'] ?? $_SESSION['struk_id'] ?? '';
$type = $_GET['type'] ?? 'offline'; // 'offline' atau 'online'

if (!$id_pemesanan) {
    die("ID pesanan tidak valid!");
}

if ($type == 'offline') {
    // Ambil data pesanan offline
    $query = "
        SELECT 
            m.ID_PEMESANAN,
            m.TANGGAL_PESAN,
            p.NAMA_PELANGGAN,
            p.NOHP_PELANGGAN,
            j.NO_MEJA,
            py.NAMA_PELAYAN,
            pb.TOTAL_PEMBAYARAN,
            pb.METODE_PEMBAYARAN,
            pb.ID_PEMBAYARAN
        FROM MEMESAN m
        LEFT JOIN PELANGGAN p ON m.ID_PELANGGAN = p.ID_PELANGGAN
        LEFT JOIN JENIS_MEJA j ON m.ID_MEJA = j.ID_MEJA
        LEFT JOIN PELAYAN_MELAYANI_PEMESANAN pmp ON m.ID_PEMESANAN = pmp.ID_PEMESANAN
        LEFT JOIN PELAYAN py ON pmp.ID_PELAYAN = py.ID_PELAYAN
        LEFT JOIN PEMBAYARAN pb ON m.ID_PELANGGAN = pb.ID_PELANGGAN 
            AND pb.ID_PEMBAYARAN = (SELECT MAX(ID_PEMBAYARAN) FROM PEMBAYARAN WHERE ID_PELANGGAN = m.ID_PELANGGAN)
        WHERE m.ID_PEMESANAN = '$id_pemesanan'
    ";

    // Ambil detail menu offline
    $query_detail = "
        SELECT 
            mn.NAMA_MENU,
            mn.HARGA_MENU,
            COUNT(*) as jumlah
        FROM MEMESAN_MENU mm
        JOIN MENU mn ON mm.ID_MENU = mn.ID_MENU
        WHERE mm.ID_PEMESANAN = '$id_pemesanan'
        GROUP BY mm.ID_MENU
    ";
} else {
    // Ambil data pesanan online
$query = "
    SELECT 
        po.ID_PEMESANAN_ONLINE as ID_PEMESANAN,
        po.NO_ANTRIAN,
        GROUP_CONCAT(DISTINCT 
            CASE 
                WHEN pl.GRABFOOD = 1 THEN 'GrabFood'
                WHEN pl.GOFOOD = 1 THEN 'GoFood' 
                WHEN pl.SHOPEEFOOD = 1 THEN 'ShopeeFood'
            END SEPARATOR ', '
        ) as platform,
        pb.ID_PEMBAYARAN,
        NOW() as TANGGAL_PESAN
    FROM PEMESANAN_ONLINE po
    LEFT JOIN PLATFORM_MEMESAN_PEMESANAN_ONLINE pmp ON po.ID_PEMESANAN_ONLINE = pmp.ID_PEMESANAN_ONLINE
    LEFT JOIN PLATFORM pl ON pmp.ID_PLATFORM = pl.ID_PLATFORM
    LEFT JOIN PEMBAYARAN pb ON (
        pb.ID_PEMBAYARAN = (
            SELECT MAX(ID_PEMBAYARAN) 
            FROM PEMBAYARAN 
            WHERE METODE_PEMBAYARAN LIKE '%ONLINE%'
        )
    )
    WHERE po.ID_PEMESANAN_ONLINE = '$id_pemesanan'
    GROUP BY po.ID_PEMESANAN_ONLINE, pb.ID_PEMBAYARAN
";

    // Ambil detail menu online
    $query_detail = "
        SELECT 
            mn.NAMA_MENU,
            mn.HARGA_MENU,
            COUNT(*) as jumlah
        FROM PEMESANAN_ONLINE_MEMESAN_MENU pomm
        JOIN MENU mn ON pomm.ID_MENU = mn.ID_MENU
        WHERE pomm.ID_PEMESANAN_ONLINE = '$id_pemesanan'
        GROUP BY pomm.ID_MENU
    ";
}

$result = mysqli_query($con, $query);
$pesanan = mysqli_fetch_array($result);

if (!$pesanan) {
    die("Data pesanan tidak ditemukan!");
}

$detail = mysqli_query($con, $query_detail);

// Clear session setelah digunakan
unset($_SESSION['struk_id']);
unset($_SESSION['pembayaran_id']);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pembayaran - Mie Juara</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            body * {
                visibility: hidden;
            }

            .struk,
            .struk * {
                visibility: visible;
            }

            .struk {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
            }

            .no-print {
                display: none !important;
            }
            
            .struk {
                font-size: 12px !important;
            }
        }

        .struk {
            max-width: 80mm;
            margin: 0 auto;
            padding: 15px;
            border: 1px solid #ddd;
            font-family: 'Courier New', monospace;
            font-size: 12px;
            background: white;
        }

        .header {
            text-align: center;
            margin-bottom: 15px;
        }

        .divider {
            border-top: 1px dashed #000;
            margin: 10px 0;
        }

        .total {
            font-weight: bold;
            font-size: 1.1em;
        }
        
        table {
            width: 100%;
            font-size: 11px;
        }
        
        table td {
            padding: 2px 0;
            border-bottom: 1px dotted #eee;
        }
        
        .text-right {
            text-align: right;
        }
        
        .text-center {
            text-align: center;
        }
        
        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 3px;
            font-size: 11px;
        }
    </style>
</head>

<body>
    <div class="container mt-3">
        <div class="struk">
            <!-- Header -->
            <div class="header">
                <h3 style="font-size: 16px; margin-bottom: 5px;"><strong>MIE JUARA</strong></h3>
                <div class="divider"></div>
                <p style="margin: 5px 0; font-size: 11px;">Jl. Kelurahan RT.007/RW.02</p>
                <p style="margin: 5px 0; font-size: 11px;">Kamal Jakarta Barat</p>
                <p style="margin: 5px 0; font-size: 11px;">Instagram: @dapoer_miejuara</p>
                <div class="divider"></div>
            </div>

            <!-- Info Pesanan -->
            <div style="margin-bottom: 15px;">
                <?php if ($type == 'online'): ?>
                    <div class="text-center" style="width: 100%;">
                        ANTRIAN #<?php echo $pesanan['NO_ANTRIAN']; ?>
                    </div>
                    <div style="margin-bottom: 10px;">
                        <strong>PLATFORM:</strong>
                        <?php 
                        $platforms = explode(', ', $pesanan['platform']);
                        foreach ($platforms as $p): 
                        ?>
                            <span class="platform-badge"><?php echo trim($p); ?></span>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                
                <div class="info-row">
                    <div>
                        <strong>Tgl:</strong> <?php echo date('d/m/Y', strtotime($pesanan['TANGGAL_PESAN'])); ?>
                    </div>
                    <div>
                        <strong>Jam:</strong> <?php echo date('H:i', strtotime($pesanan['TANGGAL_PESAN'])); ?>
                    </div>
                </div>
                
                <div class="info-row">
                    <div>
                        <strong>Pelanggan:</strong> <?php echo (isset($pesanan['NAMA_PELANGGAN']) && $pesanan['NAMA_PELANGGAN'] ? htmlspecialchars($pesanan['NAMA_PELANGGAN']) : "Pemesanan Online"); ?>
                    </div>
                    <div>
                        <?php if ($type == 'offline'): ?>
                            <strong>Meja:</strong> <?php echo $pesanan['NO_MEJA'] ? 'Meja ' . $pesanan['NO_MEJA'] : 'Take Away'; ?>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="info-row">
                    <div>
                        <strong>Pelayan:</strong> <?php echo ($type == 'offline' ? $pesanan['NAMA_PELAYAN'] : 'Dapoer Mie Juara'); ?>
                    </div>
                    <div>
                       <strong>ID:</strong> <?php echo $pesanan['ID_PEMESANAN']; ?>
                   </div>
                </div>
            </div>

            <div class="divider"></div>

            <!-- Detail Menu -->
            <table>
                <tbody>
                    <?php
                    $grand_total = 0;
                    mysqli_data_seek($detail, 0);
                    while ($item = mysqli_fetch_array($detail)):
                        $subtotal = $item['HARGA_MENU'] * $item['jumlah'];
                        $grand_total += $subtotal;
                    ?>
                        <tr>
                            <td><?php echo $item['jumlah']; ?>x</td>
                            <td><?php echo htmlspecialchars($item['NAMA_MENU']); ?></td>
                            <td class="text-right">Rp <?php echo number_format($subtotal, 0, ',', '.'); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>

            <div class="divider"></div>

            <!-- Pembayaran -->
            <div style="margin-top: 15px;">
                <div class="info-row">
                    <div><strong>Total:</strong></div>
                    <div><strong>Rp <?php echo number_format($grand_total, 0, ',', '.'); ?></strong></div>
                </div>

                <div class="info-row">
                    <div><strong>Metode Bayar:</strong></div>
                    <div><?php echo ($type == 'online' ? "Pembayaran Secara Online" : strtoupper($pesanan['METODE_PEMBAYARAN'])); ?></div>
                </div>
                <?php if($type == 'offline'): ?>
                <div class="info-row">
                    <div><strong>Tunai:</strong></div>
                    <div>Rp <?php echo number_format($pesanan['TOTAL_PEMBAYARAN'], 0, ',', '.'); ?></div>
                </div>
                
                <?php 

                $kembali = $pesanan['TOTAL_PEMBAYARAN'] - $grand_total;
                ?>
                <div class="info-row">
                    <div><strong>Kembali:</strong></div>
                    <div>Rp <?php echo number_format($kembali, 0, ',', '.'); ?></div>
                </div>
                <?php endif; ?>
            </div>

            <div class="divider"></div>

            <!-- Footer -->
            <div class="footer text-center" style="margin-top: 20px; font-size: 10px;">
                <p style="margin: 5px 0;"><strong>Terima kasih sudah order</strong></p>
                <p style="margin: 5px 0;">Sehat selalu lancar terus rezeki</p>
                <br>
                <p style="margin: 5px 0;"><strong>No. Nota:</strong> <?php echo $pesanan['ID_PEMBAYARAN'] ?? 'N/A'; ?></p>
                <p style="margin: 5px 0;"><strong>Dicetak:</strong> <?php echo date("d/m/Y H:i"); ?></p>
                <br>
                <p style="margin: 5px 0;"><strong>Dapoer Mie Juara - eMenu</strong></p>
                
                <?php if ($type == 'online'): ?>
                <div style="margin-top: 10px; padding: 5px; background: #f8f9fa; border-radius: 3px;">
                    <small><strong>PESANAN ONLINE</strong></small><br>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Tombol Aksi -->
        <div class="text-center mt-4 no-print">
            <button onclick="window.print()" class="btn btn-primary me-2">
                <i class="bi bi-printer me-1"></i> Cetak Struk
            </button>
            <a href="pesanan.php?view=<?php echo $type; ?>" class="btn btn-secondary">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Pesanan
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <script>
    </script>
</body>

</html>