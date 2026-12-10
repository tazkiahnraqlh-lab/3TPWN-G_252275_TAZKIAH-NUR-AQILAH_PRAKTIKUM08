
<?php
require __DIR__ . "/auth.php";
require __DIR__ . "/koneksi.php";
require __DIR__ . "/fungsi.php";

// ==================================
// PROSES PENGHAPUSAN MELALUI POST
// ==================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Memeriksa token CSRF
    if (!tokenSah()) {
        header("Location: index.php?status=token");
        exit;
    }

    // Mengambil ID buku
    $id = (int) ($_POST["id"] ?? 0);

    if ($id <= 0) {
        header("Location: index.php?status=tidak-ada");
        exit;
    }

    // Menghapus buku berdasarkan ID
    $stmt = mysqli_prepare(
        $koneksi,
        "DELETE FROM buku WHERE id = ?"
    );

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    // Memeriksa jumlah baris yang terhapus
    if (mysqli_stmt_affected_rows($stmt) === 0) {
        header("Location: index.php?status=tidak-ada");
        exit;
    }

    // Kembali ke katalog
    header("Location: index.php?status=hapus");
    exit;
}


// ==================================
// HALAMAN KONFIRMASI PENGHAPUSAN
// ==================================

// Mengambil ID dari URL
if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    header("Location: index.php");
    exit;
}

$id = (int) ($_GET["id"] ?? 0);

// Mengambil data buku
$buku = $id > 0 ? ambilBukuSatu($koneksi, $id) : false;

if ($buku === false) {
    header("Location: index.php?status=tidak-ada");
    exit;
}

$judulHalaman = "Konfirmasi Hapus Buku";

require __DIR__ . "/partials/header.php";
?>

<main class="konten">

    <h1>Konfirmasi Hapus Buku</h1>

    <p>
        Apakah kamu yakin ingin menghapus buku
        <strong>
            <?= htmlspecialchars($buku["judul"]) ?>
        </strong>?
    </p>

    <form action="hapus.php" method="post">

        <input
            type="hidden"
            name="id"
            value="<?= (int) $buku["id"] ?>"
        >

        <input
            type="hidden"
            name="token"
            value="<?= htmlspecialchars(tokenCsrf()) ?>"
        >

        <button type="submit" class="tombol-bahaya">
            Ya, Hapus
        </button>

        <a href="index.php">Batal</a>

    </form>

</main>

<?php
require __DIR__ . "/partials/sidebar.php";
?>
</div>
</body>
</html>
