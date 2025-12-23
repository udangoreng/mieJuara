<?php
require('conn.php');

if (isset($_POST['tambah'])) {
	$id = $_POST['id_pelayan'];
	$nama = $_POST['nama'];
	$jabatan = $_POST['jabatan'];
	$nohp = $_POST['no_hp'];
	$email = $_POST['email'];
	$gaji = $_POST['gaji'];
	$jeniskelamin = $_POST['jenis_kelamin'];
	$query = "INSERT INTO pelayan (id_pelayan, nama_pelayan, jabatan_pelayan, nohp_pelayan, gaji_pelayan, email_pelayan, jenis_kelamin_pelayan) VALUES ('$id', '$nama', '$jabatan', '$nohp', '$gaji', '$email', '$jeniskelamin')";
	mysqli_query($con, $query);
}

if (isset($_POST['update'])) {
	$id = $_POST['id_pelayan'];
	$nama = $_POST['nama'];
	$jabatan = $_POST['jabatan'];
	$nohp = $_POST['no_hp'];
	$gaji = $_POST['gaji'];
	$email = $_POST['email'];
	$jeniskelamin = $_POST['jenis_kelamin'];
	$query = "UPDATE pelayan SET nama_pelayan = '$nama', jabatan_pelayan = '$jabatan', nohp_pelayan = '$nohp', email_pelayan = '$email', jenis_kelamin_pelayan = '$jeniskelamin' WHERE id_pelayan = '$id'";
	mysqli_query($con, $query);
}

if (isset($_POST['hapus'])) {
	$id_pelayan = $_POST['id_pelayan'];
	$query = "DELETE FROM pelayan WHERE id_pelayan = '$id_pelayan'";
	mysqli_query($con, $query);
}

if (isset($_POST['detail'])) {
	$id_pelayan = $_POST['id_pelayan'];
	$detail_pelayan = mysqli_query($con, "SELECT * FROM pelayan WHERE id_pelayan = '$id_pelayan'");
	$data_pelayan = mysqli_fetch_array($detail_pelayan);
}

$pelayan = mysqli_query($con, "SELECT * FROM pelayan");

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
					<h3>Pelayan</h3>
					<button type="button" class="btn btn-primary align-right" data-bs-toggle="modal" data-bs-target="#tambahModal"><i class="align-middle me-2" data-feather="plus"></i> <span class="align-middle">Tambah Pelayan</span></button>
				</div>
				<table width="80%" border="1" class="table mt-4">
					<tr>
						<th>ID Pelayan</th>
						<th>Nama</th>
						<th>Jabatan</th>
						<th>No Handphone</th>
						<th>Email</th>
						<th>Gaji</th>
						<th>Jenis Kelamin</th>
						<th>Aksi</th>
					</tr>
					<?php
					while ($data = mysqli_fetch_array($pelayan)) {
					?>
						<tr>
							<td><?php echo $data['ID_PELAYAN'] ?></td>
							<td><?php echo $data['NAMA_PELAYAN'] ?></td>
							<td><?php echo $data['JABATAN_PELAYAN']?></td>
							<td><?php echo $data['NOHP_PELAYAN'] ?></td>
							<td><?php echo $data['EMAIL_PELAYAN'] ?></td>
							<td><?php echo $data['GAJI_PELAYAN'] ?></td>
							<td><?php echo $data['JENIS_KELAMIN_PELAYAN'] == 1 ? 'Laki-laki' : 'Perempuan' ?></td>
							<td>
								<div class="d-flex">
									<form method="POST" action="pegawai.php" class="me-2">
										<input type="hidden" name="id_pelayan" value="<?php echo $data['ID_PELAYAN'] ?>">
										<button class="btn btn-warning btn-sm" name="detail" type="submit">
											<i class="align-middle" data-feather="edit"></i> Edit
										</button>
									</form>
									<form method="POST" action="pegawai.php" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pelanggan ini?')">
										<input type="hidden" name="id_pelayan" value="<?php echo $data['ID_PELAYAN'] ?>">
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
						<form method="POST" action="pegawai.php">
							<div class="modal-header">
								<h1 class="modal-title fs-5" id="tambahModalLabel">Tambah Pelayan</h1>
								<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
							</div>
							<div class="modal-body">
								<div class="mb-3">
									<label for="kode" class="form-label">ID Pelayan</label>
									<input type="text" name="id_pelayan" class="form-control" id="id_pelayan" placeholder="Masukkan id pelayan..." required>
								</div>
								<div class="mb-3">
									<label for="nomor" class="form-label">Nama Pelayan</label>
									<input type="text" name="nama" class="form-control" id="nama" placeholder="Masukkan nama pelayan..." required>
								</div>
								<div class="mb-3">
									<label for="exampleFormControlTextarea1" class="form-label">Jabatan</label><br />
									<input type="text" name="jabatan" class="form-control" id="nama" placeholder="Masukkan jabatan pelayan..." required>
								</div>
								<div class="mb-3">
									<label for="nomor" class="form-label">Nomor HP</label>
									<input type="text" name="no_hp" class="form-control" id="nomor" placeholder="Masukkan nomor pelayan..." required>
								</div>
								<div class="mb-3">
									<label for="nomor" class="form-label">Email</label>
									<input type="email" name="email" class="form-control" id="nomor" placeholder="Masukkan nomor pelayan..." required>
								</div>
								<div class="mb-3">
									<label for="exampleFormControlTextarea1" class="form-label">Gaji</label>
									<input type="number" name="gaji" class="form-control" id="nomor" placeholder="Masukkan gaji pelayan..." required>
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

			<?php if (isset($data_pelayan)): ?>
				<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
					<div class="modal-dialog">
						<div class="modal-content">
							<form method="POST" action="pegawai.php">
								<div class="modal-header">
									<h1 class="modal-title fs-5" id="editModalLabel">Ubah menu</h1>
									<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
								</div>
								<div class="modal-body">
									<div class="mb-3">
										<label for="kode" class="form-label">ID pelayan</label>
										<input type="text" name="id_pelayan" class="form-control" id="id_pelayan" value="<?php echo $data_pelayan['ID_PELAYAN']?>" required readonly>
									</div>
									<div class="mb-3">
										<label for="nomor" class="form-label">Nama Pelayan</label>
										<input type="text" name="nama" class="form-control" id="nama" value="<?php echo $data_pelayan['NAMA_PELAYAN']?>" required>
									</div>
									<div class="mb-3">
										<label for="exampleFormControlTextarea1" class="form-label">Jabatan</label><br />
										<input type="text" name="jabatan" class="form-control" id="nama" value="<?php echo $data_pelayan['JABATAN_PELAYAN']?>" required>
									</div>
									<div class="mb-3">
										<label for="nomor" class="form-label">Nomor HP</label>
										<input type="text" name="no_hp" class="form-control" id="nomor" value="<?php echo $data_pelayan['NOHP_PELAYAN']?>" required>
									</div>
									<div class="mb-3">
										<label for="nomor" class="form-label">Email</label>
										<input type="email" name="email" class="form-control" id="nomor" value="<?php echo $data_pelayan['EMAIL_PELAYAN']?>" required>
									</div>
									<div class="mb-3">
										<label for="exampleFormControlTextarea1" class="form-label">Alamat</label>
										<input type="number" name="gaji" class="form-control" id="nomor" value="<?php echo $data_pelayan['GAJI_PELAYAN']?>" required>
									</div>
									<div class="mb-3">
										<label for="exampleFormControlTextarea1" class="form-label">Jenis Kelamin</label><br />
										<input type="radio" name="jenis_kelamin" value="1" <?php echo ($data_pelayan['JENIS_KELAMIN_PELAYAN'] == '1') ? 'checked' : '' ?>> Laki-laki
										<input type="radio" name="jenis_kelamin" value="0" <?php echo ($data_pelayan['JENIS_KELAMIN_PELAYAN'] == '0') ? 'checked' : '' ?> class="ms-5"> Perempuan<br>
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

	<?php if (isset($data_pelayan)): ?>
		<script>
			document.addEventListener('DOMContentLoaded', function() {
				var editModal = new bootstrap.Modal(document.getElementById('editModal'));
				editModal.show();
			});
		</script>
	<?php endif; ?>
</body>

</html>