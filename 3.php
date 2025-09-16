<?php
function getHighestPalindrome(string $s, int $k): string
{
    $s_array = str_split($s);
    $n = count($s_array);
    
    $is_diff = array_fill(0, $n, false);

    // Fungsi rekursif ini akan mengubah $s_array menjadi palindrom dan mengembalikan jumlah perubahan yang dibutuhkan.
    $changes_needed = makePalindromeRecursive($s_array, 0, $n - 1, $is_diff);
    
    // Jika perubahan yang dibutuhkan lebih besar dari yang kita miliki, mustahil.
    if ($changes_needed > $k) {
        return "-1";
    }
    
    // Hitung sisa jatah perubahan 
    $remaining_k = $k - $changes_needed;
    

    // Fungsi rekursif ini menggunakan sisa jatah ($remaining_k) untuk mengubah angka menjadi 9 agar nilainya sebesar mungkin.
    maximizePalindromeRecursive($s_array, $remaining_k, 0, $n - 1, $is_diff);

    // Gabungkan kembali array menjadi string untuk hasil akhir.
    return implode('', $s_array);
}


function makePalindromeRecursive(array &$s_array, int $left, int $right, array &$is_diff): int
{
    // Base Case: Jika pointer kiri sudah melewati kanan, hentikan rekursi.
    if ($left >= $right) {
        return 0;
    }

    // Hitung biaya untuk pasangan karakter saat ini.
    $current_cost = 0;
    if ($s_array[$left] != $s_array[$right]) {
        $current_cost = 1;
        $is_diff[$left] = true; 
        
        // Ubah digit yang lebih kecil menjadi sama dengan yang lebih besar.
        if ($s_array[$left] > $s_array[$right]) {
            $s_array[$right] = $s_array[$left];
        } else {
            $s_array[$left] = $s_array[$right];
        }
    }
    
    // Panggil rekursif untuk bagian string yang lebih dalam (tengah).
    $inner_cost = makePalindromeRecursive($s_array, $left + 1, $right - 1, $is_diff);
    
    // Kembalikan total biaya dari level ini ditambah total biaya dari level dalam.
    return $current_cost + $inner_cost;
}


function maximizePalindromeRecursive(array &$s_array, int &$k, int $left, int $right, array $is_diff)
{
    // Base Case: Hentikan jika jatah habis atau pointer sudah melewati batas.
    if ($left > $right || $k <= 0) {
        return;
    }

    if ($left == $right) {
        if ($k > 0) { 
            $s_array[$left] = '9';
        }
        return;
    }
    
    if ($s_array[$left] < '9') {
        // Jika posisi ini diubah di fase 1, kita hanya butuh 1 jatah lagi untuk mengubah keduanya jadi '9'.
        if ($is_diff[$left] && $k >= 1) {
            $s_array[$left] = '9';
            $s_array[$right] = '9';
            $k--; 
        } 
        // Jika posisi ini tidak diubah di fase 1, kita butuh 2 jatah untuk mengubah keduanya jadi '9'.
        else if (!$is_diff[$left] && $k >= 2) {
            $s_array[$left] = '9';
            $s_array[$right] = '9';
            $k -= 2; 
        }
    }

    // Panggil rekursif untuk bagian string yang lebih dalam.
    maximizePalindromeRecursive($s_array, $k, $left + 1, $right - 1, $is_diff);
}


$hasilOutput = '';
$inputString = '3943'; 
$inputK = '1';       

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $inputString = trim($_POST['input_string']);
    $inputK = trim($_POST['input_k']);
    
    if (ctype_digit($inputString) && ctype_digit($inputK)) {
        $hasilOutput = getHighestPalindrome($inputString, (int)$inputK);
    } else {
        $hasilOutput = "Input tidak valid. Harap masukkan string angka dan angka K.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Highest Palindrome Finder</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen p-4">

    <div class="w-full max-w-2xl mx-auto bg-white rounded-2xl shadow-lg p-8 md:p-12">
        
        <div class="text-center mb-8">
            <h1 class="text-3xl md:text-4xl font-bold text-gray-800">Highest Palindrome Finder</h1>
            <p class="text-gray-500 mt-2">Menggunakan Metode Rekursif</p>
        </div>

        <form action="" method="POST" class="space-y-6">
            <div>
                <label for="input_string" class="block text-sm font-medium text-gray-700 mb-2">String Angka:</label>
                <input 
                    type="text" 
                    id="input_string" 
                    name="input_string"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-shadow"
                    placeholder="Contoh: 3943"
                    value="<?= htmlspecialchars($inputString) ?>"
                >
            </div>
            
            <div>
                <label for="input_k" class="block text-sm font-medium text-gray-700 mb-2">Nilai K (Maksimal Perubahan):</label>
                <input 
                    type="number" 
                    id="input_k" 
                    name="input_k"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-shadow"
                    placeholder="Contoh: 1"
                    value="<?= htmlspecialchars($inputK) ?>"
                >
            </div>
            
            <div>
                <button type="submit" class="w-full bg-green-600 text-white font-bold py-3 px-4 rounded-lg hover:bg-green-700 focus:outline-none focus:ring-4 focus:ring-green-300 transition-all transform hover:scale-105">
                    Cari Highest Palindrome
                </button>
            </div>
        </form>

        <?php if (!empty($hasilOutput)): ?>
            <div class="mt-10 pt-6 border-t border-gray-200">
                <h2 class="text-xl font-semibold text-gray-800 text-center">Hasil:</h2>
                <div class="mt-4 bg-gray-50 p-6 rounded-lg">
                    <p class="text-gray-900 text-center text-3xl font-mono tracking-widest"><?= htmlspecialchars($hasilOutput) ?></p>
                </div>
            </div>
        <?php endif; ?> 

        <div class="container mt-6 text-center">
            <button class="w-20 bg-red-600 text-white font-bold py-3 px-4 rounded-lg hover:bg-red-700 focus:outline-none focus:ring-4 focus:ring-red-300 transition-all transform hover:scale-20">
                <a href="2.php">No 2</a>
            </button>
            <button class="w-20 bg-red-600 text-white font-bold py-3 px-4 rounded-lg hover:bg-red-700 focus:outline-none focus:ring-4 focus:ring-red-300 transition-all transform hover:scale-20">
                <a href="1.php">No 1</a>
            </button>
        </div>

    </div>

</body>
</html>
