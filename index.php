
<?php
require_once "config.php";
require_once "security.php";
require_once "auth_check.php";

// Mengambil data mahasiswa
$sql = "SELECT * FROM mahasiswa ORDER BY id DESC";
$query = mysqli_query($koneksi, $sql);

if (!$query) {
    error_log("Query index gagal: " . mysqli_error($koneksi));
    die("Gagal mengambil data mahasiswa.");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background: #f5f5f5;
        }

        h2 {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        th {
            background: #eeeeee;
        }

        .tambah {
            display: inline-block;
            padding: 10px 15px;
            background: #198754;
            color: white;
            text-decoration: none;
            margin-bottom: 15px;
            border-radius: 4px;
        }

        .hapus {
            padding: 7px 12px;
            background: #dc3545;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .hapus:hover {
            background: #bb2d3b;
        }

        .edit {
            display: inline-block;
            padding: 7px 12px;
            background: #ffc107;
            color: black;
            text-decoration: none;
            border-radius: 4px;
            margin-bottom: 5px;
        }

        @media (max-width: 600px) {
            body {
                margin: 10px;
            }

            table {
                font-size: 12px;
            }

            th, td {
                padding: 6px;
            }
        }
    </style>
</head>

<body>

<h2>Data Mahasiswa</h2>
<div style="margin-bottom: 15px;">
    <span>
        Selamat datang, <?= e($_SESSION['username']) ?>
    </span>

    <form action="logout.php" method="POST" style="display:inline;">
        <input type="hidden" name="csrf_token"
               value="<?= e(buat_token_csrf()) ?>">

        <button type="submit">Logout</button>
    </form>
</div>

<a href="tambah.php" class="tambah">
    + Tambah Mahasiswa
</a>

<table>
    <tr>
        <th>No</th>
        <th>NIM</th>
        <th>Nama</th>
        <th>Jurusan</th>
        <th>Alamat</th>
        <th>Aksi</th>
    </tr>

    <?php
    $no = 1;

    while ($data = mysqli_fetch_assoc($query)) {
    ?>

    <tr>
        <td><?= $no++; ?></td>

        <td><?= e($data['nim']); ?></td>

        <td><?= e($data['nama']); ?></td>

        <td><?= e($data['jurusan']); ?></td>

        <td><?= e($data['alamat']); ?></td>

        <td>
            <a href="edit.php?id=<?= (int)$data['id']; ?>"
               class="edit">
                Edit
            </a>

            <form action="hapus.php"
                  method="POST"
                  onsubmit="return confirm('Yakin ingin menghapus data ini?');">

                <input type="hidden"
                       name="id"
                       value="<?= (int)$data['id']; ?>">

                <input type="hidden"
                       name="csrf_token"
                       value="<?= e($_SESSION['csrf_token']); ?>">

                <button type="submit" class="hapus">
                    Hapus
                </button>

            </form>
        </td>
    </tr>

    <?php } ?>

    <?php if (mysqli_num_rows($query) === 0) { ?>
        <tr>
            <td colspan="6" style="text-align:center;">
                Belum ada data mahasiswa.
            </td>
        </tr>
    <?php } ?>

</table>

</body>
</html>

<?php
mysqli_free_result($query);
?>
