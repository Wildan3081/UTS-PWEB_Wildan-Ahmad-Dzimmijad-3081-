<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['submit_dosen'])) {
        $nama_dosen = $_POST['nama_dosen'];
        $email_dosen = $_POST['email_dosen'];
        $jurusan = $_POST['jurusan_dosen'];
        $pdo->exec("INSERT INTO dosen (nama_dosen, email_dosen, jurusan) VALUES ('$nama_dosen', '$email_dosen', '$jurusan')");
    }
    if (isset($_POST['update_id'])) {
        $id = $_POST['update_id'];
        $nama_dosen = $_POST['nama_dosen'];
        $email_dosen = $_POST['email_dosen'];
        $jurusan = $_POST['jurusan_dosen'];
        $pdo->exec("UPDATE dosen SET nama_dosen='$nama_dosen', email_dosen='$email_dosen', jurusan='$jurusan' WHERE id_dosen=$id");
    }
    if (isset($_POST['delete_id'])) {
        $id = $_POST['delete_id'];
        $pdo->exec("DELETE FROM dosen WHERE id_dosen = $id");
    }
}

$stmt_dosen = $pdo->query("SELECT * FROM dosen");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Dosen</title>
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
        <h2>Daftar Dosen</h2>
        <div class="table-container">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Jurusan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $stmt_dosen->fetch()): ?>
                    <tr>
                        <td><?php echo $row['id_dosen']; ?></td>
                        <td><?php echo $row['nama_dosen']; ?></td>
                        <td><?php echo $row['email_dosen']; ?></td>
                        <td><?php echo $row['jurusan']; ?></td>
                        <td>
                            <form method="post" style="display:inline;" onsubmit="return confirm('Yakin hapus data?');">
                                <input type="hidden" name="delete_id" value="<?php echo $row['id_dosen']; ?>">
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                            <button class="btn btn-primary btn-sm" onclick="editDosen(<?php echo $row['id_dosen']; ?>, '<?php echo $row['nama_dosen']; ?>', '<?php echo $row['email_dosen']; ?>', '<?php echo $row['jurusan']; ?>')">Edit</button>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <h3>Tambah Dosen</h3>
        <form method="post" class="mb-4">
            <div class="form-group">
                <label>Nama Dosen:</label><input type="text" name="nama_dosen" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Email Dosen:</label><input type="email" name="email_dosen" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Jurusan:</label><input type="text" name="jurusan_dosen" class="form-control" required>
            </div>
            <button type="submit" name="submit_dosen" class="btn btn-primary">Tambah</button>
        </form>

        <!-- Modal untuk Edit -->
        <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editModalLabel">Edit Data Dosen</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form method="post" id="editForm">
                            <input type="hidden" name="update_id" id="update_id">
                            <div class="form-group">
                                <label>Nama Dosen:</label><input type="text" name="nama_dosen" id="edit_nama_dosen" class="form-control">
                            </div>
                            <div class="form-group">
                                <label>Email Dosen:</label><input type="email" name="email_dosen" id="edit_email_dosen" class="form-control">
                            </div>
                            <div class="form-group">
                                <label>Jurusan:</label><input type="text" name="jurusan_dosen" id="edit_jurusan_dosen" class="form-control">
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
        function editDosen(id, nama_dosen, email_dosen, jurusan_dosen) {
            $('#update_id').val(id);
            $('#edit_nama_dosen').val(nama_dosen);
            $('#edit_email_dosen').val(email_dosen);
            $('#edit_jurusan_dosen').val(jurusan_dosen);
            $('#editModal').modal('show');
        }
    </script>
</body>
</html>