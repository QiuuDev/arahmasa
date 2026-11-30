<?php
require_once '../config/database.php';
require_once '../functions/auth.php';
checkAdmin();

// Hitung Statistik
$count_siswa = $conn->query("SELECT count(*) as total FROM users WHERE role='siswa'")->fetch_assoc()['total'];
$count_minat = $conn->query("SELECT count(*) as total FROM pakar_minat")->fetch_assoc()['total'];
$count_gejala = $conn->query("SELECT count(*) as total FROM pakar_gejala")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="id">
<?php include '../layouts/head.php'; ?>

<style>
    .cyber-grid {
        background-size: 40px 40px;
        background-image: 
            linear-gradient(to right, rgba(255, 255, 255, 0.03) 1px, transparent 1px),
            linear-gradient(to bottom, rgba(255, 255, 255, 0.03) 1px, transparent 1px);
        mask-image: linear-gradient(to bottom, black 40%, transparent 100%);
        animation: gridMove 20s linear infinite;
    }
    @keyframes gridMove {
        0% { background-position: 0 0; }
        100% { background-position: 40px 40px; }
    }
    .blob {
        position: absolute;
        border-radius: 50%;
        filter: blur(80px);
        opacity: 0.4;
        animation: float 10s infinite ease-in-out;
    }
    .blob-1 { top: -10%; left: -10%; width: 500px; height: 500px; background: #0891b2; animation-delay: 0s; }
    .blob-2 { bottom: -10%; right: -10%; width: 500px; height: 500px; background: #9333ea; animation-delay: 2s; }
    .blob-3 { top: 40%; left: 40%; width: 300px; height: 300px; background: #ec4899; animation-delay: 4s; }
    @keyframes float {
        0% { transform: translate(0px, 0px) scale(1); }
        33% { transform: translate(30px, -50px) scale(1.1); }
        66% { transform: translate(-20px, 20px) scale(0.9); }
        100% { transform: translate(0px, 0px) scale(1); }
    }
</style>

<body class="bg-slate-950 text-white selection:bg-cyan-500 selection:text-white overflow-hidden">

    <div class="fixed inset-0 z-0 bg-slate-950">
        <div class="absolute inset-0 cyber-grid z-0"></div>
        <div class="blob blob-1 z-0"></div>
        <div class="blob blob-2 z-0"></div>
        <div class="blob blob-3 z-0"></div>
        <div class="absolute inset-0 opacity-[0.03] z-10 pointer-events-none" style="background-image: url('data:image/svg+xml,%3Csvg viewBox=%220 0 200 200%22 xmlns=%22http://www.w3.org/2000/svg%22%3E%3Cfilter id=%22noise%22%3E%3CfeTurbulence type=%22fractalNoise%22 baseFrequency=%220.65%22 numOctaves=%223%22 stitchTiles=%22stitch%22/%3E%3C/filter%3E%3Crect width=%22100%25%22 height=%22100%25%22 filter=%22url(%23noise)%22 opacity=%221%22/%3E%3C/svg%3E');"></div>
    </div>

    <?php include '../layouts/sidebar_admin.php'; ?>

    <main class="relative z-10 ml-64 p-8 h-screen overflow-y-auto">
        
        <div class="mb-8 flex justify-between items-end border-b border-white/10 pb-4 backdrop-blur-sm">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <span class="relative flex h-2 w-2">
                      <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-cyan-400 opacity-75"></span>
                      <span class="relative inline-flex rounded-full h-2 w-2 bg-cyan-500"></span>
                    </span>
                    <p class="text-cyan-400 font-mono text-xs tracking-widest uppercase">Command Center</p>
                </div>
                <h1 class="text-3xl font-bold text-white">Dashboard Overview</h1>
            </div>
            <div class="text-right hidden md:block">
                <p class="text-slate-400 text-sm font-mono"><?= date('l, d F Y') ?></p>
                <div class="flex items-center justify-end gap-2 text-xs text-slate-500 mt-1">
                    <span>SYS: V.1.0</span>
                    <span class="text-emerald-500">● STABLE</span>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="group relative p-1 rounded-2xl bg-gradient-to-br from-white/10 to-transparent hover:from-cyan-500/50 transition duration-500">
                <div class="relative bg-slate-900/60 backdrop-blur-xl rounded-xl p-6 h-full overflow-hidden border border-white/5">
                    <h3 class="text-cyan-200 text-xs font-mono font-bold uppercase tracking-wider mb-2">Total Siswa</h3>
                    <p class="text-5xl font-mono font-bold text-white drop-shadow-[0_0_15px_rgba(6,182,212,0.5)]"><?= $count_siswa ?></p>
                    <div class="mt-6 h-1 w-full bg-slate-700/50 rounded-full overflow-hidden">
                        <div class="h-full bg-cyan-500 w-[70%] shadow-[0_0_10px_#06b6d4]"></div>
                    </div>
                </div>
            </div>

            <div class="group relative p-1 rounded-2xl bg-gradient-to-br from-white/10 to-transparent hover:from-purple-500/50 transition duration-500">
                <div class="relative bg-slate-900/60 backdrop-blur-xl rounded-xl p-6 h-full overflow-hidden border border-white/5">
                    <h3 class="text-purple-200 text-xs font-mono font-bold uppercase tracking-wider mb-2">Database Minat</h3>
                    <p class="text-5xl font-mono font-bold text-white drop-shadow-[0_0_15px_rgba(168,85,247,0.5)]"><?= $count_minat ?></p>
                    <div class="mt-6 h-1 w-full bg-slate-700/50 rounded-full overflow-hidden">
                        <div class="h-full bg-purple-500 w-[50%] shadow-[0_0_10px_#a855f7]"></div>
                    </div>
                </div>
            </div>

            <div class="group relative p-1 rounded-2xl bg-gradient-to-br from-white/10 to-transparent hover:from-pink-500/50 transition duration-500">
                <div class="relative bg-slate-900/60 backdrop-blur-xl rounded-xl p-6 h-full overflow-hidden border border-white/5">
                    <h3 class="text-pink-200 text-xs font-mono font-bold uppercase tracking-wider mb-2">Parameter Gejala</h3>
                    <p class="text-5xl font-mono font-bold text-white drop-shadow-[0_0_15px_rgba(236,72,153,0.5)]"><?= $count_gejala ?></p>
                    <div class="mt-6 h-1 w-full bg-slate-700/50 rounded-full overflow-hidden">
                        <div class="h-full bg-pink-500 w-[80%] shadow-[0_0_10px_#ec4899]"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="relative rounded-2xl border border-white/10 bg-slate-900/40 backdrop-blur-md overflow-hidden">
            <div class="px-8 py-6 border-b border-white/5 flex items-center gap-3">
                <span class="text-2xl">📋</span>
                <div>
                    <h3 class="text-lg font-bold text-white">System Initialization Guide</h3>
                    <p class="text-slate-400 text-xs">Ikuti langkah berikut secara berurutan untuk membangun logika sistem pakar.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 divide-y lg:divide-y-0 lg:divide-x divide-white/10">
                
                <div class="p-6 hover:bg-white/5 transition group relative">
                    <div class="absolute top-4 right-4 text-slate-700 font-mono text-4xl font-bold opacity-20 group-hover:text-cyan-500 transition">01</div>
                    <div class="w-10 h-10 rounded-lg bg-cyan-500/20 flex items-center justify-center text-cyan-400 mb-4 border border-cyan-500/30">
                        🎯
                    </div>
                    <h4 class="text-cyan-200 font-bold mb-2">Input Data Minat</h4>
                    <p class="text-slate-400 text-xs leading-relaxed">
                        Definisikan semua kemungkinan <b>Jurusan</b> atau <b>Karir</b> yang menjadi target diagnosa. Berikan kode (P01) dan deskripsi lengkap.
                    </p>
                </div>

                <div class="p-6 hover:bg-white/5 transition group relative">
                    <div class="absolute top-4 right-4 text-slate-700 font-mono text-4xl font-bold opacity-20 group-hover:text-pink-500 transition">02</div>
                    <div class="w-10 h-10 rounded-lg bg-pink-500/20 flex items-center justify-center text-pink-400 mb-4 border border-pink-500/30">
                        🧩
                    </div>
                    <h4 class="text-pink-200 font-bold mb-2">Input Data Gejala</h4>
                    <p class="text-slate-400 text-xs leading-relaxed">
                        Masukkan daftar <b>Pertanyaan</b> atau indikator kepribadian. Gunakan kalimat yang mudah dipahami siswa (Misal: "Suka berhitung").
                    </p>
                </div>

                <div class="p-6 hover:bg-white/5 transition group relative">
                    <div class="absolute top-4 right-4 text-slate-700 font-mono text-4xl font-bold opacity-20 group-hover:text-purple-500 transition">03</div>
                    <div class="w-10 h-10 rounded-lg bg-purple-500/20 flex items-center justify-center text-purple-400 mb-4 border border-purple-500/30">
                        ⚖️
                    </div>
                    <h4 class="text-purple-200 font-bold mb-2">Set Rules & Bobot</h4>
                    <p class="text-slate-400 text-xs leading-relaxed">
                        Hubungkan <b>Minat</b> dan <b>Gejala</b>. Tentukan nilai <b>MB</b> (Kepercayaan) antara 0.0 - 1.0 untuk setiap aturan.
                    </p>
                </div>

                <div class="p-6 hover:bg-white/5 transition group relative">
                    <div class="absolute top-4 right-4 text-slate-700 font-mono text-4xl font-bold opacity-20 group-hover:text-emerald-500 transition">04</div>
                    <div class="w-10 h-10 rounded-lg bg-emerald-500/20 flex items-center justify-center text-emerald-400 mb-4 border border-emerald-500/30">
                        🚀
                    </div>
                    <h4 class="text-emerald-200 font-bold mb-2">Validasi & Rilis</h4>
                    <p class="text-slate-400 text-xs leading-relaxed">
                        Lakukan uji coba diagnosa dengan akun siswa dummy. Pastikan hasil perhitungan Certainty Factor sudah akurat.
                    </p>
                </div>

            </div>
            
            <div class="px-8 py-4 bg-black/20 border-t border-white/5 text-[10px] text-slate-500 font-mono flex justify-between">
                <span>WORKFLOW STATUS: ACTIVE</span>
                <span>AUTO-CALCULATION ENABLED</span>
            </div>
        </div>

    </main>

</body>
</html>