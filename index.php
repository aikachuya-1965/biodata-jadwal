<?php
$nama_lengkap="Galuh Sekar Larasati";
$nama_panggilan="Galuh";
$agama="Islam";
$tempat_lahir="Semarang";
$tanggal_lahir="04";
$bulan_lahir="Mei";
$tahun_lahir="2009";
$alamat="Jalan Tunjung Biru Selatan";
$keinginan_10_tahun_lagi="Project Manager";
$hobi=["Bermain Alat Musik", "Membaca", "Bermain Game"];
$skills=[
    "HTML"=> 65,
    "CSS"=> 20,
    "PHP"=> 52,
    "JavaScript"=> 60,
];
$gender="Perempuan";
$riwayat_pendidikan=[
    ["SD Negeri 01 Semarang", 2016, 2021],
    ["SMP Negeri 28 Semarang", 2022],
    ["SMP Negeri 15 Semarang",2023, 2024],
    ["SMK Negeri 8 Semarang", 2025, 2026, 2027]
];
$kewarganegaraan="Indonesia";
$no_wa="082134408685";
$email="larasati04mei@gmail.com";
$tahun_sekarang=date("Y");
$umur=$tahun_sekarang-$tahun_lahir;
$umur_10=$umur+10;
$tahun_10=$tahun_sekarang+10;
$makanan_favorit=["Nasi Goreng", "Mi Ayam", "Bakso"];
$minuman_favorit=["Air MIneral", "Matcha"];
$motto_hidup="Tetaplah berkembang walau hanya 1%";

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biodata <?= $nama_lengkap ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1> Biodata Diri</h1>

    <img src="https://via.placeholder.com/150" alt="foto">

    <p><b>Nama:</b> <?= $nama_lengkap; ?> </p>
    <p><b>Panggilan:</b> <?= $nama_panggilan; ?> </p>
    <p><b>Umur:</b> <?= $umur; ?> </p>
    <p><b>Alamat:</b> <?= $alamat; ?></p>

    <hr>

    <h2> Keinginan 10 Tahun Lagi</h2>
    <p>
        Hai namaku <?= $nama_panggilan?>, saat ini tahun <?= $tahun_sekarang ?>, aku adalah seorang pelajar yang berumur <?= $umur ?> tahun.
        10 tahun lagi di tahun <?= $tahun_10 ?> aku ingin menjadi programmer profesional dan membangun startup teknologi.
    </p>

    <hr>

    <h2>Skills</h2>
    <?php foreach ($skills as $nama_skills => $nilai): ?>
        <label><?= $nama_skills ?></label>
        <input type="range" value="<?= $nilai ?>" max=100 disabled>
        <?php endforeach; ?>
    
    <hr>

    <h2> Hobi </h2>
    <ol>
    <?php foreach ($hobi as $h):?>
        <li><?= $h ?></li>
    <?php endforeach; ?>
    </ol>

    <h2> Makanan Favorit </h2>
    <ul style="list-style-type:square;">
    <?php foreach ($makanan_favorit as $m): ?>
        <li><?= $m ?></li>
    <?php endforeach; ?>
    </ul>

    <h2> Minuman Favorit</h2>
    <ol type="A">
    <?php foreach ($minuman_favorit as $mi): ?>
        <li><?= $mi ?></li>
    <?php endforeach; ?>
    </ol>

    <h2> Riwayat Pendidikan</h2>
    <table border="1">
    <tr>
     <th>Sekolah</th><th>Mulai</th><th>Lulus</th>
    </tr>
    <?php foreach ($riwayat_pendidikan as $p): ?>
        <tr>
            <td><?= $p[0] ??'-' ?></td>
            <td><?= $p[1] ??'-' ?></td>
            <td><?= $p[2] ??'-' ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <hr>

    <marquee><?= $motto_hidup ?></marquee>

    <br><br>
    <a href="jadwal.php"> Lihat Jadwal!</a>

    <script src="script.js"></script>
</body>
</html>