<?php
require_once '../config/database.php';
require_once '../functions/auth.php';
checkAdmin();

$success = ''; $error = '';

// Simpan Data
if (isset($_POST['simpan'])) {
    $kode = $_POST['kode'];
    $nama = $_POST['nama'];

    $cek = $conn->query("SELECT id FROM pakar_gejala WHERE kode_gejala = '$kode'");
    if($cek->num_rows > 0){
        $error = "Kode Gejala sudah ada!";
    } else {
        $stmt = $conn->prepare("INSERT INTO pakar_gejala (kode_gejala, nama_gejala) VALUES (?, ?)");
        $stmt->bind_param("ss", $kode, $nama);
        if($stmt->execute()) $success = "Gejala berhasil ditambahkan!";
        else $error = "Gagal menyimpan data.";
    }
}

// Hapus Data
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $conn->query("DELETE FROM pakar_gejala WHERE id = $id");
    header("Location: gejala.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<?php include '../layouts/head.php'; ?>
<body class="bg-slate-900">

    <?php include '../layouts/sidebar_admin.php'; ?>

    <main class="ml-64 p-8">
        <h1 class="text-3xl font-mono font-bold text-white mb-6">🧩 Data Gejala (Pertanyaan)</h1>

        <?php if($success): ?><div class="mb-4 p-4 bg-green-500/20 text-green-200 border border-green-500/50 rounded-xl"><?= $success ?></div><?php endif; ?>
        <?php if($error): ?><div class="mb-4 p-4 bg-red-500/20 text-red-200 border border-red-500/50 rounded-xl"><?= $error ?></div><?php endif; ?>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-1">
                <div class="glass-card p-6 rounded-2xl sticky top-4">
                    <h3 class="text-xl font-bold text-white mb-4 border-b border-slate-700 pb-2">Input Gejala Baru</h3>
                    <form method="POST">
                        <div class="mb-4">
                            <label class="block text-xs font-bold text-slate-400 mb-1">KODE (Misal: G01)</label>
                            <input type="text" name="kode" class="w-full px-4 py-2 rounded-lg input-modern" placeholder="G..." required>
                        </div>
                        <div class="mb-4">
                            <label class="block text-xs font-bold text-slate-400 mb-1">PERTANYAAN / GEJALA</label>
                            <textarea name="nama" rows="4" class="w-full px-4 py-2 rounded-lg input-modern" placeholder="Contoh: Apakah anda suka memecahkan masalah logika?" required></textarea>
                        </div>
                        <button type="submit" name="simpan" class="w-full py-2 bg-gradient-to-r from-pink-600 to-purple-600 text-white font-bold rounded-lg hover:scale-[1.02] transition">
                            💾 Simpan Gejala
                        </button>
                    </form>
                </div>
            </div>

            <div class="lg:col-span-2">
                <div class="glass-card rounded-2xl overflow-hidden">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-800/50 text-slate-300 text-sm uppercase border-b border-slate-700">
                                <th class="p-4">Kode</th>
                                <th class="p-4">Pertanyaan Gejala</th>
                                <th class="p-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-slate-300 text-sm divide-y divide-slate-700/50">
                            <?php 
                            $data = $conn->query("SELECT * FROM pakar_gejala ORDER BY kode_gejala ASC");
                            while($row = $data->fetch_assoc()): 
                            ?>
                            <tr class="hover:bg-slate-800/30 transition">
                                <td class="p-4 font-mono text-pink-400 font-bold"><?= $row['kode_gejala'] ?></td>
                                <td class="p-4 text-white"><?= $row['nama_gejala'] ?></td>
                                <td class="p-4 text-center">
                                    <a href="?hapus=<?= $row['id'] ?>" onclick="return confirm('Hapus gejala ini? Rules yang terkait juga akan terhapus!')" class="px-3 py-1 bg-red-500/20 text-red-400 rounded-md hover:bg-red-500 hover:text-white transition text-xs">Hapus</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</body>
</html>