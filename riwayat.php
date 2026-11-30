<?php
require_once 'config/database.php';
require_once 'functions/auth.php';
checkLogin();

// Ambil riwayat diagnosa user yang sedang login
$user_id = $_SESSION['user_id'];
$query = "SELECT h.*, m.nama_minat, m.kode_minat 
          FROM hasil_diagnosa h
          JOIN pakar_minat m ON h.kode_minat_hasil = m.kode_minat
          WHERE h.user_id = '$user_id' 
          ORDER BY h.tanggal DESC";
$riwayat = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="id">
<?php include 'layouts/head.php'; ?>
<body class="bg-slate-900 text-white flex flex-col min-h-screen selection:bg-cyan-500 selection:text-white">

    <div class="fixed inset-0 z-0 bg-[url('https://images.unsplash.com/photo-1451187580459-43490279c0fa?q=80&w=2072&auto=format&fit=crop')] bg-cover bg-center opacity-20"></div>

    <div class="fixed top-20 left-0 w-[500px] h-[500px] bg-cyan-600/20 rounded-full blur-[120px] opacity-30 animate-pulse-slow pointer-events-none"></div>

    <?php include 'layouts/navbar.php'; ?>

    <main class="relative z-10 max-w-6xl mx-auto px-6 w-full flex-grow pt-10 pb-20">
        
        <div class="flex flex-col md:flex-row items-end justify-between mb-8 gap-4">
            <div>
                <h1 class="text-3xl font-mono font-bold text-white flex items-center gap-3">
                    <span class="text-cyan-400">📂</span> RIWAYAT DIAGNOSA
                </h1>
                <p class="text-slate-400 text-sm mt-2 font-light">
                    Jejak digital analisis minat & bakat yang pernah Anda lakukan.
                </p>
            </div>
            <a href="diagnosa.php" class="px-6 py-3 bg-gradient-to-r from-pink-600 to-purple-600 hover:from-pink-500 hover:to-purple-500 rounded-xl text-white text-sm font-bold font-mono transition shadow-[0_0_20px_rgba(236,72,153,0.4)] flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                DIAGNOSA BARU
            </a>
        </div>

        <div class="glass-card rounded-2xl overflow-hidden border border-white/10 shadow-2xl relative">
            <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-cyan-500 via-purple-500 to-pink-500 opacity-70"></div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-950/50 text-slate-400 text-xs font-mono uppercase tracking-wider border-b border-white/10">
                            <th class="p-6">No</th>
                            <th class="p-6">Waktu Analisis</th>
                            <th class="p-6">Hasil Minat Dominan</th>
                            <th class="p-6 text-center">Akurasi (CF)</th>
                            <th class="p-6 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5 text-sm">
                        <?php 
                        $no = 1;
                        while($row = $riwayat->fetch_assoc()): 
                            // Format Tanggal
                            $tanggal = date('d M Y', strtotime($row['tanggal']));
                            $jam     = date('H:i', strtotime($row['tanggal']));
                            $persen  = number_format($row['cf_max'] * 100, 2);
                            
                            // Warna Badge Berdasarkan Persentase
                            $badge_color = $persen >= 80 ? 'text-green-400 border-green-500/30 bg-green-500/10' : ($persen >= 60 ? 'text-cyan-400 border-cyan-500/30 bg-cyan-500/10' : 'text-yellow-400 border-yellow-500/30 bg-yellow-500/10');
                        ?>
                        <tr class="hover:bg-white/5 transition duration-200 group">
                            <td class="p-6 text-slate-500 font-mono">#<?= $no++ ?></td>
                            
                            <td class="p-6">
                                <div class="font-bold text-white"><?= $tanggal ?></div>
                                <div class="text-xs text-slate-500 font-mono mt-1"><?= $jam ?> WIB</div>
                            </td>
                            
                            <td class="p-6">
                                <span class="text-lg font-bold text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-purple-400">
                                    <?= $row['nama_minat'] ?>
                                </span>
                                <div class="flex items-center gap-2 mt-1">
                                    <span class="text-[10px] px-2 py-0.5 rounded bg-slate-800 text-slate-400 font-mono border border-white/5">
                                        CODE: <?= $row['kode_minat'] ?>
                                    </span>
                                </div>
                            </td>
                            
                            <td class="p-6 text-center">
                                <div class="inline-block px-3 py-1 rounded-full border <?= $badge_color ?> font-mono font-bold text-xs">
                                    <?= $persen ?>%
                                </div>
                            </td>
                            
                            <td class="p-6 text-center">
                                <a href="hasil.php?id=<?= $row['id'] ?>" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-slate-800 hover:bg-cyan-600 text-cyan-400 hover:text-white border border-cyan-500/30 hover:border-cyan-500 transition-all font-bold text-xs uppercase tracking-wide group-hover:shadow-[0_0_15px_rgba(6,182,212,0.4)]">
                                    <span>Review</span>
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>

                        <?php if($riwayat->num_rows == 0): ?>
                        <tr>
                            <td colspan="5" class="p-16 text-center">
                                <div class="w-20 h-20 bg-slate-800 rounded-full flex items-center justify-center mx-auto mb-4 text-4xl grayscale opacity-50">📂</div>
                                <p class="text-slate-400 text-lg mb-2">Belum ada data riwayat.</p>
                                <p class="text-slate-600 text-sm mb-6">Mulai diagnosa pertama Anda untuk melihat hasil analisis di sini.</p>
                                <a href="diagnosa.php" class="text-pink-500 hover:text-pink-400 font-bold hover:underline">Mulai Diagnosa &rarr;</a>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <div class="px-6 py-4 bg-black/20 border-t border-white/5 flex justify-between items-center text-[10px] text-slate-500 font-mono">
                <span>TOTAL RECORDS: <?= $riwayat->num_rows ?></span>
                <span>SECURE ARCHIVE STORAGE</span>
            </div>
        </div>

    </main>

    <?php include 'layouts/footer.php'; ?>

</body>
</html>