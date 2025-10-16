<?php
// connect to db
include("connect.php");

// Cek apakah ada data yang dikirim melalui search
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// Buat query untuk menampilkan data sesuai pencarian (prepared statement)
$stmt = mysqli_prepare($conn, "SELECT * FROM proyek WHERE nama_proyek LIKE ? ORDER BY id DESC");
$like = "%" . $search . "%";
mysqli_stmt_bind_param($stmt, 's', $like);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// Tampung hasil query ke dalam array
$projects = [];
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $projects[] = $row;
    }
}
?>

    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>List Proyek</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>

    <body>
        <?php include("navbar.php") ?>
        <center>
            <div class="container mt-5">
                <h1>List Proyek</h1>

                <!-- Form Search -->
                <form action="list_proyek.php" method="GET" class="form-inline mb-3" style="display: flex; align-items: center; width: 50%;">
                    <input class="form-control me-2" type="search" name="search" placeholder="Cari proyek..." aria-label="Search" value="<?=$search ?>">
                    <button class="btn btn-outline-success" type="submit">Search</button>
                </form>


                <table class="table align-middle table-striped">
                    <thead>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Nama Proyek</th>
                            <th scope="col">Nama Klien</th>
                            <th scope="col">Deadline</th>
                            <th scope="col">Status</th>
                            <th scope="col">Biaya</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($projects) == 0) : ?>
                            <tr>
                                <th colspan="7" class="text-center">TIDAK ADA DATA</th>
                            </tr>
                        <?php endif; ?>

                        <?php foreach ($projects as $p) : ?>
                            <tr>
                                <td><?= htmlspecialchars($p["id"]) ?></td>
                                <td><?= htmlspecialchars($p["nama_proyek"]) ?></td>
                                <td><?= htmlspecialchars($p["nama_klien"]) ?></td>
                                <td><?= htmlspecialchars($p["deadline"]) ?></td>
                                <td><?= htmlspecialchars($p["status"]) ?></td>
                                <td><?= htmlspecialchars($p["biaya"]) ?></td>
                                <td>
                                    <a href="./form_detail_proyek.php?id=<?= urlencode($p["id"]) ?>" class="btn btn-primary">Detail</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </center>
    </body>

    </html>
