<?php
// tugas3.php - Demonstrasi fungsi array: is_countable(), is_array(), sort(), shuffle()

echo "<h2>=== TUGAS 3: FUNGSI ARRAY ===</h2><br>";

// 1. is_array() - Cek apakah variabel adalah array
$data1 = ['PHP', 'Laravel', 'MySQL'];
$data2 = "Bukan Array";

echo "1. is_array():<br>";
echo " - data1: " . (is_array($data1) ? '✅ Ya, ini array' : '❌ Bukan array') . "<br>";
echo " - data2: " . (is_array($data2) ? '✅ Ya, ini array' : '❌ Bukan array') . "<br><br>";

// 2. is_countable() - Cek apakah variabel bisa dihitung (PHP 7.3+)
echo "2. is_countable():<br>";
echo " - data1: " . (is_countable($data1) ? '✅ Bisa dihitung' : '❌ Tidak bisa') . "<br>";
echo " - Jumlah elemen: " . count($data1) . "<br><br>";

// 3. sort() - Urutkan array secara ascending (A-Z / kecil-besar)
echo "3. sort() - Sebelum diurutkan:<br>";
print_r($data1);
sort($data1);
echo "<br>Setelah sort():<br>";
print_r($data1);
echo "<br>";

// 4. shuffle() - Acak urutan array
$data3 = [10, 20, 30, 40, 50];
echo "<br>4. shuffle() - Sebelum diacak:<br>";
print_r($data3);
shuffle($data3);
echo "<br>Setelah shuffle():<br>";
print_r($data3);
?>