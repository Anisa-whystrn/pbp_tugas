<?php
// tugas5.php - Menampilkan data via web dengan HTML + CSS
// Jalankan dengan: php -S localhost:8080

// Koneksi database (opsional, bisa dikomentari jika belum siap)
$host = 'localhost';
$db   = 'uho_pbplatform';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$users = [];
try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=$charset", $user, $pass);
    $stmt = $pdo->query("SELECT id, username, email, status, created_at FROM user LIMIT 10");
    $users = $stmt->fetchAll();
} catch (PDOException $e) {
    // Jika DB belum siap, tetap tampilkan halaman
    $dbError = "⚠️ Database belum terhubung: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tugas 5 - Pemrograman Berbasis Platform</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
            color: #333;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            overflow: hidden;
        }
        header {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        header h1 { font-size: 1.8rem; margin-bottom: 8px; }
        header p { opacity: 0.9; font-size: 0.95rem; }
        
        .content { padding: 25px; }
        
        .card {
            background: #f8f9fa;
            border-left: 4px solid #667eea;
            padding: 15px 20px;
            margin: 15px 0;
            border-radius: 0 8px 8px 0;
        }
        
        .section-title {
            color: #667eea;
            margin: 25px 0 15px;
            padding-bottom: 8px;
            border-bottom: 2px solid #eee;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        th {
            background: #667eea;
            color: white;
            font-weight: 600;
        }
        tr:hover { background: #f8f9ff; }
        
        .status {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
        }
        .status-active { background: #d4edda; color: #155724; }
        .status-inactive { background: #f8d7da; color: #721c24; }
        
        .footer {
            text-align: center;
            padding: 20px;
            background: #f8f9fa;
            color: #666;
            font-size: 0.9rem;
        }
        
        .btn {
            display: inline-block;
            background: #667eea;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            margin: 5px;
            transition: transform 0.2s;
        }
        .btn:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(102,126,234,0.4); }
        
        @media (max-width: 600px) {
            table { font-size: 0.9rem; }
            th, td { padding: 8px 10px; }
            header h1 { font-size: 1.4rem; }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>🎓 Tugas 5 - Pemrograman Berbasis Platform</h1>
            <p>Universitas Halu Oleo | PHP + MySQL + HTML + CSS</p>
        </header>
        
        <div class="content">
            <!-- Info Tugas -->
            <div class="card">
                <strong>📋 Deskripsi Tugas:</strong><br>
                Menjalankan script PHP di localhost dengan tampilan web yang interaktif menggunakan HTML dan CSS.
            </div>
            
            <!-- Fitur Array (Tugas 3) -->
            <h3 class="section-title">🔢 Demonstrasi Fungsi Array</h3>
            <?php
            $skills = ['PHP', 'MySQL', 'Laravel', 'Git'];
            echo "<div class='card'>";
            echo "<strong>Array Awal:</strong> " . implode(', ', $skills) . "<br>";
            sort($skills);
            echo "<strong>Setelah sort():</strong> " . implode(', ', $skills) . "<br>";
            echo "<strong>Jumlah elemen:</strong> " . count($skills) . " | ";
            echo "is_array: " . (is_array($skills) ? '✅' : '❌') . " | ";
            echo "is_countable: " . (is_countable($skills) ? '✅' : '❌') . "</div>";
            ?>
            
            <!-- Data User dari Database -->
            <h3 class="section-title">👥 Data User dari Database</h3>
            
            <?php if (!empty($dbError)): ?>
                <div class="card" style="border-left-color: #ffc107;">
                    <?= $dbError ?><br><br>
                    <small>Tips: Pastikan database 'uho_pbplatform' sudah dibuat dan tabel 'user' tersedia.</small>
                </div>
            <?php elseif (empty($users)): ?>
                <div class="card">⚠️ Tidak ada data user ditemukan di database.</div>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th>Created</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $u): ?>
                        <tr>
                            <td><?= htmlspecialchars($u['id']) ?></td>
                            <td><?= htmlspecialchars($u['username']) ?></td>
                            <td><?= htmlspecialchars($u['email']) ?></td>
                            <td>
                                <span class="status <?= $u['status'] == 20 ? 'status-active' : 'status-inactive' ?>">
                                    <?= $u['status'] == 20 ? 'Aktif' : 'Nonaktif' ?>
                                </span>
                            </td>
                            <td><?= date('d M Y', $u['created_at']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
            
            <!-- Tombol Aksi -->
            <div style="text-align: center; margin: 25px 0;">
                <a href="tugas3.php" class="btn">🔙 Kembali ke Tugas 3</a>
                <a href="database/cli_show_user.php" class="btn" style="background:#28a745;">👁️ Lihat Semua User (CLI)</a>
            </div>
        </div>
        
        <div class="footer">
            <p>🔧 Dibuat untuk Mata Kuliah Pemrograman Berbasis Platform<br>
            <small>© <?= date('Y') ?> - Universitas Halu Oleo</small></p>
        </div>
    </div>
</body>
</html>