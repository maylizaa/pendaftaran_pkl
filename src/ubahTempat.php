
<?php
session_start();
require_once __DIR__ . '/config/koneksi.php';

$id = $_GET["id"];
function getTempat($conn, $id) { 
    $stmt = $conn->prepare("SELECT * FROM tempat_pkl WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

$tempat = getTempat($conn, $id);

function ubahTempat($conn) {
    $id = $_POST['id'] ?? '';
    $nama_tempat = $_POST['nama_tempat'] ?? '';
    $bidang      = $_POST['bidang'] ?? '';
    $alamat      = $_POST['alamat'] ?? '';
    $pembimbing  = $_POST['pembimbing'] ?? '';
    $no_telp     = $_POST['no_telp'] ?? '';
    $kuota       = $_POST['kuota'] ?? '';

    // Validasi input
    if (empty($nama_tempat) || empty($bidang) || empty($alamat) || empty($pembimbing) || empty($no_telp) || empty($kuota)) {
        echo "<script>alert('Semua field harus diisi.');</script>";
        return;
    }

    // Menyimpan data ke database
    $stmt = $conn->prepare("UPDATE tempat_pkl SET 
        nama_tempat = ?,
        bidang_usaha = ?,
        alamat = ?,
        no_hp = ?,
        kuota = ?,
        pembimbing = ?
    WHERE id = ?
");
    $stmt->execute([$nama_tempat, $bidang, $alamat, $no_telp, $kuota, $pembimbing, $id]);
    return $stmt->rowCount();
}

if (isset($_POST["ubah"])) {
    $ubah = ubahTempat($conn);
    if ($ubah > 0) {
        echo "
        <script>
        alert('Data Tempat PKL berhasil diubah!');
        window.location.href = 'tempat.php';
        </script>
        ";
        die();
    }
}



?>

<?php include_once("templates/header.php"); ?>

    <div class="flex min-h-screen">

        <!-- ================= SIDEBAR ================= -->
        <?php include_once("templates/sidebar.php"); ?>
        <!-- ================= KONTEN ================= -->
        <main class="ml-64 flex-1">

            <!-- TOPBAR -->
            <?php include_once("templates/topbar.php"); ?>

            <!-- ISI -->
            <section class="p-8">
              <div class="bg-gray-50 min-h-screen">

    <div class="max-w-5xl mx-auto px-6 py-8">

        <!-- JUDUL -->
        <div class="mb-7">
            <h1 class="text-2xl font-bold text-gray-800">
                Ubah Data Tempat PKL
            </h1>
        </div>

        <!-- TOMBOL KEMBALI -->
        <a href="index.php"
           class="inline-block mb-5 text-blue-600 hover:text-blue-800 font-medium">
            &larr; Kembali ke Daftar Tempat PKL
        </a>

        <!-- FORM -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-7">

            <div class="mb-6 border-b pb-4">
                <h2 class="text-lg font-semibold text-gray-800">
                    Data Tempat PKL
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    Silakan ubah tempat PKL berikut.
                </p>
            </div>

            <form method="post" action="">
                <input type="hidden" name="id" value="<?= $tempat["id"]; ?>">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <!-- NAMA TEMPAT -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Nama Perusahaan / Instansi
                        </label>

                        <input type="text"
                               name="nama_tempat"
                               value="<?= $tempat["nama_tempat"] ?>"
                               required
                               placeholder="Contoh: PT Maju Jaya"
                               class="w-full border border-gray-300 rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <!-- BIDANG -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Bidang Keahlian
                        </label>

                        <select name="bidang"
                                required
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-blue-500">

                            <option value="">Pilih Bidang</option>

                            <?php
                            $daftar_bidang = [
                                'Teknologi Informasi',
                                'Desain & Web',
                                'Teknik Komputer',
                                'Administrasi',
                                'Akuntansi',
                                'Lainnya'
                            ];

                            foreach ($daftar_bidang as $item):
                            ?>
                                <option value="<?= htmlspecialchars($item) ?>"
                                    <?= (($_POST['bidang'] ?? '') === $item) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($item) ?>
                                </option>
                            <?php endforeach; ?>

                        </select>
                    </div>

                    <!-- ALAMAT -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Alamat Lengkap
                        </label>

                        <textarea name="alamat" required rows="3" class="w-full border border-gray-300 rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-blue-500"><?= $tempat["alamat"] ?>
                        </textarea>
                    </div>

                    <!-- PEMBIMBING -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Nama Pembimbing
                        </label>

                        <input type="text"
                         value="<?= $tempat["pembimbing"] ?>"
                               name="pembimbing"
                               required
                               placeholder="Nama pembimbing lapangan"
                               class="w-full border border-gray-300 rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <!-- NO TELEPON -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Nomor Telepon
                        </label>

                        <input type="tel"
                         value="<?= $tempat["no_hp"] ?>"
                               name="no_telp"
                               required
                               
                               placeholder="Contoh: 081234567890"
                               class="w-full border border-gray-300 rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <!-- KUOTA -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Kuota Siswa
                        </label>

                        <input type="number"
                         value="<?= $tempat["kuota"] ?>"
                               name="kuota"
                               min="0"
                               required
                               placeholder="Contoh: 5"
                               class="w-full border border-gray-300 rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-blue-500">

                        <p class="text-xs text-gray-500 mt-2">
                            Masukkan jumlah siswa yang dapat diterima.
                        </p>
                    </div>

                </div>

                <!-- TOMBOL -->
                <div class="flex justify-end gap-3 mt-8 border-t pt-6">

                    <a href="tempat.php"
                       class="px-5 py-3 rounded-lg border border-gray-300 text-gray-600 hover:bg-gray-100">
                        Batal
                    </a>

                    <button type="submit" name="ubah"
                            class="px-6 py-3 rounded-lg bg-blue-600 text-white font-semibold hover:bg-blue-700">
                        Ubah Data Tempat PKL
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>
            </section>

        </main>

    </div>

<?php include_once("templates/footer.php"); ?>

