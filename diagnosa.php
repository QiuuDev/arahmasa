<?php
require_once 'config/database.php';
require_once 'functions/auth.php';
checkLogin();

// Ambil semua gejala dari database
$gejala = $conn->query("SELECT * FROM pakar_gejala ORDER BY kode_gejala ASC");
?>

<!DOCTYPE html>
<html lang="id">
<?php include 'layouts/head.php'; ?>
<body class="bg-slate-900 text-white min-h-screen pb-20">

    <div class="fixed inset-0 z-0 bg-[url('https://images.unsplash.com/photo-1550751827-4bd374c3f58b?q=80&w=2070&auto=format&fit=crop')] bg-cover bg-center opacity-20"></div>

    <?php include 'layouts/navbar.php'; ?>

    <main class="relative z-10 max-w-4xl mx-auto px-6 mt-10">
        
        <div class="text-center mb-10">
            <h1 class="text-3xl md:text-4xl font-mono font-bold text-white mb-2">ANALISIS MINAT</h1>
            <p class="text-cyan-400">Jawablah pertanyaan berikut sesuai dengan kondisi diri Anda.</p>
        </div>

        <form action="hasil.php" method="POST" id="formDiagnosa">
            
            <div class="space-y-6">
                <?php while($row = $gejala->fetch_assoc()): ?>
                
                <div class="glass-card p-6 rounded-2xl border border-white/5 hover:border-pink-500/50 transition duration-300">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                        
                        <div class="flex-1">
                            <span class="text-xs font-bold text-pink-500 bg-pink-500/10 px-2 py-1 rounded mb-2 inline-block">
                                <?= $row['kode_gejala'] ?>
                            </span>
                            <p class="text-lg text-slate-200 font-medium">
                                <?= $row['nama_gejala'] ?>
                            </p>
                        </div>

                        <div class="flex-shrink-0">
                            <select name="kondisi[<?= $row['id'] ?>]" class="bg-slate-900 border border-slate-700 text-white text-sm rounded-lg focus:ring-cyan-500 focus:border-cyan-500 block w-full p-2.5 input-modern cursor-pointer">
                                <option value="0">Pilih Keyakinan...</option>
                                <option value="1.0">Sangat Yakin (100%)</option>
                                <option value="0.8">Yakin (80%)</option>
                                <option value="0.6">Cukup Yakin (60%)</option>
                                <option value="0.4">Sedikit Yakin (40%)</option>
                                <option value="0.2">Tidak Tahu (20%)</option>
                                <option value="0.0">Tidak (0%)</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <?php endwhile; ?>
            </div>

            <div class="fixed bottom-0 left-0 w-full bg-slate-900/80 backdrop-blur-lg border-t border-white/10 p-4 z-50">
                <div class="max-w-4xl mx-auto flex justify-between items-center">
                    <span class="text-slate-400 text-sm hidden md:block">Pastikan semua terjawab jujur.</span>
                    <button type="submit" name="proses" class="w-full md:w-auto px-8 py-3 bg-gradient-to-r from-cyan-500 to-blue-600 hover:from-cyan-400 hover:to-blue-500 text-white font-bold rounded-xl shadow-lg transition transform hover:scale-105">
                        🔍 PROSES ANALISIS
                    </button>
                </div>
            </div>

        </form>
    </main>

</body>
</html>