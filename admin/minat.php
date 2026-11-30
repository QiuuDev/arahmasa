<?php
require_once '../config/database.php';
require_once '../functions/auth.php';
checkAdmin();

// --- LOGIC PHP ---
$success = '';
$error = '';

// Handle Tambah Data
if (isset($_POST['simpan'])) {
    $kode = $_POST['kode'];
    $nama = $_POST['nama'];
    $ket  = $_POST['keterangan'];

    // Cek duplikat kode
    $cek = $conn->query("SELECT id FROM pakar_minat WHERE kode_minat = '$kode'");
    if($cek->num_rows > 0){
        $error = "Kode Minat sudah ada!";
    } else {
        $stmt = $conn->prepare("INSERT INTO pakar_minat (kode_minat, nama_minat, keterangan) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $kode, $nama, $ket);
        if($stmt->execute()) $success = "Data berhasil disimpan!";
        else $error = "Gagal menyimpan data.";
    }
}

// Handle Hapus Data
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $conn->query("DELETE FROM pakar_minat WHERE id = $id");
    header("Location: minat.php"); // Refresh biar bersih URL-nya
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<?php include '../layouts/head.php'; ?>
<body class="bg-slate-900">

    <?php include '../layouts/sidebar_admin.php'; ?>

    <main class="ml-64 p-8">
        <h1 class="text-3xl font-mono font-bold text-white mb-6">🎯 Manajemen Minat & Bakat</h1>

        <?php if($success): ?>
            <div class="mb-4 p-4 bg-green-500/20 border border-green-500/50 text-green-200 rounded-xl"><?= $success ?></div>
        <?php endif; ?>
        <?php if($error): ?>
            <div class="mb-4 p-4 bg-red-500/20 border border-red-500/50 text-red-200 rounded-xl"><?= $error ?></div>
        <?php endif; ?>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <div class="lg:col-span-1">
                <div class="glass-card p-6 rounded-2xl sticky top-4">
                    <h3 class="text-xl font-bold text-white mb-4 border-b border-slate-700 pb-2">Tambah Data Baru</h3>
                    <form method="POST">
                        <div class="mb-4">
                            <label class="block text-xs font-bold text-slate-400 mb-1">KODE (Misal: P01)</label>
                            <input type="text" name="kode" class="w-full px-4 py-2 rounded-lg input-modern" required>
                        </div>
                        <div class="mb-4">
                            <label class="block text-xs font-bold text-slate-400 mb-1">NAMA MINAT / JURUSAN</label>
                            <input type="text" name="nama" class="w-full px-4 py-2 rounded-lg input-modern" required>
                        </div>
                        <div class="mb-4">
                            <label class="block text-xs font-bold text-slate-400 mb-1">KETERANGAN / PROSPEK</label>
                            <textarea name="keterangan" rows="4" class="w-full px-4 py-2 rounded-lg input-modern" required></textarea>
                        </div>
                        <button type="submit" name="simpan" class="w-full py-2 bg-gradient-to-r from-cyan-600 to-blue-600 text-white font-bold rounded-lg hover:scale-[1.02] transition">
                            💾 Simpan Data
                        </button>
                    </form>
                </div>
            </div>

            <div class="lg:col-span-2">
                <div class="glass-card rounded-2xl overflow-hidden">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-800/50 text-slate-300 text-sm uppercase tracking-wider border-b border-slate-700">
                                <th class="p-4">Kode</th>
                                <th class="p-4">Nama Minat</th>
                                <th class="p-4 w-1/3">Keterangan</th>
                                <th class="p-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-slate-300 text-sm divide-y divide-slate-700/50">
                            <?php 
                            $data = $conn->query("SELECT * FROM pakar_minat ORDER BY kode_minat ASC");
                            while($row = $data->fetch_assoc()): 
                            ?>
                            <tr class="hover:bg-slate-800/30 transition">
                                <td class="p-4 font-mono text-cyan-400 font-bold"><?= $row['kode_minat'] ?></td>
                                <td class="p-4 font-bold text-white"><?= $row['nama_minat'] ?></td>
                                <td class="p-4 text-slate-400 truncate max-w-xs"><?= substr($row['keterangan'], 0, 50) ?>...</td>
                                <td class="p-4 text-center">
                                    <a href="?hapus=<?= $row['id'] ?>" onclick="return confirm('Yakin hapus?')" class="px-3 py-1 bg-red-500/20 text-red-400 rounded-md hover:bg-red-500 hover:text-white transition text-xs">
                                        Hapus
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                            
                            <?php if($data->num_rows == 0): ?>
                            <tr>
                                <td colspan="4" class="p-8 text-center text-slate-500 italic">Belum ada data minat.</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </main>

</body>
</html>