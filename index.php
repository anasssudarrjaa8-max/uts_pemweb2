
<?php
require_once "config.php";

$query = mysqli_query($koneksi, "SELECT * FROM mahasiswa ORDER BY id DESC");

if (!$query) {
    die("Query gagal: " . mysqli_error($koneksi));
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
    </style>
</head>

<body>

<h2>Data Mahasiswa</h2>

<a href="tambah.php" class="tambah">+ Tambah Mahasiswa</a>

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
        <td><?= htmlspecialchars($data['nim']); ?></td>
        <td><?= htmlspecialchars($data['nama']); ?></td>
        <td><?= htmlspecialchars($data['jurusan']); ?></td>
        <td><?= htmlspecialchars($data['alamat']); ?></td>


        <td>
    <a href="edit.php?id=<?= (int)$data['id']; ?>"
       class="edit">Edit</a>

    <form action="hapus.php" method="POST"
          onsubmit="return confirm('Yakin ingin menghapus data ini?');">

        <input type="hidden" name="id"
               value="<?= (int)$data['id']; ?>">

        <button type="submit" class="hapus">
            Hapus
        </button>
    </form>
</td>
    </tr>
    

    <?php } ?>

</table>
<script>
function confirmDelete() {
    // Menampilkan dialog konfirmasi dengan tombol OK dan Cancel
    var response = confirm("Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan!");
    
    // Jika pengguna mengklik OK, return true (link akan dieksekusi)
    // Jika pengguna mengklik Cancel, return false (proses dibatalkan)
    return response;
}
</script>
</body>
</html>
