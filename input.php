<?php
include 'koneksi.php';

// =======================
// PROSES INPUT MANUAL
// =======================
if (isset($_POST['simpan'])) {
    $nama = $_POST['nama'];
    $ekonomi = $_POST['ekonomi'];
    $nilai = $_POST['nilai_akademik'];
    $kehadiran = $_POST['kehadiran'];
    $sikap = $_POST['sikap'];
    $pelanggaran = $_POST['pelanggaran'];

    mysqli_query($conn, "INSERT INTO siswa 
    (nama, ekonomi, nilai_akademik, kehadiran, sikap, pelanggaran)
    VALUES ('$nama', '$ekonomi', '$nilai', '$kehadiran', '$sikap', '$pelanggaran')")
        or die("Error manual: " . mysqli_error($conn));
}

// =======================
// PROSES IMPORT CSV
// =======================
if (isset($_POST['upload'])) {

    if ($_FILES['file']['size'] > 0) {

        $file = $_FILES['file']['tmp_name'];

        // buka file
        $handle = fopen($file, "r");

        // 🔥 DETEKSI DELIMITER OTOMATIS
        $first_line = fgets($handle);
        $delimiter = (strpos($first_line, ';') !== false) ? ';' : ',';

        // reset pointer ke awal
        rewind($handle);

        // skip header
        fgetcsv($handle, 1000, $delimiter);

        $jumlah_insert = 0;

        while (($data = fgetcsv($handle, 1000, $delimiter)) !== FALSE) {

            // skip kalau kolom kurang
            if (count($data) < 6) {
                continue;
            }

            $nama = $data[0];
            $ekonomi = $data[1];
            $nilai = $data[2];
            $kehadiran = $data[3];
            $sikap = $data[4];
            $pelanggaran = $data[5];

            $query = mysqli_query($conn, "INSERT INTO siswa 
            (nama, ekonomi, nilai_akademik, kehadiran, sikap, pelanggaran)
            VALUES ('$nama', '$ekonomi', '$nilai', '$kehadiran', '$sikap', '$pelanggaran')");

            if ($query) {
                $jumlah_insert++;
            } else {
                echo "Error CSV: " . mysqli_error($conn) . "<br>";
            }
        }

        fclose($handle);

        echo "<p style='color:green;'>Import selesai! Data masuk: $jumlah_insert</p>";

    } else {
        echo "<p style='color:red;'>File kosong!</p>";
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>SPK Beasiswa - Input</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- NAVBAR -->
    <a href="index.php">Home</a> |
    <a href="input.php">Input</a> |
    <a href="proses_saw.php">Hasil</a>
    <hr>

    <h2>Input Data Siswa</h2>

    <!-- FORM MANUAL -->
    <form method="POST">
        Nama: <input type="text" name="nama" required><br><br>
        Ekonomi: <input type="number" name="ekonomi" required><br><br>
        Nilai Akademik: <input type="number" step="0.01" name="nilai_akademik" required><br><br>
        Kehadiran (%): <input type="number" step="0.01" name="kehadiran" required><br><br>
        Sikap: <input type="number" step="0.01" name="sikap" required><br><br>
        Pelanggaran: <input type="number" name="pelanggaran" required><br><br>

        <button type="submit" name="simpan">Simpan</button>
    </form>

    <hr>

    <!-- IMPORT CSV -->
    <h3>Import Data dari CSV</h3>
    <form method="POST" enctype="multipart/form-data">
        <input type="file" name="file" accept=".csv" required>
        <button type="submit" name="upload">Upload CSV</button>
    </form>

    <hr>

    <!-- TAMPIL DATA -->
    <h3>Data Siswa</h3>

    <table border="1" cellpadding="10">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Ekonomi</th>
            <th>Nilai</th>
            <th>Kehadiran</th>
            <th>Sikap</th>
            <th>Pelanggaran</th>
        </tr>

        <?php
        $data = mysqli_query($conn, "SELECT * FROM siswa");
        $no = 1;

        while ($d = mysqli_fetch_assoc($data)) {
            echo "<tr>
        <td>$no</td>
        <td>{$d['nama']}</td>
        <td>{$d['ekonomi']}</td>
        <td>{$d['nilai_akademik']}</td>
        <td>{$d['kehadiran']}</td>
        <td>{$d['sikap']}</td>
        <td>{$d['pelanggaran']}</td>
    </tr>";
            $no++;
        }
        ?>
    </table>

    <br>

    <a href="proses_saw.php">
        <button>Proses SPK (SAW)</button>
    </a>

</body>

</html>