<?php
include("navbar.php");

// connect to db
include("connect.php");

// get id secara aman
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// ambil data proyek via prepared statement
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
    <title>Perbarui Proyek</title>
</head>

<body>
    <div class="row">
        <center>
            <h1>Perbarui Proyek</h1>
            <div class="col-md-4 p-3">
                <div class="card">
                    <div class="card-body">
                        <form action="update.php" method="POST" enctype="multipart/form-data">
                            <!-- Data proyek berdasarkan id -->
                            <input type="hidden" class="form-control" name="id" id="id" value="<?= htmlspecialchars($project["id"] ?? '') ?>">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" name="nama_proyek" id="nama_proyek" value="<?= htmlspecialchars($project["nama_proyek"] ?? '') ?>" required>
                                <label for="nama_proyek">Nama Proyek</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" name="nama_klien" id="nama_klien" value="<?= htmlspecialchars($project["nama_klien"] ?? '') ?>" required>
                                <label for="nama_klien">Nama Klien</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="date" class="form-control" name="deadline" id="deadline" value="<?= htmlspecialchars($project["deadline"] ?? '') ?>" required>
                                <label for="deadline">Deadline</label>
                            </div>
                            <div class="form-floating mb-3">
                                <select class="form-select" name="status" id="status" required>
                                    <?php $statuses = ['Berjalan','Selesai','Tertunda']; $current = $project['status'] ?? ''; ?>
                                    <option value="" disabled <?= $current ? '' : 'selected' ?>>Pilih Status</option>
                                    <?php foreach ($statuses as $s): ?>
                                        <option value="<?= $s ?>" <?= $current===$s ? 'selected' : '' ?>><?= $s ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <label for="status">Status</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="number" class="form-control" name="biaya" id="biaya" value="<?= htmlspecialchars($project["biaya"] ?? '') ?>" required>
                                <label for="biaya">Biaya</label>
                            </div>
                            <button type="submit" name="update" id="update" class="btn btn-primary mb-3 mt-3 w-100">Simpan</button>
                        </form>
                    </div>
                </div>
            </div>
            <center>
    </div>
</body>

</html>