<?php
include("navbar.php");

// connect to db
include("connect.php");

// get id secara aman
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// sql query menggunakan prepared statement
$stmt = mysqli_prepare($conn, "SELECT * FROM proyek WHERE id = ?");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$project = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Proyek</title>
</head>

<body>
    <div class="row">
        <center>
            <h1>Detail Proyek</h1>
            <div class="col-md-4 p-3">
                <div class="card">
                    <div class="card-body">
                        <form action="" method="POST" enctype="multipart/form-data">
                            <!-- Tampilkan masing-masing data yang telah diambil dari database tadi -->
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" id="nama_proyek" value="<?= htmlspecialchars($project["nama_proyek"] ?? '') ?>" disabled>
                                <label for="nama_proyek">Nama Proyek</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" id="nama_klien" value="<?= htmlspecialchars($project["nama_klien"] ?? '') ?>" disabled>
                                <label for="nama_klien">Nama Klien</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="date" class="form-control" id="deadline" value="<?= htmlspecialchars($project["deadline"] ?? '') ?>" disabled>
                                <label for="deadline">Deadline</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" id="status" value="<?= htmlspecialchars($project["status"] ?? '') ?>" disabled>
                                <label for="status">Status</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="number" class="form-control" id="biaya" value="<?= htmlspecialchars($project["biaya"] ?? '') ?>" disabled>
                                <label for="biaya">Biaya</label>
                            </div>
                            <a name="update" id="update" href="form_update_proyek.php?id=<?= urlencode($id) ?>" class="btn btn-warning mb-3 mt-3 w-100">Edit</a>
                            <a name="delete" id="delete" href="delete.php?id=<?= urlencode($id) ?>" class="btn btn-danger mb-3 mt-3 w-100">Delete</a>
                        </form>
                    </div>
                </div>
            </div>
            <center>
    </div>
</body>

</html>