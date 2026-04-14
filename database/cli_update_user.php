<?php
// database/cli_update_user.php
// Tugas 4: Update data user di database menggunakan PDO

// Konfigurasi Database (SESUAIKAN DENGAN LOKALMU)
$host = 'localhost';
$db   = 'uho_pbplatform';  // Nama database
$user = 'root';            // User MySQL
$pass = '';                // Password MySQL (kosongkan jika pakai XAMPP default)
$charset = 'utf8mb3';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
    echo "✅ Koneksi database berhasil!\n\n";
} catch (PDOException $e) {
    die("❌ Koneksi gagal: " . $e->getMessage() . "\n");
}

/**
 * Fungsi update user berdasarkan email
 */
function updateUser($pdo, $email, $data) {
    if (empty($data)) {
        echo "⚠️ Tidak ada data untuk diupdate.\n";
        return false;
    }

    $fields = [];
    $params = [];
    
    // Whitelist field yang boleh diupdate (keamanan)
    $allowed = ['username', 'status', 'password_hash', 'auth_key'];
    
    foreach ($data as $key => $value) {
        if (in_array($key, $allowed)) {
            $fields[] = "$key = :$key";
            $params[":$key"] = $value;
        }
    }
    
    if (empty($fields)) {
        echo "⚠️ Field tidak valid.\n";
        return false;
    }
    
    // Tambahkan updated_at
    $fields[] = "updated_at = :updated_at";
    $params[":updated_at"] = time();
    $params[":email"] = $email;
    
    $sql = "UPDATE user SET " . implode(', ', $fields) . " WHERE email = :email";
    
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        
        if ($stmt->rowCount() > 0) {
            echo "✅ Update BERHASIL! ($stmt->rowCount() record terpengaruh)\n";
            return true;
        } else {
            echo "⚠️ Tidak ada data yang diupdate (email tidak ditemukan).\n";
            return false;
        }
    } catch (PDOException $e) {
        echo "❌ Error: " . $e->getMessage() . "\n";
        return false;
    }
}

// ==================== CONTOH PENGGUNAAN ====================
echo "=== MEMULAI UPDATE USER ===\n\n";

// Contoh 1: Update username
echo "[1] Update username berdasarkan email:\n";
updateUser($pdo, 'user_fakultas_teknik@uho.ac.id', [
    'username' => 'user_teknik_baru'
]);

// Contoh 2: Update status user (10=inactive, 20=active)
echo "\n[2] Update status user:\n";
updateUser($pdo, 'user_fakultas_mipa@uho.ac.id', [
    'status' => 20
]);

// Contoh 3: Update password (dengan hash)
echo "\n[3] Update password user:\n";
$newPass = password_hash('password123', PASSWORD_BCRYPT, ['cost' => 13]);
updateUser($pdo, 'user_fkm@uho.ac.id', [
    'password_hash' => $newPass
]);

echo "\n=== SELESAI ===\n";
?>