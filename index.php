<?php
// Menggunakan file koneksi Anda
include 'api/db.php';

// Inisialisasi variabel untuk form edit
$id = ""; $nim = ""; $nama = ""; $alamat = ""; $no_telp = "";
$update_mode = false;

// PROSES SIMPAN & UPDATE
if (isset($_POST['simpan'])) {
    $nim     = mysqli_real_escape_string($conn, $_POST['nim']);
    $nama    = mysqli_real_escape_string($conn, $_POST['nama']);
    $alamat  = mysqli_real_escape_string($conn, $_POST['alamat']);
    $no_telp = mysqli_real_escape_string($conn, $_POST['no_telp']);

    if ($_POST['id'] != "") {
        // Update Data (Menggunakan variabel $conn dari koneksi Anda)
        $id_update = $_POST['id'];
        $sql = "UPDATE tb_mahasiswa SET nim='$nim', nama='$nama', alamat='$alamat', no_telp='$no_telp' WHERE id='$id_update'";
    } else {
        // Tambah Data Baru
        $sql = "INSERT INTO tb_mahasiswa (nim, nama, alamat, no_telp) VALUES ('$nim', '$nama', '$alamat', '$no_telp')";
    }

    if (mysqli_query($conn, $sql)) {
        header("Location: index.php");
        exit();
    }
}

// PROSES HAPUS
if (isset($_GET['hapus'])) {
    $id_hapus = $_GET['hapus'];
    $sql = "DELETE FROM tb_mahasiswa WHERE id='$id_hapus'";
    if (mysqli_query($conn, $sql)) {
        header("Location: index.php");
        exit();
    }
}

// PROSES AMBIL DATA UNTUK EDIT
if (isset($_GET['edit'])) {
    $id_edit = $_GET['edit'];
    $update_mode = true;
    $sql = "SELECT * FROM tb_mahasiswa WHERE id='$id_edit'";
    $query = mysqli_query($conn, $sql);
    $data = mysqli_fetch_assoc($query);
    
    if ($data) {
        $id      = $data['id'];
        $nim     = $data['nim'];
        $nama    = $data['nama'];
        $alamat  = $data['alamat'];
        $no_telp = $data['no_telp'];
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Mahasiswa - Tailwind CSS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans leading-normal tracking-normal">

    <div class="container mx-auto p-6 max-w-6xl">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800 border-b-4 border-blue-500 pb-2">Data Mahasiswa</h1>
            <?php if(!$update_mode): ?>
                <button onclick="toggleModal(true)" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg shadow-md transition duration-200 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                    Tambah Mahasiswa
                </button>
            <?php endif; ?>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <?php if ($update_mode): ?>
            <div class="bg-white p-6 rounded-xl shadow-md border border-gray-200 h-fit">
                <h2 class="text-xl font-bold text-gray-700 mb-4">Edit Data Mahasiswa</h2>
                <form action="index.php" method="POST" class="space-y-4">
                    <input type="hidden" name="id" value="<?php echo $id; ?>">
                    <div>
                        <label class="block text-gray-600 text-sm font-semibold mb-1">NIM</label>
                        <input type="text" name="nim" value="<?php echo $nim; ?>" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-gray-600 text-sm font-semibold mb-1">Nama Lengkap</label>
                        <input type="text" name="nama" value="<?php echo $nama; ?>" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-gray-600 text-sm font-semibold mb-1">No. Telepon</label>
                        <input type="text" name="no_telp" value="<?php echo $no_telp; ?>" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-gray-600 text-sm font-semibold mb-1">Alamat</label>
                        <textarea name="alamat" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"><?php echo $alamat; ?></textarea>
                    </div>
                    <div class="flex gap-2 pt-2">
                        <button type="submit" name="simpan" class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-2 rounded-lg transition">Update</button>
                        <a href="index.php" class="w-full bg-gray-400 hover:bg-gray-500 text-white text-center font-semibold py-2 rounded-lg transition block">Batal</a>
                    </div>
                </form>
            </div>
            <?php endif; ?>

            <div class="<?php echo $update_mode ? 'lg:col-span-2' : 'lg:col-span-3'; ?> bg-white rounded-xl shadow-md overflow-hidden border border-gray-200">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-800 text-white text-sm uppercase tracking-wider">
                                <th class="py-3 px-4 text-center w-12">No</th>
                                <th class="py-3 px-4">NIM</th>
                                <th class="py-3 px-4">Nama</th>
                                <th class="py-3 px-4">No. Telp</th>
                                <th class="py-3 px-4">Alamat</th>
                                <th class="py-3 px-4 text-center w-32">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-700 divide-y divide-gray-200 text-sm">
                            <?php
                            $sql_tampil = "SELECT * FROM tb_mahasiswa ORDER BY id DESC";
                            $query_tampil = mysqli_query($conn, $sql_tampil);
                            $no = 1;

                            if(mysqli_num_rows($query_tampil) > 0) {
                                while ($row = mysqli_fetch_assoc($query_tampil)) {
                                    echo "<tr class='hover:bg-gray-50 transition'>";
                                    echo "<td class='py-3 px-4 text-center'>".$no++."</td>";
                                    echo "<td class='py-3 px-4 font-semibold text-gray-900'>".$row['nim']."</td>";
                                    echo "<td class='py-3 px-4'>".$row['nama']."</td>";
                                    echo "<td class='py-3 px-4'>".($row['no_telp'] ?? '-')."</td>";
                                    echo "<td class='py-3 px-4 max-w-xs truncate'>".($row['alamat'] ?? '-')."</td>";
                                    echo "<td class='py-3 px-4 text-center flex justify-center gap-2'>";
                                    echo "<a href='index.php?edit=".$row['id']."' class='text-blue-600 hover:text-blue-900 bg-blue-100 hover:bg-blue-200 p-1.5 rounded transition' title='Edit'><svg xmlns='http://www.w3.org/2000/svg' class='h-4 w-4' fill='none' viewBox='0 0 24 24' stroke='currentColor'><path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z' /></svg></a>";
                                    echo "<a href='index.php?hapus=".$row['id']."' onclick='return confirm(\"Apakah Anda yakin ingin menghapus data ini?\")' class='text-red-600 hover:text-red-900 bg-red-100 hover:bg-red-200 p-1.5 rounded transition' title='Hapus'><svg xmlns='http://www.w3.org/2000/svg' class='h-4 w-4' fill='none' viewBox='0 0 24 24' stroke='currentColor'><path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16' /></svg></a>";
                                    echo "</td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='6' class='py-6 text-center text-gray-500 italic'>Belum ada data mahasiswa.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div id="modalTambah" class="fixed inset-0 bg-black bg-opacity-50 hidden justify-center items-center z-50 p-4 animate-fade-in">
        <div class="bg-white rounded-xl shadow-xl max-w-md w-full overflow-hidden transform transition-all scale-95">
            <div class="bg-blue-600 text-white px-6 py-4 flex justify-between items-center">
                <h3 class="text-lg font-bold">Tambah Mahasiswa Baru</h3>
                <button onclick="toggleModal(false)" class="text-white hover:text-gray-200">&times;</button>
            </div>
            <form action="index.php" method="POST" class="p-6 space-y-4">
                <input type="hidden" name="id" value="">
                <div>
                    <label class="block text-gray-700 text-sm font-semibold mb-1">NIM</label>
                    <input type="text" name="nim" required placeholder="Contoh: 2201010001" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-gray-700 text-sm font-semibold mb-1">Nama Lengkap</label>
                    <input type="text" name="nama" required placeholder="Nama Lengkap" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-gray-700 text-sm font-semibold mb-1">No. Telepon</label>
                    <input type="text" name="no_telp" placeholder="08xxxxxxxxxx" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-gray-700 text-sm font-semibold mb-1">Alamat</label>
                    <textarea name="alamat" rows="3" placeholder="Alamat rumah..." class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="toggleModal(false)" class="bg-gray-300 hover:bg-gray-400 text-gray-700 font-semibold py-2 px-4 rounded-lg transition">Batal</button>
                    <button type="submit" name="simpan" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg shadow-md transition">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleModal(show) {
            const modal = document.getElementById('modalTambah');
            if (show) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            } else {
                modal.classList.remove('flex');
                modal.classList.add('hidden');
            }
        }
    </script>
</body>
</html>