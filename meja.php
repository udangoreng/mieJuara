<?php
require('conn.php');

if (isset($_POST['tambah'])) {
    $kode = $_POST['kode'];
    $no_meja = $_POST['nomor'];
    $kapasitas = $_POST['kapasitas'];
    $query = "INSERT INTO jenis_meja (id_meja, no_meja, kapasitas_meja) VALUES ('$kode', '$no_meja', '$kapasitas')";
    mysqli_query($con, $query);
}

if (isset($_POST['update'])) {
    $kode = $_POST['kode'];
    $no_meja = $_POST['nomor'];
    $kapasitas = $_POST['kapasitas'];
    $query = "UPDATE jenis_meja SET no_meja = '$no_meja', kapasitas_meja = '$kapasitas' WHERE id_meja = '$kode'";
    mysqli_query($con, $query);
}

if (isset($_POST['hapus'])) {
    $id_meja = $_POST['id_meja'];
    $query = "DELETE FROM jenis_meja WHERE id_meja = '$id_meja'";
    mysqli_query($con, $query);
}

if (isset($_POST['detail'])) {
    $id_meja = $_POST['id_meja'];
    $meja_detail = mysqli_query($con, "SELECT * FROM jenis_meja WHERE id_meja = '$id_meja'");
    $data_meja = mysqli_fetch_array($meja_detail);
}

$meja = mysqli_query($con, "SELECT * FROM jenis_meja");

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mie Juara</title>
    <link href="css/app.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <div class="d-flex">
        <?php include('sidebar.php'); ?>
        <div class="main">
            <?php include('navbar.php'); ?>
            <div class="content ms-3">
                <div class="d-flex justify-content-between">
                    <h3>Meja</h3>
                    <button type="button" class="btn btn-primary align-right" data-bs-toggle="modal" data-bs-target="#tambahModal"><i class="align-middle me-2" data-feather="plus"></i> <span class="align-middle">Tambah Meja</span></button>
                </div>
                <table width="80%" border="1" class="table mt-4">
                    <tr>
                        <th>ID Meja</th>
                        <th>Nomor Meja</th>
                        <th>Kapasitas</th>
                        <th>Aksi</th>
                    </tr>
                    <?php
                    while ($data = mysqli_fetch_array($meja)) {
                    ?>
                        <tr>
                            <td><?php echo $data['ID_MEJA'] ?></td>
                            <td><?php echo $data['NO_MEJA'] ?></td>
                            <td><?php echo $data['KAPASITAS_MEJA'] ?></td>
                            <td>
                                <div class="d-flex">
                                    <form method="POST" action="meja.php" class="me-2">
                                        <input type="hidden" name="id_meja" value="<?php echo $data['ID_MEJA'] ?>">
                                        <button class="btn btn-warning btn-sm" name="detail" type="submit">
                                            <i class="align-middle" data-feather="edit"></i> Edit
                                        </button>
                                    </form>
                                    <form method="POST" action="meja.php" onsubmit="return confirm('Apakah Anda yakin ingin menghapus meja ini?')">
                                        <input type="hidden" name="id_meja" value="<?php echo $data['ID_MEJA'] ?>">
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
            </div>

            <div class="modal fade" id="tambahModal" tabindex="-1" aria-labelledby="tambahModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form method="POST" action="meja.php">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="tambahModalLabel">Tambah Meja</h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label for="kode" class="form-label">ID Meja</label>
                                    <input type="text" name="kode" class="form-control" id="kode" placeholder="Masukkan ID meja..." required>
                                </div>
                                <div class="mb-3">
                                    <label for="nomor" class="form-label">Nomor Meja</label>
                                    <input type="number" name="nomor" class="form-control" id="nomor" placeholder="Masukkan nomor meja..." required>
                                </div>
                                <div class="mb-3">
                                    <label for="kapasitas" class="form-label">Kapasitas Meja</label>
                                    <input type="number" name="kapasitas" class="form-control" id="kapasitas" placeholder="Masukkan kapasitas meja..." required>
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

            <?php if (isset($data_meja)): ?>
            <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form method="POST" action="meja.php">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="editModalLabel">Ubah Meja</h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label for="editKode" class="form-label">ID Meja</label>
                                    <input type="text" name="kode" class="form-control" id="editKode" value="<?php echo $data_meja['ID_MEJA'] ?>" readonly>
                                </div>
                                <div class="mb-3">
                                    <label for="editNomor" class="form-label">Nomor Meja</label>
                                    <input type="number" name="nomor" class="form-control" id="editNomor" value="<?php echo $data_meja['NO_MEJA'] ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label for="editKapasitas" class="form-label">Kapasitas Meja</label>
                                    <input type="number" name="kapasitas" class="form-control" id="editKapasitas" value="<?php echo $data_meja['KAPASITAS_MEJA'] ?>" required>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kembali</button>
                                <button type="submit" name="update" class="btn btn-success">Update Perubahan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="js/app.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>
    
    <?php if (isset($data_meja)): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var editModal = new bootstrap.Modal(document.getElementById('editModal'));
            editModal.show();
        });
    </script>
    <?php endif; ?>
</body>

</html>