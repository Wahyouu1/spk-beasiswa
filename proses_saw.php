<?php
session_start();
include 'koneksi.php';

// ambil data siswa
$data = mysqli_query($conn, "SELECT * FROM siswa");

$siswa = [];
while ($row = mysqli_fetch_assoc($data)) {
    $siswa[] = $row;
}

// cek kalau data kosong
if (count($siswa) == 0) {
    echo "Data siswa belum ada!";
    exit;
}

// cari max & min (hindari error)
$max_nilai = max(array_column($siswa, 'nilai_akademik')) ?: 1;
$max_kehadiran = max(array_column($siswa, 'kehadiran')) ?: 1;
$max_sikap = max(array_column($siswa, 'sikap')) ?: 1;
$min_ekonomi = min(array_column($siswa, 'ekonomi')) ?: 1;

// ambil bobot dari AHP kalau ada
if (isset($_SESSION['bobot'])) {
    $bobot = $_SESSION['bobot'];
} else {
    // fallback default
    $bobot = [
        'ekonomi' => 0.4,
        'nilai' => 0.3,
        'kehadiran' => 0.15,
        'sikap' => 0.15
    ];
}

// proses SAW
$hasil = [];

foreach ($siswa as $s) {

    // hindari pembagian 0
    $ekonomi = $s['ekonomi'] ?: 1;

    // normalisasi
    $r_ekonomi = $min_ekonomi / $ekonomi; // cost
    $r_nilai = $s['nilai_akademik'] / $max_nilai;
    $r_kehadiran = $s['kehadiran'] / $max_kehadiran;
    $r_sikap = $s['sikap'] / $max_sikap;

    // skor akhir
    $skor = ($bobot['ekonomi'] * $r_ekonomi) +
        ($bobot['nilai'] * $r_nilai) +
        ($bobot['kehadiran'] * $r_kehadiran) +
        ($bobot['sikap'] * $r_sikap);

    $hasil[] = [
        'nama' => $s['nama'],
        'skor' => $skor
    ];
}

// sorting ranking
usort($hasil, function ($a, $b) {
    return $b['skor'] <=> $a['skor'];
});
?>

<!DOCTYPE html>
<html>

<head>
    <title>Hasil SPK Beasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- NAVBAR -->
    <a href="index.php">Home</a> |
    <a href="input.php">Input</a> |
    <a href="ahp.php">AHP</a> |
    <a href="proses_saw.php">Hasil</a>
    <hr>

    <h2>Hasil Ranking Beasiswa (Metode SAW)</h2>

    <!-- tampil bobot -->
    <h3>Bobot yang digunakan:</h3>
    <?php
    echo "Ekonomi: " . round($bobot['ekonomi'], 3) . "<br>";
    echo "Akademik: " . round($bobot['nilai'], 3) . "<br>";
    echo "Kehadiran: " . round($bobot['kehadiran'], 3) . "<br>";
    echo "Sikap: " . round($bobot['sikap'], 3) . "<br><hr>";
    ?>

    <table border="1" cellpadding="10">
        <tr>
            <th>Ranking</th>
            <th>Nama</th>
            <th>Skor</th>
        </tr>

        <?php
        $rank = 1;
        foreach ($hasil as $h) {
            echo "<tr>
        <td>$rank</td>
        <td>{$h['nama']}</td>
        <td>" . round($h['skor'], 4) . "</td>
    </tr>";
            $rank++;
        }
        ?>

    </table>

</body>

</html>