<?php
session_start();

if (isset($_POST['hitung'])) {

    $ea = $_POST['ea'];
    $ek = $_POST['ek'];
    $es = $_POST['es'];
    $ak = $_POST['ak'];
    $as = $_POST['as'];
    $ks = $_POST['ks'];

    // hindari pembagian 0
    if ($ea == 0 || $ek == 0 || $es == 0 || $ak == 0 || $as == 0 || $ks == 0) {
        echo "Nilai tidak boleh 0!";
        exit;
    }

    // matriks AHP
    $matrix = [
        [1, $ea, $ek, $es],
        [1 / $ea, 1, $ak, $as],
        [1 / $ek, 1 / $ak, 1, $ks],
        [1 / $es, 1 / $as, 1 / $ks, 1]
    ];

    // jumlah kolom
    for ($i = 0; $i < 4; $i++) {
        $col_sum[$i] = 0;
        for ($j = 0; $j < 4; $j++) {
            $col_sum[$i] += $matrix[$j][$i];
        }
    }

    // normalisasi
    for ($i = 0; $i < 4; $i++) {
        for ($j = 0; $j < 4; $j++) {
            $norm[$i][$j] = $matrix[$i][$j] / $col_sum[$j];
        }
    }

    // rata-rata baris = bobot
    for ($i = 0; $i < 4; $i++) {
        $bobot[$i] = array_sum($norm[$i]) / 4;
    }

    // 🔥 SIMPAN KE SESSION (INI YANG PENTING)
    $_SESSION['bobot'] = [
        'ekonomi' => $bobot[0],
        'nilai' => $bobot[1],
        'kehadiran' => $bobot[2],
        'sikap' => $bobot[3]
    ];
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>AHP - Bobot Kriteria</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <a href="index.php">Home</a> |
    <a href="input.php">Input</a> |
    <a href="proses_saw.php">SAW</a>
    <hr>

    <h2>Perhitungan AHP (Bobot Kriteria)</h2>

    <form method="POST">
        <p>Isi perbandingan (skala 1–9)</p>

        Ekonomi vs Akademik: <input type="number" name="ea" required><br><br>
        Ekonomi vs Kehadiran: <input type="number" name="ek" required><br><br>
        Ekonomi vs Sikap: <input type="number" name="es" required><br><br>

        Akademik vs Kehadiran: <input type="number" name="ak" required><br><br>
        Akademik vs Sikap: <input type="number" name="as" required><br><br>

        Kehadiran vs Sikap: <input type="number" name="ks" required><br><br>

        <button type="submit" name="hitung">Hitung Bobot</button>
    </form>

    <hr>

    <?php
    if (isset($bobot)) {
        echo "<h3>Bobot Kriteria:</h3>";
        echo "Ekonomi: " . round($bobot[0], 3) . "<br>";
        echo "Akademik: " . round($bobot[1], 3) . "<br>";
        echo "Kehadiran: " . round($bobot[2], 3) . "<br>";
        echo "Sikap: " . round($bobot[3], 3) . "<br>";
    }
    ?>

</body>

</html>