<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        if (isset($_POST['submit_matakuliah'])) {
            $nama_mk = $_POST['nama_mk'];
            $sks = $_POST['sks'];
            $id_dosen = $_POST['id_dosen'];
            $pdo->exec("INSERT INTO mata_kuliah (nama_mk, sks, id_dosen) VALUES ('$nama_mk', '$sks', '$id_dosen')");
        }
        if (isset($_POST['update_id'])) {
            $id = $_POST['update_id'];
            $nama_mk = $_POST['nama_mk'];
            $sks = $_POST['sks'];
            $id_dosen = $_POST['id_dosen'];
            $pdo->exec("UPDATE mata_kuliah SET nama_mk='$nama_mk', sks='$sks', id_dosen='$id_dosen' WHERE id_mk=$id");
        }
        if (isset($_POST['delete_id'])) {
            $id = $_POST['delete_id'];
            $pdo->exec("DELETE FROM mata_kuliah WHERE id_mk = $id");
        }
    } catch (PDOException $e) {
        echo "<div class='alert alert-danger'>Error: " . $e->getMessage() . "</div>";
    }
}

$stmt_matakuliah = $pdo->query("SELECT * FROM mata_kuliah");
if (!$stmt_matakuliah) {
    echo "<div class='alert alert-warning'>Gagal mengambil data dari tabel mata_kuliah.</div>";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Mata Kuliah</title>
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
        <h2>Daftar Mata Kuliah</h2>
        <div class="table-container">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Mata Kuliah</th>
                        <th>SKS</th>
                        <th>ID Dosen</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($stmt_matakuliah && $stmt_matakuliah->rowCount() > 0) {
                        while ($row = $stmt_matakuliah->fetch()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['id_mk']); ?></td>
                            <td><?php echo htmlspecialchars($row['nama_mk']); ?></td>
                            <td><?php echo htmlspecialchars($row['sks']); ?></td>
                            <td><?php echo htmlspecialchars($row['id_dosen']); ?></td>
                            <td>
                                <form method="post" style="display:inline;" onsubmit="return confirm('Yakin hapus data?');">
                                    <input type="hidden" name="delete_id" value="<?php echo htmlspecialchars($row['id_mk']); ?>">
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editModal" onclick="editMatakuliah(<?php echo $row['id_mk']; ?>, '<?php echo addslashes(htmlspecialchars($row['nama_mk'])); ?>', '<?php echo $row['sks']; ?>', '<?php echo $row['id_dosen']; ?>')">Edit</button>
                            </td>
                        </tr>
                        <?php endwhile;
                    } else {
                        echo "<tr><td colspan='5' class='text-center'>Tidak ada data mata kuliah.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <h3>Tambah Mata Kuliah</h3>
        <form method="post" class="mb-4">
            <div class="form-group">
                <label>Nama Mata Kuliah:</label><input type="text" name="nama_mk" class="form-control" required>
            </div>
            <div class="form-group">
                <label>SKS:</label><input type="number" name="sks" class="form-control" required>
            </div>
            <div class="form-group">
                <label>ID Dosen:</label><input type="number" name="id_dosen" class="form-control" required>
            </div>
            <button type="submit" name="submit_matakuliah" class="btn btn-primary">Tambah</button>
        </form>

      
        <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editModalLabel">Edit Data Mata Kuliah</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form method="post" id="editForm">
                            <input type="hidden" name="update_id" id="update_id">
                            <div class="form-group">
                                <label>Nama Mata Kuliah:</label><input type="text" name="nama_mk" id="edit_nama_mk" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label>SKS:</label><input type="number" name="sks" id="edit_sks" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label>ID Dosen:</label><input type="number" name="id_dosen" id="edit_id_dosen" class="form-control" required>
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
    <script src="scripts.js"></script>
    <script>
        function editMatakuliah(id, nama_mk, sks, id_dosen) {
            $('#update_id').val(id);
            $('#edit_nama_mk').val(nama_mk);
            $('#edit_sks').val(sks);
            $('#edit_id_dosen').val(id_dosen);
            $('#editModal').modal('show');
        }
    </script>
</body>
</html>