<?php
require('conn.php');

if (isset($_POST['tambah'])) {
	$id = $_POST['id_menu'];
	$nama = $_POST['nama'];
	$jenis = $_POST['jenis'];
	$deskripsi = $_POST['deskripsi'];
	$harga = $_POST['harga'];
	$kode = $_POST['kode'];
	$query = "INSERT INTO menu (id_menu, nama_menu, jenis_menu, deskripsi_menu, harga_menu, kode_menu) VALUES ('$id', '$nama', '$jenis', '$deskripsi', '$harga', '$kode')";
	mysqli_query($con, $query);
}

if (isset($_POST['update'])) {
	$id = $_POST['id_menu'];
	$nama = $_POST['nama'];
	$jenis = $_POST['jenis'];
	$deskripsi = $_POST['deskripsi'];
	$harga = $_POST['harga'];
	$kode = $_POST['kode'];
	$query = "UPDATE menu SET nama_menu = '$nama', jenis_menu = '$jenis', deskripsi_menu = '$deskripsi', harga_menu = '$harga', kode_menu = '$kode' WHERE id_menu = '$kode'";
	mysqli_query($con, $query);
}

if (isset($_POST['hapus'])) {
	$id_menu = $_POST['id_menu'];
	$query = "DELETE FROM menu WHERE id_menu = '$id_menu'";
	mysqli_query($con, $query);
}

if (isset($_POST['detail'])) {
	$id_menu = $_POST['id_menu'];
	$detail_menu = mysqli_query($con, "SELECT * FROM menu WHERE id_menu = '$id_menu'");
	$data_menu = mysqli_fetch_array($detail_menu);
}

$menu = mysqli_query($con, "SELECT * FROM menu");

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
					<h3>Menu</h3>
					<button type="button" class="btn btn-primary align-right" data-bs-toggle="modal" data-bs-target="#tambahModal"><i class="align-middle me-2" data-feather="plus"></i> <span class="align-middle">Tambah Menu</span></button>
				</div>
				<table width="80%" border="1" class="table mt-4">
					<tr>
						<th>ID Menu</th>
						<th>Nama Menu</th>
						<th>Jenis Menu</th>
						<th>Deskripsi</th>
						<th>Harga</th>
						<th>Kode</th>
						<th>Aksi</th>
					</tr>
					<?php
					while ($data = mysqli_fetch_array($menu)) {
					?>
						<tr>
							<td><?php echo $data['ID_MENU'] ?></td>
							<td><?php echo $data['NAMA_MENU'] ?></td>
							<td><?php echo $data['JENIS_MENU'] ?></td>
							<td><?php echo $data['DESKRIPSI_MENU'] ?></td>
							<td><?php echo $data['HARGA_MENU'] ?></td>
							<td><?php echo $data['KODE_MENU'] ?></td>
							<td>
								<div class="d-flex">
									<form method="POST" action="menu.php" class="me-2">
										<input type="hidden" name="id_menu" value="<?php echo $data['ID_MENU'] ?>">
										<button class="btn btn-warning btn-sm" name="detail" type="submit">
											<i class="align-middle" data-feather="edit"></i> Edit
										</button>
									</form>
									<form method="POST" action="menu.php" onsubmit="return confirm('Apakah Anda yakin ingin menghapus menu ini?')">
										<input type="hidden" name="id_menu" value="<?php echo $data['ID_MENU'] ?>">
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
						<form method="POST" action="menu.php">
							<div class="modal-header">
								<h1 class="modal-title fs-5" id="tambahModalLabel">Tambah Menu</h1>
								<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
							</div>
							<div class="modal-body">
								<div class="mb-3">
									<label for="kode" class="form-label">ID Menu</label>
									<input type="text" name="id_menu" class="form-control" id="kode" placeholder="Masukkan id menu..." required>
								</div>
								<div class="mb-3">
									<label for="nomor" class="form-label">Nama Menu</label>
									<input type="text" name="nama" class="form-control" id="nomor" placeholder="Masukkan nama menu..." required>
								</div>
								<div class="mb-3">
									<label for="kapasitas" class="form-label">Jenis menu</label>
									<input type="text" name="jenis" class="form-control" id="kapasitas" placeholder="Masukkan jenis menu..." required>
								</div>
								<div class="mb-3">
									<label for="exampleFormControlTextarea1" class="form-label">Deskripsi Menu</label>
									<textarea class="form-control" name="deskripsi" id="exampleFormControlTextarea1" rows="3"></textarea>
								</div>
								<div class="mb-3">
									<label for="nomor" class="form-label">Harga Menu</label>
									<input type="number" name="harga" class="form-control" id="nomor" placeholder="Masukkan nomor menu..." required>
								</div>
								<div class="mb-3">
									<label for="kapasitas" class="form-label">Kode menu</label>
									<input type="text" name="kode" class="form-control" id="kapasitas" placeholder="Masukkan kode menu..." required>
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

			<?php if (isset($data_menu)): ?>
				<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
					<div class="modal-dialog">
						<div class="modal-content">
							<form method="POST" action="menu.php">
								<div class="modal-header">
									<h1 class="modal-title fs-5" id="editModalLabel">Ubah menu</h1>
									<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
								</div>
								<div class="modal-body">
									<div class="modal-body">
										<div class="mb-3">
											<label for="kode" class="form-label">ID Menu</label>
											<input type="text" name="id_menu" class="form-control" id="kode" value="<?php echo $data_menu['ID_MENU']?>" readonly>
										</div>
										<div class="mb-3">
											<label for="nomor" class="form-label">Nama Menu</label>
											<input type="text" name="nama" class="form-control" id="nomor" value="<?php echo $data_menu['NAMA_MENU']?>" required>
										</div>
										<div class="mb-3">
											<label for="kapasitas" class="form-label">Jenis menu</label>
											<input type="text" name="jenis" class="form-control" id="kapasitas" value="<?php echo $data_menu['JENIS_MENU']?>" required>
										</div>
										<div class="mb-3">
											<label for="exampleFormControlTextarea1" class="form-label">Deskripsi Menu</label>
											<textarea class="form-control" name="deskripsi" id="exampleFormControlTextarea1" rows="3" ><?php echo $data_menu['DESKRIPSI_MENU']?></textarea>
										</div>
										<div class="mb-3">
											<label for="nomor" class="form-label">Harga Menu</label>
											<input type="number" name="harga" class="form-control" id="nomor" value="<?php echo $data_menu['HARGA_MENU']?>" required>
										</div>
										<div class="mb-3">
											<label for="kapasitas" class="form-label">Kode menu</label>
											<input type="text" name="kode" class="form-control" id="kapasitas" value="<?php echo $data_menu['KODE_MENU']?>" required>
										</div>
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

	<?php if (isset($data_menu)): ?>
		<script>
			document.addEventListener('DOMContentLoaded', function() {
				var editModal = new bootstrap.Modal(document.getElementById('editModal'));
				editModal.show();
			});
		</script>
	<?php endif; ?>
</body>

</html>