<!DOCTYPE html>
<html lang="id">
<head>
    <style>
        h1 {
            text-align: center;
            margin-top: 20px;
            color: #333;
        }
    </style>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <h1>Tugas DB,Git,dan Github</h1>

    <div class="container mt-5">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Data Siswa XI RPL</h4>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th scope="col" class="text-center" width="5%">No</th>
                            <th scope="col">Nama Siswa</th>
                            <th scope="col" class="text-center" width="20%">Kelas</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Memanggil file koneksi
                        include 'koneksi.php';

                        // Query untuk mengambil data dari tabel siswa
                        $query = "SELECT * FROM siswa ORDER BY id ASC";
                        $result = mysqli_query($conn, $query);

                        // Cek apakah ada data
                        if (mysqli_num_rows($result) > 0) {
                            $no = 1;
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo "<tr>";
                                echo "<td class='text-center'>" . $no++ . "</td>";
                                echo "<td>" . htmlspecialchars($row['nama']) . "</td>";
                                echo "<td class='text-center'>" . htmlspecialchars($row['kelas']) . "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='3' class='text-center'>Belum ada data siswa.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>