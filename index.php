<?php

// ===============================
// BAGIAN 1: BACA DATA
// ===============================
function readData()
{
    $file = "inventory.json";
    // ini nama file buat nyimpen data
    // bayangin kayak buku catatan kecil

    if (!file_exists($file)) {
        // kalau file nya belum ada
        // berarti belum punya "buku catatan"

        file_put_contents($file, json_encode([]));
        // kita bikin file baru
        // isinya kosong dulu (belum ada tugas)
    }

    $data = file_get_contents($file);
    // ini baca isi file
    // kayak buka buku terus baca isinya

    return json_decode($data, true);
    // ubah dari JSON ke array PHP
    // biar bisa dipakai di program
}



// ===============================
// BAGIAN 2: SIMPAN DATA
// ===============================
function saveData($data)
{
    file_put_contents(
        "inventory.json",
        // simpan ke file ini

        json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
        // ubah data ke JSON
        // PRETTY_PRINT = biar rapi enak dilihat
        // UNESCAPED_SLASHES = biar link ga aneh
    );
}



// ===============================
// BAGIAN 3: TEMPAT ERROR
// ===============================
$errors = [];
// ini wadah buat nampung error
// kalau user salah isi nanti masuk sini



// ===============================
// BAGIAN 4: CEK TOMBOL SUBMIT
// ===============================
if (isset($_POST["tambah"])) {

    // ambil data dari form input
    $namatugas = $_POST["namatugas"];
    $deskripsi = $_POST["deskripsi"];
    $foto      = $_POST["foto"];
    $kategori  = $_POST["kategori"];
    $status    = $_POST["status"];



    // VALIDASI NAMA
    if ($namatugas == "") {
        $errors[] = "nama tugas wajib diisi.";
        // kalau kosong → error
    }

    // VALIDASI DESKRIPSI
    if ($deskripsi == "") {
        $errors[] = "deskripsi wajib diisi.";
        // kalau kosong → error
    }

    // VALIDASI FOTO
    if ($foto == "") {
        $errors[] = "URL foto wajib diisi.";
        // kalau kosong → error

    } elseif (!filter_var($foto, FILTER_VALIDATE_URL)) {
        // cek apakah ini benar-benar link

        $errors[] = "Format URL tidak valid.";

    } else {

        $allowedExtensions = ["jpg"];
        // cuma boleh gambar .jpg

        $ext = strtolower(
            pathinfo(
                parse_url($foto, PHP_URL_PATH),
                PATHINFO_EXTENSION
            )
        );
        // ambil ekstensi file (jpg/png dll)

        if (!in_array($ext, $allowedExtensions)) {
            $errors[] = "URL harus berupa file gambar .jpg";
            // kalau bukan jpg → error
        }
    }



    // KALAU TIDAK ADA ERROR
    if (empty($errors)) {

        $data = readData();
        // ambil data lama dulu

        $data[] = [
            "id"         => time(),
            // bikin id unik dari waktu sekarang

            "namatugas"  => $namatugas,
            "deskripsi"  => $deskripsi,
            "foto"       => $foto,
            "kategori"   => $kategori,
            "status"     => $status
        ];
        // tambahin data baru ke list

        saveData($data);
        // simpan ke file

        header("Location: index.php");
        // refresh halaman biar form kosong lagi

        exit;
    }
}



// ===============================
// BAGIAN 5: HAPUS DATA
// ===============================
if (isset($_GET["hapus"])) {

    $id = $_GET["hapus"];
    // ambil id yang mau dihapus

    $data = readData();
    // ambil semua data

    $data = array_filter($data, function ($item) use ($id) {
        return $item["id"] != $id;
        // kalau id sama → dibuang
    });

    saveData(array_values($data));
    // simpan lagi + rapihin index array

    header("Location: index.php");
    // refresh halaman

    exit;
}



// ===============================
// BAGIAN 6: AMBIL DATA
// ===============================
$data = readData();
// ini nanti dipakai buat ditampilkan
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <!-- biar tulisan normal -->

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- biar responsive di hp -->

    <title>Mini Task Manager</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- ambil bootstrap biar tampilan langsung bagus -->
</head>

<body>

<div class="container py-5">
    <!-- pembungkus biar rapi -->

    <h1 class="mb-4 fw-bold">Mini Task Manager</h1>

    <!-- ================= FORM ================= -->
    <div class="card mb-4">
        <div class="card-body">

            <?php if (!empty($errors)) : ?>
                <!-- kalau ada error -->

                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach ($errors as $error) : ?>
                            <li><?= $error ?></li>
                            <!-- tampilkan error satu-satu -->
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="" method="POST">
                <!-- kirim data ke halaman ini -->

                <input type="text" name="namatugas" class="form-control mb-3" placeholder="Nama Tugas">
                <!-- input nama tugas -->

                <input type="text" name="deskripsi" class="form-control mb-3" placeholder="Deskripsi Singkat">
                <!-- input deskripsi -->

                <input type="text" name="foto" class="form-control mb-3" placeholder="Link Gambar .jpg">
                <!-- input link gambar -->

                <div class="row mb-3">
                    <div class="col-md-6">
                        <select name="kategori" class="form-select">
                            <option value="Sekolah">Sekolah</option>
                            <option value="Pribadi">Pribadi</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                        <!-- pilih kategori -->
                    </div>

                    <div class="col-md-6">
                        <select name="status" class="form-select">
                            <option value="Selesai">Selesai</option>
                            <option value="BelumSelesai">Belum Selesai</option>
                        </select>
                        <!-- pilih status -->
                    </div>
                </div>

                <button type="submit" name="tambah" class="btn btn-md bg-success text-white w-100">
                    Tambah Tugas
                </button>
                <!-- tombol simpan -->

            </form>
        </div>
    </div>



    <!-- ================= FILTER ================= -->
    <div class="mb-4">
        <!-- tombol buat nyaring -->

        <button class="btn btn-primary filter-btn" data-filter="Semua">Semua</button>
        <button class="btn btn-outline-primary filter-btn" data-filter="Sekolah">Sekolah</button>
        <button class="btn btn-outline-primary filter-btn" data-filter="Pribadi">Pribadi</button>
        <button class="btn btn-outline-primary filter-btn" data-filter="Lainnya">Lainnya</button>
    </div>



    <!-- ================= DATA ================= -->
    <div class="row">

        <?php foreach ($data as $item) : ?>
            <!-- ulang semua data -->

            <div class="col-md-4 mb-4 card-item" data-kategori="<?= $item['kategori'] ?>">

                <div class="card h-100 shadow-md">

                    <img src="<?= $item["foto"] ?>" style="height: 200px; object-fit: cover;">
                    <!-- tampilkan gambar -->

                    <span class="d-flex me-auto btn btn-sm btn-info text-white">
                        <?= $item["kategori"] ?>
                    </span>
                    <!-- label kategori -->

                    <div class="card-body">

                        <h4 class="card-title fw-semibold">
                            <?= $item["namatugas"] ?>
                        </h4>
                        <!-- nama tugas -->

                        <p class="small">
                            <?= $item["deskripsi"] ?>
                        </p>
                        <!-- deskripsi -->

                        <p class="btn btn-sm btn-success">
                            <?= $item["status"] ?>
                        </p>
                        <!-- status -->

                        <div class="text-end">
                            <a href="?hapus=<?= $item['id'] ?>"
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('Yakin ingin menghapus?')">
                                Hapus
                            </a>
                            <!-- tombol hapus -->
                        </div>

                    </div>
                </div>
            </div>

        <?php endforeach; ?>

    </div>

</div>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>



<script>
// ambil semua tombol filter
let buttons = document.querySelectorAll(".filter-btn");

buttons.forEach((button) => {

    button.addEventListener("click", function () {

        let kategori = this.dataset.filter;
        // ambil kategori yang dipilih

        buttons.forEach(btn => {
            btn.classList.remove("btn-primary");
            btn.classList.add("btn-outline-primary");
        });
        // reset semua tombol

        this.classList.remove("btn-outline-primary");
        this.classList.add("btn-primary");
        // tombol aktif jadi warna solid

        document.querySelectorAll(".card-item").forEach((card) => {

            if (kategori === "Semua" || card.dataset.kategori === kategori) {
                card.style.display = "block";
                // tampilkan kalau cocok
            } else {
                card.style.display = "none";
                // sembunyikan kalau ga cocok
            }   

        });

    });

});
</script>

</body>
</html>