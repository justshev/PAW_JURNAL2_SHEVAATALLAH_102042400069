<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Proyek</title>
</head>
<body>
    <?php include("navbar.php") ?>
    <center>
        <div class="container">
            <h1>Tambah Proyek</h1>
            <div class="col-md-4 p-3">
                <div class="card">
                    <div class="card-body">
                        <form action="create.php" method="POST" enctype="multipart/form-data">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" name="nama_proyek" id="nama_proyek" required>
                                <label for="nama_proyek">Nama Proyek</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" name="nama_klien" id="nama_klien" required>
                                <label for="nama_klien">Nama Klien</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="date" class="form-control" name="deadline" id="deadline" required>
                                <label for="deadline">Deadline</label>
                            </div>
                            <div class="form-floating mb-3">
                                <select class="form-select" name="status" id="status" required>
                                    <option value="" disabled selected>Pilih Status</option>
                                    <option value="Berjalan">Berjalan</option>
                                    <option value="Selesai">Selesai</option>
                                    <option value="Tertunda">Tertunda</option>
                                </select>
                                <label for="status">Status</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="number" class="form-control" name="biaya" id="biaya" required>
                                <label for="biaya">Biaya</label>
                            </div>
                            <button type="submit" name="create" id="create" class="btn btn-primary mb-3 mt-3 w-100">Tambah</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    <center>
</body>
</html>
