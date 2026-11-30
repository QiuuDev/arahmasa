<?php
require_once '../config/database.php';
require_once '../functions/auth.php';
checkAdmin();

$success = ''; $error = '';

// Simpan Rule Baru
if (isset($_POST['simpan'])) {
    $minat_id  = $_POST['minat_id'];
    $gejala_id = $_POST['gejala_id'];
    $mb        = floatval($_POST['mb']);
    $md        = floatval($_POST['md']);
    
    // Hitung CF Pakar (Rumus Dasar)
    $cf_pakar  = $mb - $md;

    // Cek apakah kombinasi Minat & Gejala ini sudah ada?
    $cek = $conn->query("SELECT id FROM pakar_rules WHERE minat_id='$minat_id' AND gejala_id='$gejala_id'");
    
    if($cek->num_rows > 0) {
        $error = "Rule untuk kombinasi ini sudah ada!";
    } else {
        $stmt = $conn->prepare("INSERT INTO pakar_rules (minat_id, gejala_id, mb, md, cf_pakar) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("iiddd", $minat_id, $gejala_id, $mb, $md, $cf_pakar);
        if($stmt->execute()) $success = "Rule baru berhasil disimpan!";
        else $error = "Gagal menyimpan rule.";
    }
}

// Hapus Rule
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $conn->query("DELETE FROM pakar_rules WHERE id = $id");
    header("Location: rules.php");
    exit();
}

// Ambil Data untuk Dropdown
$list_minat = $conn->query("SELECT * FROM pakar_minat ORDER BY nama_minat ASC");
$list_gejala = $conn->query("SELECT * FROM pakar_gejala ORDER BY kode_gejala ASC");
?>

<!DOCTYPE html>
<html lang="id">
<?php include '../layouts/head.php'; ?>
<style>
    /* Styling khusus Dropdown agar cocok di dark mode */
    select option { background-color: #1e293b; color: white; }
</style>
<body class="bg-slate-900">

    <?php include '../layouts/sidebar_admin.php'; ?>

    <main class="ml-64 p-8">
        <h1 class="text-3xl font-mono font-bold text-white mb-6">⚖️ Basis Pengetahuan (Rules)</h1>

        <?php if($success): ?><div class="mb-4 p-4 bg-green-500/20 text-green-200 border border-green-500/50 rounded-xl"><?= $success ?></div><?php endif; ?>
        <?php if($error): ?><div class="mb-4 p-4 bg-red-500/20 text-red-200 border border-red-500/50 rounded-xl"><?= $error ?></div><?php endif; ?>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <div class="lg:col-span-1">
                <div class="glass-card p-6 rounded-2xl sticky top-4">
                    <h3 class="text-xl font-bold text-white mb-4 border-b border-slate-700 pb-2">Buat Aturan Baru</h3>
                    <form method="POST">
                        <div class="mb-4">
                            <label class="block text-xs font-bold text-slate-400 mb-1">JIKA MINAT...</label>
                            <select name="minat_id" class="w-full px-4 py-2 rounded-lg input-modern cursor-pointer" required>
                                <option value="">-- Pilih Minat --</option>
                                <?php foreach($list_minat as $m): ?>
                                    <option value="<?= $m['id'] ?>">[<?= $m['kode_minat'] ?>] <?= $m['nama_minat'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="block text-xs font-bold text-slate-400 mb-1">MEMILIKI GEJALA...</label>
                            <select name="gejala_id" class="w-full px-4 py-2 rounded-lg input-modern cursor-pointer" required>
                                <option value="">-- Pilih Gejala --</option>
                                <?php foreach($list_gejala as $g): ?>
                                    <option value="<?= $g['id'] ?>">[<?= $g['kode_gejala'] ?>] <?= $g['nama_gejala'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="grid grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-400 mb-1">MB (Keyakinan)</label>
                                <input type="number" step="0.1" min="0" max="1" name="mb" class="w-full px-4 py-2 rounded-lg input-modern" placeholder="0.0 - 1.0" required>
                                <small class="text-slate-500 text-[10px]">Nilai 0 s/d 1</small>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-400 mb-1">MD (Keraguan)</label>
                                <input type="number" step="0.1" min="0" max="1" name="md" value="0" class="w-full px-4 py-2 rounded-lg input-modern" placeholder="0.0 - 1.0" required>
                                <small class="text-slate-500 text-[10px]">Default 0</small>
                            </div>
                        </div>

                        <button type="submit" name="simpan" class="w-full py-2 bg-gradient-to-r from-cyan-600 to-purple-600 text-white font-bold rounded-lg hover:scale-[1.02] transition">
                            🔗 Link Data
                        </button>
                    </form>
                </div>
            </div>

            <div class="lg:col-span-2">
                <div class="glass-card rounded-2xl overflow-hidden">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-800/50 text-slate-300 text-sm uppercase border-b border-slate-700">
                                <th class="p-4">Minat (H)</th>
                                <th class="p-4">Gejala (E)</th>
                                <th class="p-4 text-center">MB</th>
                                <th class="p-4 text-center">MD</th>
                                <th class="p-4 text-center text-cyan-400">CF</th>
                                <th class="p-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-slate-300 text-sm divide-y divide-slate-700/50">
                            <?php 
                            // Join 3 tabel: Rules -> Minat -> Gejala
                            $query = "SELECT r.id, r.mb, r.md, r.cf_pakar, m.nama_minat, m.kode_minat, g.nama_gejala, g.kode_gejala 
                                      FROM pakar_rules r
                                      JOIN pakar_minat m ON r.minat_id = m.id
                                      JOIN pakar_gejala g ON r.gejala_id = g.id
                                      ORDER BY m.kode_minat ASC, r.cf_pakar DESC";
                            $rules = $conn->query($query);
                            
                            while($row = $rules->fetch_assoc()): 
                            ?>
                            <tr class="hover:bg-slate-800/30 transition">
                                <td class="p-4 font-bold text-white">
                                    <span class="text-xs text-cyan-500 mr-1"><?= $row['kode_minat'] ?></span>
                                    <?= $row['nama_minat'] ?>
                                </td>
                                <td class="p-4">
                                    <span class="text-xs text-pink-500 mr-1"><?= $row['kode_gejala'] ?></span>
                                    <?= $row['nama_gejala'] ?>
                                </td>
                                <td class="p-4 text-center"><?= $row['mb'] ?></td>
                                <td class="p-4 text-center"><?= $row['md'] ?></td>
                                <td class="p-4 text-center font-bold text-cyan-400"><?= $row['cf_pakar'] ?></td>
                                <td class="p-4 text-center">
                                    <a href="?hapus=<?= $row['id'] ?>" class="text-red-400 hover:text-red-300">×</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                    
                    <?php if($rules->num_rows == 0): ?>
                        <div class="p-8 text-center text-slate-500">Belum ada aturan yang dibuat.</div>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </main>
</body>
</html>