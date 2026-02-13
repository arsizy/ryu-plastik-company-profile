<?php
$produk = $_GET['produk'] ?? '';
$kategori = $_GET['kategori'] ?? 'all';

$data = [

  // ===== PLASTIK =====
"plastik-tomat" => [
    "nama" => "Plastik Tomat",
    "harga" => "Rp 25.000 / pack",
    "ukuran" => "15 x 27 cm",
    "bahan" => "Plastik PE",
    "deskripsi" => "Plastik bening kuat untuk buah dan sayur.",
    "gambar" => "assets/img/masonry-portfolio/plastik PE Tomat 15 x 27.jpeg"
],
"gelas-plastik" => [
    "nama" => "Gelas Plastik",
    "harga" => "Rp 50.000 / pack",
    "ukuran" => "16 oz",
    "bahan" => "Plastik PET",
    "deskripsi" => "Gelas plastik bening untuk minuman dingin dan panas.",
    "gambar" => "assets/img/masonry-portfolio/[100 Pack - 16 oz_] Crystal Clear PET Plastic Cups… (1).jpeg"
],
"bubble-wrap" => [
    "nama" => "Bubble Wrap",
    "harga" => "Rp 35.000 / roll",
    "ukuran" => "125 cm x 50 m",
    "bahan" => "Plastik PE",
    "deskripsi" => "Bubble wrap pelindung barang saat pengiriman.",
    "gambar" => "assets/img/masonry-portfolio/Silahkan tambahkan BUBBLE WRAP untuk keamanan dan….jpeg"
],

"sterofom" => [
    "nama" => "Wadah Makanan Sterofom",
    "harga" => "Rp 2.500 / pcs",
    "ukuran" => "5 mm",
    "bahan" => "Plastik",
    "deskripsi" => "Tip-ex pita praktis dan cepat kering.",
    "gambar" => "assets/img/masonry-portfolio/strafor.jpeg"
],

"sendok-plastik" => [
    "nama" => "Sendok Plastik",
    "harga" => "Rp 2.500 / pcs",
    "ukuran" => "5 mm",
    "bahan" => "Plastik",
    "deskripsi" => "Tip-ex pita praktis dan cepat kering.",
    "gambar" => "assets/img/masonry-portfolio/This EcoChoice heavy weight compostable 6 1_2_….jpeg"
],

"kantong-plastik" => [
    "nama" => "Kantong Plastik Merk Tomat",
    "harga" => "Rp 2.500 / pcs",
    "ukuran" => "5 mm",
    "bahan" => "Plastik",
    "deskripsi" => "Tip-ex pita praktis dan cepat kering.",
    "gambar" => "assets/img/masonry-portfolio/kantong plastik merek TOMAT15x33 isi sktr 110….jpeg"
],


  // ===== ATK =====
"buku-campus" => [
    "nama" => "Buku Big Boss Campus",
    "harga" => "Rp 5.000 / pcs",
    "ukuran" => "Standar",
    "bahan" => "-",
    "deskripsi" => "Buku dengan standar media tulis yang sudah teruji.",
    "gambar" => "assets/img/masonry-portfolio/ORIGINAL Big Boss Campus Notebook is made from….jpeg"
],

"penghapus" => [
    "nama" => "Penghapus",
    "harga" => "Rp 3.000 / pcs",
    "ukuran" => "Standar",
    "bahan" => "Karet",
    "deskripsi" => "Penghapus lembut tidak merusak kertas.",
    "gambar" => "assets/img/masonry-portfolio/Pencil Eraser.jpeg"
],
"pencil-faber" => [
    "nama" => "Pencil Faber Castle",
    "harga" => "Rp 5.000 / pcs",
    "ukuran" => "HB",
    "bahan" => "Kayu",
    "deskripsi" => "Pensil berkualitas untuk menulis dan menggambar.",
    "gambar" => "assets/img/masonry-portfolio/download (4).jpeg"
],
"correction-tape" => [
    "nama" => "Correction Tape",
    "harga" => "Rp 7.000 / pcs",
    "ukuran" => "5 mm",
    "bahan" => "Plastik",
    "deskripsi" => "Tip-ex pita praktis dan cepat kering.",
    "gambar" => "assets/img/masonry-portfolio/download (5).jpeg"
],

"pulpen-joyko" => [
    "nama" => "Pulpen Joyko",
    "harga" => "Rp 3.000 / pcs",
    "ukuran" => "5 mm",
    "bahan" => "Plastik",
    "deskripsi" => "Tip-ex pita praktis dan cepat kering.",
    "gambar" => "assets/img/masonry-portfolio/Pulpen Joyko Gp - 266 I-tech 2 Pena Dengan Ujung….jpeg"
],

"pulpen-standar" => [
    "nama" => "Pulpen Standar AE7",
    "harga" => "Rp 2.500 / pcs",
    "ukuran" => "5 mm",
    "bahan" => "Plastik",
    "deskripsi" => "Tip-ex pita praktis dan cepat kering.",
    "gambar" => "assets/img/masonry-portfolio/Pulpen Standard AE7 Bollpoint Bollpen Standart….jpeg"
],


  // ===== BAHAN KUE =====
"tepung-roti" => [
    "nama" => "Tepung Roti",
    "harga" => "Rp 45.000 / karung",
    "ukuran" => "10 Kg",
    "bahan" => "Tepung roti",
    "deskripsi" => "Tepung roti kualitas bagus untuk gorengan.",
    "gambar" => "assets/img/masonry-portfolio/cepatDatangYa- Tepung Roti Karungan 8 Kg Putih 10 Kg Oren Mix Mamasuka.jpeg"
],
"baking-powder" => [
    "nama" => "Baking Powder",
    "harga" => "Rp 12.000 / pack",
    "ukuran" => "500 gr",
    "bahan" => "Bahan pengembang",
    "deskripsi" => "Baking powder untuk adonan kue agar mengembang sempurna.",
    "gambar" => "assets/img/masonry-portfolio/Koepoe koepoe baking powder _ baking Soda _ hercules double acting.jpeg"
],
"tepung-terigu" => [
    "nama" => "Tepung Terigu",
    "harga" => "Rp 10.000 / kg",
    "ukuran" => "1 Kg",
    "bahan" => "Tepung gandum",
    "deskripsi" => "Tepung terigu serbaguna untuk roti dan kue.",
    "gambar" => "assets/img/masonry-portfolio/tepu terigu ekonomis 1kg.jpeg"
],

"tepung-maizena" => [
    "nama" => "Tepung Maizena",
    "harga" => "Rp 10.000 / kg",
    "ukuran" => "1 Kg",
    "bahan" => "Tepung gandum",
    "deskripsi" => "Tepung terigu serbaguna untuk roti dan kue.",
    "gambar" => "assets/img/masonry-portfolio/MAIZENAKU TEPUNG MAIZENA Tepung pati jagung….jpeg"
],

"vanili" => [
    "nama" => "Vanili Bubuk",
    "harga" => "Rp 10.000 / kg",
    "ukuran" => "1 Kg",
    "bahan" => "Tepung gandum",
    "deskripsi" => "Tepung terigu serbaguna untuk roti dan kue.",
    "gambar" => "assets/img/masonry-portfolio/Vanili Bubuk Sachet _ Perisa Bubuk sachet (10pcs)….jpeg"
],

"mentega-blueband" => [
    "nama" => "Mentega BlueBand",
    "harga" => "Rp 10.000 / kg",
    "ukuran" => "1 Kg",
    "bahan" => "Tepung gandum",
    "deskripsi" => "Tepung terigu serbaguna untuk roti dan kue.",
    "gambar" => "assets/img/masonry-portfolio/MENTEGA BLUEBAND MARGARINE SACHET 200 GR….jpeg"
],

"pewarna-makanan" => [
    "nama" => "Pewarna Makanan",
    "harga" => "Rp 10.000 / kg",
    "ukuran" => "1 Kg",
    "bahan" => "Tepung gandum",
    "deskripsi" => "Tepung terigu serbaguna untuk roti dan kue.",
    "gambar" => "assets/img/masonry-portfolio/Buy Koepoe Koepoe Dark Red Food Colouring 30ml….jpeg"
],


];

if (!isset($data[$produk])) {
echo "<h3 class='text-center'>Produk tidak ditemukan</h3>";
exit;
}

$p = $data[$produk];
?>

<section class="section">
<div class="container">
    <div class="row align-items-center">
        <div class="col-lg-6">
        <img src="<?= $p['gambar']; ?>" class="img-fluid rounded" alt="">
    </div>
    <div class="col-lg-6">
        <h2><?= $p['nama']; ?></h2>
        <p><strong>Harga:</strong> <?= $p['harga']; ?></p>
        <p><strong>Ukuran:</strong> <?= $p['ukuran']; ?></p>
        <p><strong>Bahan:</strong> <?= $p['bahan']; ?></p>
        <p><?= $p['deskripsi']; ?></p>

        <a href="utama.php?page=product&kategori=<?= $kategori; ?>" class="btn btn-success mt-3">
        Kembali ke Produk
        </a>
    </div>
</div>
</div>
</section>
