<?php
session_start();
include 'koneksi.php';

// ambil data
$data = mysqli_query($conn, "SELECT * FROM siswa");

$siswa = [];
while ($row = mysqli_fetch_assoc($data)) {
    $siswa[] = $row;
}

if (count($siswa) == 0) {
    echo "Data kosong!";
    exit;
}

// bobot dari AHP / fallback
if (isset($_SESSION['bobot'])) {
    $bobot = $_SESSION['bobot'];
} else {
    $bobot = [
        'ekonomi' => 0.4,
        'nilai' => 0.3,
        'kehadiran' => 0.15,
        'sikap' => 0.15
    ];
}

// =====================
// STEP 1: NORMALISASI
// =====================
foreach ($siswa as $i => $s) {
    $x[$i] = [
        'ekonomi' => $s['ekonomi'],
        'nilai' => $s['nilai_akademik'],
        'kehadiran' => $s['kehadiran'],
        'sikap' => $s['sikap']
    ];
}

// pembagi
foreach (['ekonomi', 'nilai', 'kehadiran', 'sikap'] as $k) {
    $sum = 0;
    foreach ($x as $row) {
        $sum += pow($row[$k], 2);
    }
    $pembagi[$k] = sqrt($sum);
}

// normalisasi
foreach ($x as $i => $row) {
    foreach ($row as $k => $v) {
        $r[$i][$k] = $v / $pembagi[$k];
    }
}

// =====================
// STEP 2: NORMALISASI TERBOBOT
// =====================
foreach ($r as $i => $row) {
    foreach ($row as $k => $v) {
        $y[$i][$k] = $v * $bobot[$k];
    }
}

// =====================
// STEP 3: SOLUSI IDEAL
// =====================
foreach (['ekonomi', 'nilai', 'kehadiran', 'sikap'] as $k) {

    $col = array_column($y, $k);

    if ($k == 'ekonomi') {
        // cost
        $ideal_plus[$k] = min($col);
        $ideal_min[$k] = max($col);
    } else {
        // benefit
        $ideal_plus[$k] = max($col);
        $ideal_min[$k] = min($col);
    }
}

// =====================
// STEP 4: JARAK
// =====================
foreach ($y as $i => $row) {

    $d_plus = 0;
    $d_min = 0;

    foreach ($row as $k => $v) {
        $d_plus += pow($v - $ideal_plus[$k], 2);
        $d_min += pow($v - $ideal_min[$k], 2);
    }

    $d_plus = sqrt($d_plus);
    $d_min = sqrt($d_min);

    // =====================
    // STEP 5: NILAI PREFERENSI
    // =====================
    $v = $d_min / ($d_min + $d_plus);

    $hasil[] = [
        'nama' => $siswa[$i]['nama'],
        'nilai' => $v
    ];
}

// ranking
usort($hasil, function ($a, $b) {
    return $b['nilai'] <=> $a['nilai'];
});
?>

<!DOCTYPE html>
<html>

<head>
    <title>TOPSIS</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <a href="index.php">Home</a> |
    <a href="input.php">Input</a> |
    <a href="proses_saw.php">SAW</a> |
    <a href="topsis.php">TOPSIS</a>
    <hr>

    <h2>Hasil Ranking (Metode TOPSIS)</h2>

    <table border="1" cellpadding="10">
        <tr>
            <th>Rank</th>
            <th>Nama</th>
            <th>Nilai</th>
        </tr>

        <?php
        $rank = 1;
        foreach ($hasil as $h) {
            echo "<tr>
        <td>$rank</td>
        <td>{$h['nama']}</td>
        <td>" . round($h['nilai'], 4) . "</td>
    </tr>";
            $rank++;
        }
        ?>

    </table>

</body>

</html>