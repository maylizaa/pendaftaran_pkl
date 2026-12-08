<?php
session_start();
require_once __DIR__ . '/config/koneksi.php';


if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    die();
    }

function daftarSiswa($conn) {
    $stmt = $conn->query("SELECT s.*, t.nama_tempat FROM siswa AS s LEFT JOIN tempat_pkl AS t ON s.tempat_id = t.id WHERE nama_siswa != 'Admin'");
    return $stmt->fetchAll();
}
$siswa = daftarSiswa($conn);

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
                    <div>
                        <h2 class="text-lg font-semibold text-gray-800">
                            Daftar Siswa
                        </h2>
                    </div>
                    <div class="mt-4">
                        <table>
                            <thead>
                                <tr>
                                    <th class="px-3 py-1 bg-slate-200 border border-slate-300">No</th>
                                    <th class="px-3 py-1 bg-slate-200 border border-slate-300">NIS</th>
                                    <th class="px-3 py-1 bg-slate-200 border border-slate-300">Nama Siswa</th>
                                    <th class="px-3 py-1 bg-slate-200 border border-slate-300">Jenis Kelamin</th>
                                    <th class="px-3 py-1 bg-slate-200 border border-slate-300">Jurusan</th>
                                    <th class="px-3 py-1 bg-slate-200 border border-slate-300">Lokasi PKL</th>
                                    <th class="px-3 py-1 bg-slate-200 border border-slate-300">Status</th>
                                    <!-- <th class="px-3 py-1 bg-slate-200 border border-slate-300">Action</th> -->
                                </tr>
                            </thead>
                            <tbody>
                                <?php $x = 1; foreach($siswa as $s) : ?>
                                <tr class="">
                                    <td class="px-3 py-1 border border-slate-300"><?php echo $x++; ?></td>
                                    <td class="px-3 py-1 border border-slate-300"><?= $s["nis"]; ?></td>
                                    <td class="px-3 py-1 border border-slate-300"><?= $s["nama_siswa"]; ?></td>
                                     <td class="px-3 py-1 border border-slate-300"><?= $s["jenis_kelamin"]; ?></td>
                                    <td class="px-3 py-1 border border-slate-300"><?= $s["jurusan"]; ?></td>
                                    <?php if($s["nama_tempat"] == null): ?>
                                        <td class="px-3 py-1 border border-slate-300 text-slate-500">Belum Memilih Tempat PKL</td>
                                    <?php else : ?>
                                        <td class="px-3 py-1 border border-slate-300 font-semibold text-green-600"><?= $s["nama_tempat"]; ?></td>
                                    <?php endif; ?>
                                    <td class="px-3 py-1 border border-slate-300"><?= $s["status"]; ?></td>
                                    <!-- <td class="px-3 py-1 border border-slate-300">
                                        <div class="flex gap-2">

                                            <a
                                                href="ubahTempat.php"
                                                class="block w-full rounded-lg bg-blue-600 px-4 py-1 text-center text-sm font-medium text-white transition hover:bg-blue-700"
                                            >
                                            Ubah
                                            </a>

                                            <form action="" method="post" class="w-full">
                                                <input type="hidden" name="id">
                                                <button type="submit" name="hapus" onclick="return confirm('yakin hapus tempat PKL ?')" class="w-full rounded-lg bg-red-600 px-4 py-1 text-center text-sm font-medium text-white transition hover:bg-red-700">
                                                    Hapus
                                                </button>
                                            </form>
                                            

                                        </div>
                                    </td> -->
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
            </section>

        </main>

    </div>

<?php include_once("templates/footer.php"); ?>