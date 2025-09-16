<?php
function fungsiA000124(int $jumlahSuku): string
{
    if ($jumlahSuku <= 0) {
        return "Input harus berupa angka positif.";
    }
    if ($jumlahSuku > 1000) {
        return "Input terlalu besar, mohon masukkan angka di bawah 1000.";
    }

    $sukuSekarang = 1;
    $hasilDeret = [];

    for ($i = 0; $i < $jumlahSuku; $i++) {
        $hasilDeret[] = $sukuSekarang;
        $sukuSekarang += ($i + 1);
    }

    return implode("-", $hasilDeret);
}


$hasilOutput = '';
$nilaiInput = '';


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil nilai dari input form 'jumlah_suku'
    $jumlahSukuInput = filter_input(INPUT_POST, 'jumlah_suku', FILTER_VALIDATE_INT);

    if ($jumlahSukuInput !== false) {
        $nilaiInput = $jumlahSukuInput; 
        $hasilOutput = fungsiA000124($jumlahSukuInput);
    } else {
        $nilaiInput = $_POST['jumlah_suku']; 
        $hasilOutput = "Input tidak valid. Harap masukkan sebuah angka.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generator Deret A000124</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        body {
            font-family: 'Inter', sans-serif;
        }
        .result-box {
            word-break: break-all; 
        }
    </style>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

    <div class="w-full max-w-2xl mx-auto bg-white rounded-2xl shadow-lg p-8 md:p-12">
        
        <div class="text-center mb-8">
            <h1 class="text-3xl md:text-4xl font-bold text-gray-800">Generator Deret Angka</h1>
            <p class="text-gray-500 mt-2">Berdasarkan Rumus A000124 OEIS</p>
        </div>

        
        <!-- form input -->
        <form action="" method="POST" class="space-y-6">
            <div>
                <label for="jumlah_suku" class="block text-sm font-medium text-gray-700 mb-2">Masukkan Jumlah Suku:</label>
                <input 
                    type="number" 
                    id="jumlah_suku" 
                    name="jumlah_suku"
                    placeholder="Contoh: 7"
                    value="<?= htmlspecialchars($nilaiInput) ?>"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-shadow"
                    >
            </div>
            
            <div>
                <button type="submit" class="w-full bg-blue-600 text-white font-bold py-3 px-4 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-300 transition-all transform hover:scale-105">
                    Buat Deret
                </button>
            </div>
        </form>

        <?php if (!empty($hasilOutput)): ?>
            <div class="mt-10 pt-6 border-t border-gray-200">
                <h2 class="text-xl font-semibold text-gray-800 text-center">Hasil:</h2>
                <div class="mt-4 bg-gray-50 p-6 rounded-lg result-box">
                    <p class="text-gray-700 text-center text-lg font-mono"><?= htmlspecialchars($hasilOutput) ?></p>
                </div>
            </div>
        <?php endif; ?>

        <div class="container mt-6 text-center">
            <button class="w-20 bg-red-600 text-white font-bold py-3 px-4 rounded-lg hover:bg-red-700 focus:outline-none focus:ring-4 focus:ring-red-300 transition-all transform hover:scale-20">
                <a href="2.php">No 2</a>
            </button>
            <button class="w-20 bg-red-600 text-white font-bold py-3 px-4 rounded-lg hover:bg-red-700 focus:outline-none focus:ring-4 focus:ring-red-300 transition-all transform hover:scale-20">
                <a href="3.php">No 3</a>
            </button>
        </div>

    </div>

</body>
</html>
