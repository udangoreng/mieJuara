<?php
require('conn.php');

// CRUD untuk PLATFORM
if (isset($_POST['tambah'])) {
    $kode = $_POST['kode'];
    $nama_platform = $_POST['nama'];
    
    // Set nilai 1 untuk platform yang dipilih, 0 untuk lainnya
    $grab = ($nama_platform == 'GRABFOOD') ? '1' : '0';
    $gojek = ($nama_platform == 'GOFOOD') ? '1' : '0';
    $shopee = ($nama_platform == 'SHOPEEFOOD') ? '1' : '0';
    
    $query = "INSERT INTO platform (id_platform, grabfood, gofood, shopeefood) VALUES ('$kode', '$grab', '$gojek', '$shopee')";
    mysqli_query($con, $query);
}

if (isset($_POST['update'])) {
    $kode = $_POST['kode'];
    $nama_platform = $_POST['nama'];
    
    // Reset semua menjadi 0 dulu
    $query_reset = "UPDATE platform SET grabfood = '0', gofood = '0', shopeefood = '0' WHERE id_platform = '$kode'";
    mysqli_query($con, $query_reset);
    
    // Set platform yang dipilih menjadi 1
    $field_to_update = strtolower($nama_platform); // GRABFOOD -> grabfood
    $query_update = "UPDATE platform SET $field_to_update = '1' WHERE id_platform = '$kode'";
    mysqli_query($con, $query_update);
}

if (isset($_POST['hapus'])) {
    $id_platform = $_POST['id_platform'];
    $query = "DELETE FROM platform WHERE id_platform = '$id_platform'";
    mysqli_query($con, $query);
}

if (isset($_POST['detail'])) {
    $id_platform = $_POST['id_platform'];
    $platform_detail = mysqli_query($con, "SELECT * FROM platform WHERE id_platform = '$id_platform'");
    $data_platform = mysqli_fetch_array($platform_detail);
}

// Query untuk mendapatkan semua data platform dengan kolom platform_aktif
$query = "SELECT 
            id_platform,
            grabfood,
            gofood,
            shopeefood,
            CASE
                WHEN grabfood = 1 THEN 'GRABFOOD'
                WHEN gofood = 1 THEN 'GOFOOD'
                WHEN shopeefood = 1 THEN 'SHOPEEFOOD'
                ELSE 'TIDAK ADA PLATFORM'
            END as platform_aktif
        FROM platform";

$result = mysqli_query($con, $query);

$all_rows = [];
while ($row = mysqli_fetch_assoc($result)) {
    $all_rows[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mie Juara - Platform</title>
    <link href="css/app.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="d-flex">
        <?php include('sidebar.php'); ?>
        <div class="main">
            <?php include('navbar.php'); ?>
            <div class="content ms-3">
                <div class="d-flex justify-content-between">
                    <h3>Platform</h3>
                    <button type="button" class="btn btn-primary align-right" data-bs-toggle="modal" data-bs-target="#tambahModal">
                        <i class="align-middle me-2" data-feather="plus"></i> 
                        <span class="align-middle">Tambah Platform</span>
                    </button>
                </div>
                
                <!-- Tabel Platform -->
                <table width="80%" border="1" class="table mt-4">
                    <tr>
                        <th>ID Platform</th>
                        <th>GRABFOOD</th>
                        <th>GOFOOD</th>
                        <th>SHOPEEFOOD</th>
                        <th>Platform Aktif</th>
                        <th>Aksi</th>
                    </tr>
                    <?php
                    foreach($all_rows as $data) {
                    ?>
                        <tr>
                            <td><?php echo $data['id_platform'] ?></td>
                            <td><?php echo $data['grabfood'] ?></td>
                            <td><?php echo $data['gofood'] ?></td>
                            <td><?php echo $data['shopeefood'] ?></td>
                            <td><?php echo $data['platform_aktif'] ?></td>
                            <td>
                                <div class="d-flex">
                                    <form method="POST" action="" class="me-2">
                                        <input type="hidden" name="id_platform" value="<?php echo $data['id_platform'] ?>">
                                        <button class="btn btn-warning btn-sm" name="detail" type="submit">
                                            <i class="align-middle" data-feather="edit"></i> Edit
                                        </button>
                                    </form>
                                    <form method="POST" action="" onsubmit="return confirm('Apakah Anda yakin ingin menghapus platform ini?')">
                                        <input type="hidden" name="id_platform" value="<?php echo $data['id_platform'] ?>">
                                        <button class="btn btn-danger btn-sm" name="hapus" type="submit">
                                            <i class="align-middle" data-feather="trash-2"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php
                    }
                    ?>
                </table>
                
                <!-- Debug: Tampilkan data array -->
                <!--
                <div class="mt-4">
                    <h5>Debug Data:</h5>
                    <pre><?php print_r($all_rows); ?></pre>
                </div>
                -->
            </div>
        </div>
    </div>

    <!-- Modal Tambah Platform -->
    <div class="modal fade" id="tambahModal" tabindex="-1" aria-labelledby="tambahModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" action="">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="tambahModalLabel">Tambah Platform</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="kode" class="form-label">ID Platform</label>
                            <input type="text" name="kode" class="form-control" id="kode" placeholder="Contoh: PF001, PF002" required>
                        </div>
                        <div class="mb-3">
                            <label for="nama" class="form-label">Platform</label>
                            <select name="nama" class="form-control" id="nama" required>
                                <option value="">Pilih Platform</option>
                                <option value="GRABFOOD">GRABFOOD</option>
                                <option value="GOFOOD">GOFOOD</option>
                                <option value="SHOPEEFOOD">SHOPEEFOOD</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kembali</button>
                        <button type="submit" name="tambah" class="btn btn-success">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Edit Platform -->
    <?php if (isset($data_platform)): ?>
    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" action="">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="editModalLabel">Edit Platform</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="editKode" class="form-label">ID Platform</label>
                            <input type="text" name="kode" class="form-control" id="editKode" value="<?php echo $data_platform['id_platform'] ?>" readonly>
                        </div>
                        <div class="mb-3">
                            <label for="editNama" class="form-label">Platform</label>
                            <select name="nama" class="form-control" id="editNama" required>
                                <option value="">Pilih Platform</option>
                                <option value="GRABFOOD" <?php echo ($data_platform['grabfood'] == '1') ? 'selected' : ''; ?>>GRABFOOD</option>
                                <option value="GOFOOD" <?php echo ($data_platform['gofood'] == '1') ? 'selected' : ''; ?>>GOFOOD</option>
                                <option value="SHOPEEFOOD" <?php echo ($data_platform['shopeefood'] == '1') ? 'selected' : ''; ?>>SHOPEEFOOD</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kembali</button>
                        <button type="submit" name="update" class="btn btn-success">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var editModal = new bootstrap.Modal(document.getElementById('editModal'));
            editModal.show();
        });
    </script>
    <?php endif; ?>

    <script src="js/app.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>