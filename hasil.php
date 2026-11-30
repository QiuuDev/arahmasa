<?php
require_once 'config/database.php';
require_once 'functions/auth.php';
checkLogin();

// --- LOGIKA DUAL MODE: HITUNG BARU (POST) ATAU LIHAT RIWAYAT (GET) ---

$data_hasil = null;
$gejala_terpilih_db = [];

// MODE 1: JIKA DARI TOMBOL "LIHAT DETAIL" DI RIWAYAT (GET)
if (isset($_GET['id'])) {
    $id_diagnosa = $_GET['id'];
    $user_id = $_SESSION['user_id'];
    
    // Ambil Header Diagnosa
    $stmt = $conn->prepare("SELECT h.*, m.nama_minat, m.kode_minat, m.keterangan 
                            FROM hasil_diagnosa h 
                            JOIN pakar_minat m ON h.kode_minat_hasil = m.kode_minat 
                            WHERE h.id = ? AND h.user_id = ?");
    $stmt->bind_param("ii", $id_diagnosa, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        
        // Format Data agar sama strukturnya dengan hasil perhitungan baru
        $data_hasil = [
            'nama_minat' => $row['nama_minat'],
            'kode_minat' => $row['kode_minat'],
            'persentase' => number_format($row['cf_max'] * 100, 2),
            'deskripsi'  => $row['keterangan'],
            'tanggal'    => $row['tanggal']
        ];

        // Ambil Detail Gejala
        $stmt_detail = $conn->prepare("SELECT g.nama_gejala, g.kode_gejala, d.bobot_user 
                                       FROM detail_diagnosa d
                                       JOIN pakar_gejala g ON d.gejala_id = g.id
                                       WHERE d.diagnosa_id = ?");
        $stmt_detail->bind_param("i", $id_diagnosa);
        $stmt_detail->execute();
        $res_detail = $stmt_detail->get_result();
        while($d = $res_detail->fetch_assoc()){
            $gejala_terpilih_db[] = $d;
        }
    } else {
        echo "<script>alert('Data tidak ditemukan!'); window.location='riwayat.php';</script>";
        exit();
    }
}

// MODE 2: JIKA DARI FORM DIAGNOSA BARU (POST)
else if (isset($_POST['proses'])) {
    // ... (Logika Perhitungan CF Sama Seperti Sebelumnya) ...
    $input_user = $_POST['kondisi'];
    $gejala_terpilih = [];
    foreach ($input_user as $id_gejala => $cf_user) {
        if ($cf_user > 0) {
            $gejala_terpilih[$id_gejala] = floatval($cf_user);
        }
    }

    if (empty($gejala_terpilih)) {
        echo "<script>alert('Pilih minimal satu gejala!'); window.location='diagnosa.php';</script>";
        exit();
    }

    // -- CORE ALGORITMA CF --
    $hasil_minat = [];
    $daftar_minat = $conn->query("SELECT * FROM pakar_minat");
    
    while ($minat = $daftar_minat->fetch_assoc()) {
        $id_minat = $minat['id'];
        $cf_old = 0;
        $ids_gejala_str = implode(',', array_keys($gejala_terpilih));
        
        if($ids_gejala_str != ""){
            $query_rules = "SELECT * FROM pakar_rules WHERE minat_id = $id_minat AND gejala_id IN ($ids_gejala_str)";
            $rules = $conn->query($query_rules);
            
            while ($rule = $rules->fetch_assoc()) {
                $cf_he = $rule['cf_pakar'] * $gejala_terpilih[$rule['gejala_id']];
                if ($cf_old == 0) $cf_old = $cf_he;
                else $cf_old = $cf_old + ($cf_he * (1 - $cf_old));
            }
        }
        
        $hasil_minat[] = [
            'kode_minat' => $minat['kode_minat'],
            'nama_minat' => $minat['nama_minat'],
            'deskripsi' => $minat['keterangan'],
            'nilai_cf' => $cf_old,
            'persentase' => number_format($cf_old * 100, 2)
        ];
    }

    // Urutkan
    usort($hasil_minat, function($a, $b) { return $b['nilai_cf'] <=> $a['nilai_cf']; });
    $minat_tertinggi = $hasil_minat[0];

    // Simpan ke DB
    if ($minat_tertinggi['nilai_cf'] > 0) {
        $user_id = $_SESSION['user_id'];
        $json_data = json_encode($hasil_minat);
        $stmt = $conn->prepare("INSERT INTO hasil_diagnosa (user_id, hasil_data, kode_minat_hasil, cf_max) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("issd", $user_id, $json_data, $minat_tertinggi['kode_minat'], $minat_tertinggi['nilai_cf']);
        $stmt->execute();
        $diagnosa_id = $conn->insert_id;

        foreach ($gejala_terpilih as $gid => $val) {
            $conn->query("INSERT INTO detail_diagnosa (diagnosa_id, gejala_id, bobot_user) VALUES ($diagnosa_id, $gid, $val)");
        }
        
        // Siapkan variabel untuk ditampilkan
        $data_hasil = $minat_tertinggi;
        $data_hasil['tanggal'] = date('Y-m-d H:i:s');

        // Ambil nama gejala untuk tampilan
        $ids_str = implode(',', array_keys($gejala_terpilih));
        $q_gejala = $conn->query("SELECT * FROM pakar_gejala WHERE id IN ($ids_str)");
        while($g = $q_gejala->fetch_assoc()){
            $gejala_terpilih_db[] = [
                'kode_gejala' => $g['kode_gejala'],
                'nama_gejala' => $g['nama_gejala'],
                'bobot_user'  => $gejala_terpilih[$g['id']]
            ];
        }
    }
} else {
    // Jika akses langsung tanpa post/get
    header("Location: diagnosa.php");
    exit();
}

// --- HELPER: REKOMENDASI JURUSAN BERDASARKAN KODE ---
function getRecommendations($kode) {
    switch($kode) {
        case 'M01': // MIPA
            return [
                ['icon' => '🧬', 'jurusan' => 'Kedokteran & Farmasi', 'desc' => 'Analisis kesehatan & obat-obatan'],
                ['icon' => '💻', 'jurusan' => 'Teknik Informatika', 'desc' => 'Logika pemrograman & sistem'],
                ['icon' => '🏗️', 'jurusan' => 'Teknik Sipil/Arsitektur', 'desc' => 'Fisika bangunan & desain struktur'],
                ['icon' => '📊', 'jurusan' => 'Statistika & Sains Data', 'desc' => 'Pengolahan data numerik']
            ];
        case 'M02': // IPS
            return [
                ['icon' => '⚖️', 'jurusan' => 'Hukum', 'desc' => 'Analisis aturan & pembelaan'],
                ['icon' => '🧠', 'jurusan' => 'Psikologi', 'desc' => 'Memahami perilaku manusia'],
                ['icon' => '💼', 'jurusan' => 'Manajemen & Bisnis', 'desc' => 'Pengelolaan organisasi & ekonomi'],
                ['icon' => '🗣️', 'jurusan' => 'Hubungan Internasional', 'desc' => 'Diplomasi & politik global']
            ];
        case 'M03': // BAHASA
            return [
                ['icon' => '🎨', 'jurusan' => 'Desain Komunikasi Visual', 'desc' => 'Kreativitas visual & media'],
                ['icon' => '📚', 'jurusan' => 'Sastra (Inggris/Jepang/dll)', 'desc' => 'Pendalaman bahasa & budaya'],
                ['icon' => '🎬', 'jurusan' => 'Perfilman & Seni', 'desc' => 'Ekspresi seni pertunjukan'],
                ['icon' => '📰', 'jurusan' => 'Jurnalistik/Komunikasi', 'desc' => 'Media massa & penyiaran']
            ];
        default: return [];
    }
}

$rekomendasi = getRecommendations($data_hasil['kode_minat']);
?>

<!DOCTYPE html>
<html lang="id">
<?php include 'layouts/head.php'; ?>

<style>
    @media print {
        body { background: white !important; color: black !important; }
        .no-print, nav, footer, .background-layer { display: none !important; }
        .print-only { display: block !important; }
        .glass-card { 
            background: none !important; 
            border: 1px solid #ccc !important; 
            box-shadow: none !important;
            color: black !important;
        }
        .text-transparent { color: black !important; background: none !important; -webkit-text-fill-color: black !important; }
        .text-white { color: black !important; }
        .text-slate-300, .text-slate-400 { color: #333 !important; }
    }
    .print-only { display: none; }
</style>

<body class="bg-slate-900 text-white selection:bg-pink-500 selection:text-white">

    <div class="fixed inset-0 z-0 background-layer">
        <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1515630278258-407f66498911?q=80&w=2069&auto=format&fit=crop')] bg-cover opacity-3"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-900/90 to-slate-900/80"></div>
        <div class="fixed top-0 left-0 w-[500px] h-[500px] bg-cyan-600/20 rounded-full blur-[150px] opacity-40"></div>
        <div class="fixed bottom-0 right-0 w-[500px] h-[500px] bg-pink-600/20 rounded-full blur-[150px] opacity-40"></div>
    </div>

    <?php include 'layouts/navbar.php'; ?>

    <main class="relative z-10 max-w-6xl mx-auto px-6 pt-10 pb-20">
        
        <div class="print-only mb-8 border-b-2 border-black pb-4">
            <h1 class="text-3xl font-bold uppercase">Laporan Analisis Minat Bakat</h1>
            <p>Sistem Pakar ArahMasa - Generated on <?= date('d F Y') ?></p>
            <p>Siswa: <strong><?= $_SESSION['nama'] ?></strong></p>
        </div>

        <div class="text-center mb-10 no-print">
            <div class="inline-flex items-center gap-2 px-4 py-1 rounded-full border border-green-500/30 bg-green-500/10 mb-4">
                <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                <span class="text-green-400 text-xs font-mono font-bold tracking-widest">ANALYSIS COMPLETE</span>
            </div>
            <h1 class="text-3xl md:text-4xl font-bold text-white">Hasil Diagnosa ArahMasa</h1>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <div class="lg:col-span-2 space-y-6">
                
                <div class="glass-card rounded-3xl p-1 bg-gradient-to-br from-cyan-500 via-white/20 to-pink-500 relative overflow-hidden group">
                    <div class="absolute inset-0 bg-slate-900/90 m-[1px] rounded-[22px]"></div>
                    
                    <div class="relative p-8 md:p-10 text-center z-10">
                        <p class="text-slate-400 text-xs font-mono uppercase tracking-[0.2em] mb-4">Minat Dominan Anda</p>
                        
                        <h2 class="text-4xl md:text-5xl font-bold font-mono text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 via-white to-pink-500 mb-6 drop-shadow-[0_0_15px_rgba(236,72,153,0.5)]">
                            <?= $data_hasil['nama_minat'] ?>
                        </h2>

                        <div class="relative w-40 h-40 mx-auto mb-6 flex items-center justify-center">
                            <svg class="w-full h-full transform -rotate-90">
                                <circle cx="80" cy="80" r="70" stroke="currentColor" stroke-width="10" fill="transparent" class="text-slate-800" />
                                <circle cx="80" cy="80" r="70" stroke="currentColor" stroke-width="10" fill="transparent" 
                                        class="text-cyan-500 drop-shadow-[0_0_10px_rgba(6,182,212,0.8)]" 
                                        stroke-dasharray="440" 
                                        stroke-dashoffset="<?= 440 - (440 * $data_hasil['persentase'] / 100) ?>" 
                                        stroke-linecap="round" />
                            </svg>
                            <div class="absolute inset-0 flex flex-col items-center justify-center">
                                <span class="text-3xl font-bold text-white"><?= intval($data_hasil['persentase']) ?>%</span>
                                <span class="text-[10px] text-slate-400 font-mono">CONFIDENCE</span>
                            </div>
                        </div>

                        <div class="text-left bg-white/5 rounded-xl p-6 border border-white/10">
                            <h3 class="text-lg font-bold text-pink-400 mb-2 flex items-center gap-2">
                                <span>🧠</span> Profil Kepribadian
                            </h3>
                            <p class="text-slate-300 leading-relaxed text-sm">
                                <?= nl2br($data_hasil['deskripsi']) ?>
                            </p>
                        </div>
                    </div>
                </div>

                <div class="glass-card rounded-2xl p-6 border border-white/10">
                    <h3 class="text-lg font-bold text-white mb-4 border-b border-white/10 pb-2">🧩 Gejala Teridentifikasi</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="text-slate-500 font-mono text-xs uppercase">
                                <tr>
                                    <th class="pb-3">Kode</th>
                                    <th class="pb-3">Indikator / Jawaban</th>
                                    <th class="pb-3 text-right">Nilai User</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/5">
                                <?php foreach($gejala_terpilih_db as $g): ?>
                                <tr>
                                    <td class="py-3 text-cyan-500 font-mono font-bold"><?= $g['kode_gejala'] ?></td>
                                    <td class="py-3 text-slate-300"><?= $g['nama_gejala'] ?></td>
                                    <td class="py-3 text-right font-bold text-pink-400"><?= $g['bobot_user'] ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-1 space-y-6">
                
                <div class="glass-card rounded-2xl p-6 border border-cyan-500/30 shadow-[0_0_30px_rgba(6,182,212,0.1)]">
                    <h3 class="text-lg font-bold text-white mb-6 flex items-center gap-2">
                        <span class="text-2xl">🎓</span> Rekomendasi Jurusan
                    </h3>
                    
                    <div class="space-y-4">
                        <?php foreach($rekomendasi as $rek): ?>
                        <div class="group p-4 bg-slate-800/50 hover:bg-cyan-900/20 rounded-xl border border-white/5 hover:border-cyan-500/50 transition duration-300">
                            <div class="flex items-start gap-3">
                                <div class="w-10 h-10 rounded-lg bg-slate-900 flex items-center justify-center text-xl shadow-inner border border-white/5">
                                    <?= $rek['icon'] ?>
                                </div>
                                <div>
                                    <h4 class="text-cyan-300 font-bold text-sm group-hover:text-cyan-200 transition"><?= $rek['jurusan'] ?></h4>
                                    <p class="text-slate-400 text-xs mt-1"><?= $rek['desc'] ?></p>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="mt-6 p-4 bg-pink-500/10 rounded-xl border border-pink-500/20">
                        <p class="text-[10px] text-pink-300 text-center leading-relaxed">
                            *Rekomendasi ini disusun berdasarkan analisis pola minat & bakat yang cocok dengan karakteristik jurusan tersebut.
                        </p>
                    </div>
                </div>

                <div class="glass-card p-6 rounded-2xl no-print">
                    <h3 class="text-sm font-bold text-slate-400 uppercase tracking-widest mb-4">Actions</h3>
                    <button onclick="window.print()" class="w-full mb-3 py-3 bg-white text-slate-900 font-bold rounded-xl hover:bg-slate-200 transition flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                        Simpan PDF / Cetak
                    </button>
                    
                    <div class="grid grid-cols-2 gap-3">
                        <a href="diagnosa.php" class="py-3 text-center border border-white/10 rounded-xl hover:bg-white/5 text-slate-300 text-sm font-bold transition">
                            ↻ Tes Ulang
                        </a>
                        <a href="riwayat.php" class="py-3 text-center bg-slate-800 rounded-xl hover:bg-slate-700 text-white text-sm font-bold transition">
                            📂 Riwayat
                        </a>
                    </div>
                </div>

            </div>

        </div>

    </main>

    <?php include 'layouts/footer.php'; ?>

</body>
</html>