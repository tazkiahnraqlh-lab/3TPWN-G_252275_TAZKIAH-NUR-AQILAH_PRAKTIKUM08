
<?php
require __DIR__ . "/auth.php";
require __DIR__ . "/koneksi.php";
require __DIR__ . "/fungsi.php";

$judulHalaman = "Katalog Buku";
$kategoriTerpilih = (int) ($_GET["kategori"] ?? 0);
$kunci = trim($_GET["cari"] ?? "");
$pesan = "";

// Daftar putih pesan status Modul 8
$status = $_GET["status"] ?? "";

$teksStatus = [
    "tambah" => ["Buku baru berhasil disimpan.", "pesan-sukses"],
    "ubah" => ["Perubahan berhasil disimpan.", "pesan-sukses"],
    "hapus" => ["Buku berhasil dihapus.", "pesan-sukses"],
    "tidak-ada" => ["Buku yang diminta tidak ditemukan.", "pesan-error"],
    "token" => ["Token formulir tidak sah.", "pesan-error"],
];

$pesanStatus = "";
$kelasPesan = "";

if (isset($teksStatus[$status])) {
    [$pesanStatus, $kelasPesan] = $teksStatus[$status];
}

$kategori = [];
$buku = [];
$ringkas = ["judul" => 0, "stok" => 0];

try {
    $kategori = ambilKategori($koneksi);
    $buku = ambilBuku($koneksi, $kategoriTerpilih, $kunci);
    $ringkas = ambilRingkasan($koneksi);
} catch (mysqli_sql_exception $e) {
    error_log("Katalog gagal dimuat: " . $e->getMessage());
    $pesan = "Katalog buku gagal dimuat. Coba lagi beberapa saat.";
}

require __DIR__ . "/partials/header.php";
?>

<main class="konten">
    <h1><?= htmlspecialchars($judulHalaman) ?></h1>

    <p class="ringkas">
        Menampilkan <?= count($buku) ?> judul

        <?php if ($kunci !== ""): ?>
            untuk pencarian "<?= htmlspecialchars($kunci) ?>"
        <?php endif; ?>

        <?php if ($kategoriTerpilih > 0 && isset($kategori[$kategoriTerpilih])): ?>
            pada kategori <?= htmlspecialchars($kategori[$kategoriTerpilih]) ?>
        <?php else: ?>
            dari seluruh kategori
        <?php endif; ?>
    </p>

    <!-- Pesan jika katalog gagal dimuat -->
    <?php if ($pesan !== ""): ?>
        <p class="pesan-error">
            <?= htmlspecialchars($pesan) ?>
        </p>
    <?php endif; ?>

    <!-- Pesan status dari daftar putih -->
    <?php if ($pesanStatus !== ""): ?>
        <p class="<?= htmlspecialchars($kelasPesan) ?>">
            <?= htmlspecialchars($pesanStatus) ?>
        </p>
    <?php endif; ?>

    <?php if (count($buku) === 0): ?>
        <p class="ringkas">Buku tidak ditemukan.</p>

    <?php else: ?>

        <table class="tabel-data">
            <caption>Koleksi <?= NAMA_APLIKASI ?></caption>

            <thead>
                <tr>
                    <th scope="col">Judul</th>
                    <th scope="col">Penulis</th>
                    <th scope="col">Kategori</th>
                    <th scope="col">Tahun</th>
                    <th scope="col">Stok</th>
                    <th scope="col">Waktu Diubah</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($buku as $b): ?>
                    <tr>
                        <td class="judul-buku">
                            <?= htmlspecialchars($b["judul"]) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($b["penulis"]) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($b["kategori"]) ?>
                        </td>

                        <td>
                            <?= (int) $b["tahun"] ?>
                        </td>

                        <td>
                            <?= (int) $b["stok"] ?> ·
                            <?= labelStok((int) $b["stok"]) ?>
                        </td>

                        <!-- Kolom waktu diubah -->
                        <td>
                            <?= htmlspecialchars($b["waktu_diubah"] ?? "-") ?>
                        </td>

                        <!-- Tombol aksi -->
                        <td class="aksi">
                            <div class="aksi-tombol">

                                <a href="ubah.php?id=<?= (int) $b["id"] ?>">
                                    Ubah
                                </a>

                                <!-- Menuju halaman konfirmasi hapus -->
                                <a
                                    href="hapus.php?id=<?= (int) $b["id"] ?>"
                                    class="tombol-bahaya"
                                >
                                    Hapus
                                </a>

                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    <?php endif; ?>
</main>

<?php
require __DIR__ . "/partials/sidebar.php";
?>

</div>
</body>
</html>
