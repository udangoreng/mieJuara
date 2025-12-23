<?php
require('conn.php');

if (isset($_POST['tambah'])) {
	$id = $_POST['id_pelanggan'];
	$nama = $_POST['nama'];
	$membership = $_POST['membership'];
	$nohp = $_POST['no_hp'];
	$alamat = $_POST['alamat'];
	$email = $_POST['email'];
	$jeniskelamin = $_POST['jenis_kelamin'];
	$query = "INSERT INTO pelanggan (id_pelanggan, nama_pelanggan, membership_pelanggan, nohp_pelanggan, alamat_pelanggan, email_pelanggan, jenis_kelamin_pelanggan) VALUES ('$id', '$nama', '$membership', '$nohp', '$alamat', '$email', '$jeniskelamin')";
	mysqli_query($con, $query);
}

if (isset($_POST['update'])) {
	$id = $_POST['id_pelanggan'];
	$nama = $_POST['nama'];
	$membership = $_POST['membership'];
	$nohp = $_POST['no_hp'];
	$alamat = $_POST['alamat'];
	$email = $_POST['email'];
	$jeniskelamin = $_POST['jenis_kelamin'];
	$query = "UPDATE pelanggan SET nama_pelanggan = '$nama', membership_pelanggan = '$membership', nohp_pelanggan = '$nohp', email_pelanggan = '$email', jenis_kelamin_pelanggan = '$jeniskelamin' WHERE id_pelanggan = '$id'";
	mysqli_query($con, $query);
}

if (isset($_POST['hapus'])) {
	$id_pelanggan = $_POST['id_pelanggan'];
	$query = "DELETE FROM pelanggan WHERE id_pelanggan = '$id_pelanggan'";
	mysqli_query($con, $query);
}

if (isset($_POST['detail'])) {
	$id_pelanggan = $_POST['id_pelanggan'];
	$detail_pelanggan = mysqli_query($con, "SELECT * FROM pelanggan WHERE id_pelanggan = '$id_pelanggan'");
	$data_pelanggan = mysqli_fetch_array($detail_pelanggan);
}

$pelanggan = mysqli_query($con, "SELECT * FROM pelanggan");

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
					<h3>Pelanggan</h3>
					<button type="button" class="btn btn-primary align-right" data-bs-toggle="modal" data-bs-target="#tambahModal"><i class="align-middle me-2" data-feather="plus"></i> <span class="align-middle">Tambah Pelanggan</span></button>
				</div>
				<table width="80%" border="1" class="table mt-4">
					<tr>
						<th>ID Pelanggan</th>
						<th>Nama</th>
						<th>Membership</th>
						<th>No Handphone</th>
						<th>Alamat</th>
						<th>Email</th>
						<th>Jenis Kelamin</th>
						<th>Aksi</th>
					</tr>
					<?php
					while ($data = mysqli_fetch_array($pelanggan)) {
					?>
						<tr>
							<td><?php echo $data['ID_PELANGGAN'] ?></td>
							<td><?php echo $data['NAMA_PELANGGAN'] ?></td>
							<td><?php echo ($data['MEMBERSHIP_PELANGGAN'] == '1') ? 'Member' : '-' ?></td>
							<td><?php echo $data['NOHP_PELANGGAN'] ?></td>
							<td><?php echo $data['ALAMAT_PELANGGAN'] ?></td>
							<td><?php echo $data['EMAIL_PELANGGAN'] ?></td>
							<td><?php echo $data['JENIS_KELAMIN_PELANGGAN'] == 1 ? 'Laki-laki' : 'Perempuan' ?></td>
							<td>
								<div class="d-flex">
									<form method="POST" action="pelanggan.php" class="me-2">
										<input type="hidden" name="id_pelanggan" value="<?php echo $data['ID_PELANGGAN'] ?>">
										<button class="btn btn-warning btn-sm" name="detail" type="submit">
											<i class="align-middle" data-feather="edit"></i> Edit
										</button>
									</form>
									<form method="POST" action="pelanggan.php" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pelanggan ini?')">
										<input type="hidden" name="id_pelanggan" value="<?php echo $data['ID_PELANGGAN'] ?>">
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
						<form method="POST" action="pelanggan.php">
							<div class="modal-header">
								<h1 class="modal-title fs-5" id="tambahModalLabel">Tambah Pelanggan</h1>
								<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
							</div>
							<div class="modal-body">
								<div class="mb-3">
									<label for="kode" class="form-label">ID Pelanggan</label>
									<input type="text" name="id_pelanggan" class="form-control" id="id_pelanggan" placeholder="Masukkan id pelanggan..." required>
								</div>
								<div class="mb-3">
									<label for="nomor" class="form-label">Nama Pelanggan</label>
									<input type="text" name="nama" class="form-control" id="nama" placeholder="Masukkan nama pelanggan..." required>
								</div>
								<div class="mb-3">
									<label for="exampleFormControlTextarea1" class="form-label">Membership</label><br />
									<input type="radio" name="membership" value="1"> Ya
									<input type="radio" name="membership" value="0" class="ms-5"> Tidak<br>
								</div>
								<div class="mb-3">
									<label for="nomor" class="form-label">Nomor HP</label>
									<input type="text" name="no_hp" class="form-control" id="nomor" placeholder="Masukkan nomor pelanggan..." required>
								</div>
								<div class="mb-3">
									<label for="nomor" class="form-label">Email</label>
									<input type="email" name="email" class="form-control" id="nomor" placeholder="Masukkan nomor pelanggan..." required>
								</div>
								<div class="mb-3">
									<label for="exampleFormControlTextarea1" class="form-label">Alamat</label>
									<textarea class="form-control" name="alamat" id="exampleFormControlTextarea1" rows="3"></textarea>
								</div>
								<div class="mb-3">
									<label for="exampleFormControlTextarea1" class="form-label">Jenis Kelamin</label><br />
									<input type="radio" name="jenis_kelamin" value="1"> Laki-laki
									<input type="radio" name="jenis_kelamin" value="0" class="ms-5"> Perempuan<br>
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

			<?php if (isset($data_pelanggan)): ?>
				<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
					<div class="modal-dialog">
						<div class="modal-content">
							<form method="POST" action="pelanggan.php">
								<div class="modal-header">
									<h1 class="modal-title fs-5" id="editModalLabel">Ubah menu</h1>
									<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
								</div>
								<div class="modal-body">
									<div class="mb-3">
										<label for="kode" class="form-label">ID Pelanggan</label>
										<input type="text" name="id_pelanggan" class="form-control" id="id_pelanggan" value="<?php echo $data_pelanggan['ID_PELANGGAN']?>" required readonly>
									</div>
									<div class="mb-3">
										<label for="nomor" class="form-label">Nama Pelanggan</label>
										<input type="text" name="nama" class="form-control" id="nama" value="<?php echo $data_pelanggan['NAMA_PELANGGAN']?>" required>
									</div>
									<div class="mb-3">
										<label for="exampleFormControlTextarea1" class="form-label">Membership</label><br />
										<input type="radio" name="membership" value="1" <?php echo ($data_pelanggan['MEMBERSHIP_PELANGGAN'] == 1) ? 'checked' : '' ?>> Ya
										<input type="radio" name="membership" value="0" class="ms-5" <?php echo ($data_pelanggan['MEMBERSHIP_PELANGGAN'] == 1) ? 'checked' : '' ?>> Tidak<br>
									</div>
									<div class="mb-3">
										<label for="nomor" class="form-label">Nomor HP</label>
										<input type="text" name="no_hp" class="form-control" id="nomor" value="<?php echo $data_pelanggan['NOHP_PELANGGAN']?>" required>
									</div>
									<div class="mb-3">
										<label for="nomor" class="form-label">Email</label>
										<input type="email" name="email" class="form-control" id="nomor" value="<?php echo $data_pelanggan['EMAIL_PELANGGAN']?>" required>
									</div>
									<div class="mb-3">
										<label for="exampleFormControlTextarea1" class="form-label">Alamat</label>
										<textarea class="form-control" name="alamat" id="exampleFormControlTextarea1" rows="3"><?php echo $data_pelanggan['ALAMAT_PELANGGAN']?></textarea>
									</div>
									<div class="mb-3">
										<label for="exampleFormControlTextarea1" class="form-label">Jenis Kelamin</label><br />
										<input type="radio" name="jenis_kelamin" value="1" <?php echo ($data_pelanggan['JENIS_KELAMIN_PELANGGAN'] == '1') ? 'checked' : '' ?>> Laki-laki
										<input type="radio" name="jenis_kelamin" value="0" <?php echo ($data_pelanggan['JENIS_KELAMIN_PELANGGAN'] == '0') ? 'checked' : '' ?> class="ms-5"> Perempuan<br>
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

	<?php if (isset($data_pelanggan)): ?>
		<script>
			document.addEventListener('DOMContentLoaded', function() {
				var editModal = new bootstrap.Modal(document.getElementById('editModal'));
				editModal.show();
			});
		</script>
	<?php endif; ?>
</body>

</html>