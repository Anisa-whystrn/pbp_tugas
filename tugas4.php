<?php
/**
 * TUGAS 4 - Operasi Database User
 * Menampilkan menu untuk Create, Read, Update, Delete
 * 
 * Cara menjalankan: php tugas4.php
 */

echo "\n";
echo "╔════════════════════════════════════════╗\n";
echo "║     TUGAS 4 - DATABASE OPERATIONS      ║\n";
echo "║        Pemrograman Berbasis Platform   ║\n";
echo "╚════════════════════════════════════════╝\n";
echo "\n";

// ==========================
// KONFIGURASI DATABASE
// ==========================
$host = 'localhost';
$db   = 'uho_pbplatform';  // Sesuaikan dengan nama database kamu
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

// Koneksi Database
try {
    $pdo = new PDO($dsn, $user, $pass, $options);
    echo "✅ Berhasil terhubung ke database '$db'\n";
} catch (PDOException $e) {
    die("❌ Koneksi database gagal: " . $e->getMessage() . "\n");
}

echo "\n";

// ==========================
// FUNGSI-FUNGSI CRUD
// ==========================

/**
 * 1. CREATE - Menambah user baru
 */
function createUser($pdo) {
    echo "\n--- TAMBAH USER BARU ---\n";
    
    $username = trim(readline("Username: "));
    $email = trim(readline("Email: "));
    
    if (empty($username) || empty($email)) {
        echo "❌ Username dan email harus diisi!\n";
        return;
    }
    
    // Generate data yang diperlukan
    $auth_key = bin2hex(random_bytes(16));
    $password = password_hash('password123', PASSWORD_BCRYPT);
    $created_at = time();
    $updated_at = time();
    $status = 10;
    
    try {
        $sql = "INSERT INTO user (username, email, auth_key, password_hash, status, created_at, updated_at) 
                VALUES (:username, :email, :auth_key, :password, :status, :created_at, :updated_at)";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':username' => $username,
            ':email' => $email,
            ':auth_key' => $auth_key,
            ':password' => $password,
            ':status' => $status,
            ':created_at' => $created_at,
            ':updated_at' => $updated_at
        ]);
        
        echo "✅ User '$username' berhasil ditambahkan!\n";
    } catch (PDOException $e) {
        echo "❌ Gagal menambah user: " . $e->getMessage() . "\n";
    }
}

/**
 * 2. READ - Menampilkan semua user
 */
function showUsers($pdo) {
    echo "\n--- DAFTAR USER ---\n";
    
    $stmt = $pdo->query("SELECT id, username, email, status, created_at FROM user ORDER BY id ASC");
    $users = $stmt->fetchAll();
    
    if (empty($users)) {
        echo "⚠️ Belum ada data user.\n";
        return;
    }
    
    echo sprintf("%-4s %-20s %-30s %-8s %-15s\n", "ID", "Username", "Email", "Status", "Created");
    echo str_repeat("-", 80) . "\n";
    
    foreach ($users as $u) {
        $statusText = $u['status'] == 20 ? 'Active' : 'Inactive';
        $date = date('Y-m-d H:i', $u['created_at']);
        echo sprintf("%-4s %-20s %-30s %-8s %-15s\n", 
            $u['id'], 
            substr($u['username'], 0, 18), 
            substr($u['email'], 0, 28), 
            $statusText, 
            $date
        );
    }
    
    echo "\nTotal: " . count($users) . " user(s)\n";
}

/**
 * 3. UPDATE - Mengupdate data user
 */
function updateUser($pdo) {
    echo "\n--- UPDATE DATA USER ---\n";
    
    $id = trim(readline("Masukkan ID user yang akan diupdate: "));
    
    // Cek apakah user ada
    $stmt = $pdo->prepare("SELECT id, username, email, status FROM user WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $user = $stmt->fetch();
    
    if (!$user) {
        echo "❌ User dengan ID $id tidak ditemukan.\n";
        return;
    }
    
    echo "\nData saat ini:\n";
    echo "  Username: {$user['username']}\n";
    echo "  Email   : {$user['email']}\n";
    echo "  Status  : {$user['status']}\n";
    
    echo "\nMasukkan data baru (tekan Enter untuk skip):\n";
    $newUsername = trim(readline("Username baru: "));
    $newStatus = trim(readline("Status baru (10=inactive, 20=active): "));
    
    if (empty($newUsername) && empty($newStatus)) {
        echo "⚠️ Tidak ada perubahan.\n";
        return;
    }
    
    // Build query dinamis
    $updates = [];
    $params = [':id' => $id];
    
    if (!empty($newUsername)) {
        $updates[] = "username = :username";
        $params[':username'] = $newUsername;
    }
    
    if (!empty($newStatus) && in_array($newStatus, ['10', '20'])) {
        $updates[] = "status = :status";
        $params[':status'] = (int)$newStatus;
    }
    
    $updates[] = "updated_at = :updated_at";
    $params[':updated_at'] = time();
    
    $sql = "UPDATE user SET " . implode(', ', $updates) . " WHERE id = :id";
    
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        
        echo "✅ Data user berhasil diupdate!\n";
    } catch (PDOException $e) {
        echo "❌ Gagal update: " . $e->getMessage() . "\n";
    }
}

/**
 * 4. DELETE - Menghapus user
 */
function deleteUser($pdo) {
    echo "\n--- HAPUS USER ---\n";
    
    $id = trim(readline("Masukkan ID user yang akan dihapus: "));
    
    // Konfirmasi
    $confirm = trim(readline("Yakin ingin menghapus user ID $id? (y/n): "));
    
    if (strtolower($confirm) !== 'y') {
        echo "❌ Batal menghapus.\n";
        return;
    }
    
    try {
        $stmt = $pdo->prepare("DELETE FROM user WHERE id = :id");
        $stmt->execute([':id' => $id]);
        
        if ($stmt->rowCount() > 0) {
            echo "✅ User ID $id berhasil dihapus.\n";
        } else {
            echo "❌ User tidak ditemukan.\n";
        }
    } catch (PDOException $e) {
        echo "❌ Gagal menghapus: " . $e->getMessage() . "\n";
    }
}

// ==========================
// MENU INTERAKTIF
// ==========================
do {
    echo "\n";
    echo "╔════════════════════════════════════════╗\n";
    echo "║              MENU UTAMA                ║\n";
    echo "╠════════════════════════════════════════╣\n";
    echo "║  1. Tambah User (Create)               ║\n";
    echo "║  2. Lihat User (Read)                  ║\n";
    echo "║  3. Update User (Update)               ║\n";
    echo "║  4. Hapus User (Delete)                ║\n";
    echo "║  0. Keluar                             ║\n";
    echo "╚════════════════════════════════════════╝\n";
    
    $pilihan = trim(readline("Pilih menu [0-4]: "));
    
    switch ($pilihan) {
        case '1':
            createUser($pdo);
            break;
        case '2':
            showUsers($pdo);
            break;
        case '3':
            updateUser($pdo);
            break;
        case '4':
            deleteUser($pdo);
            break;
        case '0':
            echo "\n👋 Terima kasih, sampai jumpa!\n\n";
            exit;
        default:
            echo "⚠️ Pilihan tidak valid.\n";
    }
    
    echo "\n";
    $lanjut = trim(readline("Lanjut? (y/n): "));
    
} while (strtolower($lanjut) === 'y');

echo "\n👋 Program selesai.\n\n";
?>