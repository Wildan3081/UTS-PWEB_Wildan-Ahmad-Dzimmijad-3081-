<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['submit_mahasiswa'])) {
        $nim = $_POST['nim'];
        $nama = $_POST['nama'];
        $jurusan = $_POST['jurusan'];
        $alamat = $_POST['alamat'];
        $email = $_POST['email'];
        $pdo->exec("INSERT INTO mahasiswa (nim, nama, jurusan, alamat, email) VALUES ('$nim', '$nama', '$jurusan', '$alamat', '$email')");
    }
    if (isset($_POST['update_id'])) {
        $id = $_POST['update_id'];
        $nim = $_POST['nim'];
        $nama = $_POST['nama'];
        $jurusan = $_POST['jurusan'];
        $alamat = $_POST['alamat'];
        $email = $_POST['email'];
        $pdo->exec("UPDATE mahasiswa SET nim='$nim', nama='$nama', jurusan='$jurusan', alamat='$alamat', email='$email' WHERE id=$id");
    }
    if (isset($_POST['delete_id'])) {
        $id = $_POST['delete_id'];
        $pdo->exec("DELETE FROM mahasiswa WHERE id = $id");
    }
}

$stmt_mahasiswa = $pdo->query("SELECT * FROM mahasiswa");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
       
        body {
            background-color: #f5f7fa; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333;
            padding-top: 56px;
        }

        .container {
            padding: 30px;
            max-width: 1200px;
        }

        h2, h3 {
            font-weight: 500;
            color: #1a1a1a;
            margin-bottom: 20px;
        }

    
        .table-container {
            margin-bottom: 20px;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }

        .table {
            border: none;
        }

        .table thead th {
            background-color: #4a90e2; 
            color: #fff;
            font-weight: 600;
            border-bottom: none;
        }

        .table-striped tbody tr:nth-of-type(odd) {
            background-color: #f9fbfd;
        }

        .table-hover tbody tr:hover {
            background-color: #e6eefb;
            transition: background-color 0.2s ease;
        }

        .table td, .table th {
            vertical-align: middle;
            padding: 12px;
            border-top: 1px solid #e9ecef;
        }


        .form-group {
            margin-bottom: 15px;
        }

        .form-control {
            border-radius: 8px;
            border: 1px solid #ced4da;
            padding: 10px;
            font-size: 14px;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        .form-control:focus {
            border-color: #4a90e2;
            box-shadow: 0 0 5px rgba(74, 144, 226, 0.3);
            outline: none;
        }

        .btn {
            border-radius: 8px;
            padding: 8px 16px;
            font-weight: 500;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .btn-primary {
            background-color: #4a90e2;
            border: none;
        }

        .btn-primary:hover {
            background-color: #357abd;
            transform: translateY(-2px);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .btn-danger {
            background-color: #e74c3c;
            border: none;
        }

        .btn-danger:hover {
            background-color: #c0392b;
            transform: translateY(-2px);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .btn-sm {
            padding: 6px 12px;
        }

        .modal-content {
            border-radius: 10px;
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
            border: none;
        }

        .modal-header {
            background-color: #4a90e2;
            color: #fff;
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
        }

        .modal-title {
            font-weight: 600;
        }

        .btn-close {
            filter: invert(1);
        }

        .modal-body {
            padding: 20px;
        }

       
        @media (max-width: 768px) {
            .container {
                padding: 15px;
            }
            .table td, .table th {
                font-size: 14px;
                padding: 8px;
            }
            .btn {
                padding: 6px 12px;
            }
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="container mt-4">
        <h2>Daftar Mahasiswa</h2>
        <div class="table-container">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Jurusan</th>
                        <th>Alamat</th>
                        <th>Email</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $stmt_mahasiswa->fetch()): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['nim']; ?></td>
                        <td><?php echo $row['nama']; ?></td>
                        <td><?php echo $row['jurusan']; ?></td>
                        <td><?php echo $row['alamat']; ?></td>
                        <td><?php echo $row['email']; ?></td>
                        <td>
                            <form method="post" style="display:inline;" onsubmit="return confirm('Yakin hapus data?');">
                                <input type="hidden" name="delete_id" value="<?php echo $row['id']; ?>">
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                            <button class="btn btn-primary btn-sm" onclick="editMahasiswa(<?php echo $row['id']; ?>, '<?php echo $row['nim']; ?>', '<?php echo $row['nama']; ?>', '<?php echo $row['jurusan']; ?>', '<?php echo $row['alamat']; ?>', '<?php echo $row['email']; ?>')">Edit</button>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <h3>Tambah Mahasiswa</h3>
        <form method="post" class="mb-4">
            <div class="form-group">
                <label>NIM:</label><input type="text" name="nim" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Nama:</label><input type="text" name="nama" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Jurusan:</label><input type="text" name="jurusan" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Alamat:</label><input type="text" name="alamat" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Email:</label><input type="email" name="email" class="form-control" required>
            </div>
            <button type="submit" name="submit_mahasiswa" class="btn btn-primary">Tambah</button>
        </form>

        <!-- Modal untuk Edit -->
        <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editModalLabel">Edit Data Mahasiswa</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form method="post" id="editForm">
                            <input type="hidden" name="update_id" id="update_id">
                            <div class="form-group">
                                <label>NIM:</label><input type="text" name="nim" id="edit_nim" class="form-control">
                            </div>
                            <div class="form-group">
                                <label>Nama:</label><input type="text" name="nama" id="edit_nama" class="form-control">
                            </div>
                            <div class="form-group">
                                <label>Jurusan:</label><input type="text" name="jurusan" id="edit_jurusan" class="form-control">
                            </div>
                            <div class="form-group">
                                <label>Alamat:</label><input type="text" name="alamat" id="edit_alamat" class="form-control">
                            </div>
                            <div class="form-group">
                                <label>Email:</label><input type="email" name="email" id="edit_email" class="form-control">
                            </div>
                            <button type="submit" class="btn btn-primary mt-3">Simpan</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function editMahasiswa(id, nim, nama, jurusan, alamat, email) {
            $('#update_id').val(id);
            $('#edit_nim').val(nim);
            $('#edit_nama').val(nama);
            $('#edit_jurusan').val(jurusan);
            $('#edit_alamat').val(alamat);
            $('#edit_email').val(email);
            $('#editModal').modal('show');
        }
    </script>
</body>
</html>