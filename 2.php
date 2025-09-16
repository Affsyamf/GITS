<?php
function calculateDenseRanking(array $rankedScores, array $gitsScores): array
{
    // Langkah 1: Buat papan peringkat yang unik.
    // [100, 100, 50, 40, 40] akan menjadi adalah "tangga" peringkat yang sebenar[100, 50, 40].
    // Ini nya.
    $uniqueRankedScores = array_values(array_unique($rankedScores));

    $gitsRanks = []; // Array kosong untuk menyimpan hasil peringkat GITS.

    // Langkah 2: Iterasi (looping) untuk setiap skor yang didapat GITS.
    foreach ($gitsScores as $gitsScore) {
        $rankFound = false;

        // Langkah 3: Cari posisi skor GITS di papan peringkat unik.
        // Kita bandingkan skor GITS dari skor tertinggi di papan peringkat.
        for ($i = 0; $i < count($uniqueRankedScores); $i++) {
            // Jika skor GITS lebih besar atau sama dengan skor di papan peringkat,
            // berarti GITS mendapatkan peringkat tersebut.
            if ($gitsScore >= $uniqueRankedScores[$i]) {
                // Peringkat adalah index array + 1 (karena array dimulai dari 0).
                $gitsRanks[] = $i + 1;
                $rankFound = true;
                break; // Hentikan pencarian untuk skor ini dan lanjut ke skor GITS berikutnya.
            }
        }

        // Langkah 4: Jika setelah dicek semua skor GITS lebih rendah,
        // berarti ia mendapatkan peringkat terakhir + 1.
        if (!$rankFound) {
            $gitsRanks[] = count($uniqueRankedScores) + 1;
        }
    }

    return $gitsRanks;
}

// --- LOGIKA PEMROSESAN FORM ---
$hasilOutput = '';
$inputRanked = '100 100 50 40 40 20 10'; // Nilai default
$inputGits = '5 25 50 120'; // Nilai default

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil data mentah dari textarea
    $inputRanked = trim($_POST['ranked_scores']);
    $inputGits = trim($_POST['gits_scores']);

    // Ubah string skor menjadi array of integers
    $rankedArray = !empty($inputRanked) ? array_map('intval', explode(' ', $inputRanked)) : [];
    $gitsArray = !empty($inputGits) ? array_map('intval', explode(' ', $inputGits)) : [];
    
    if (!empty($rankedArray) && !empty($gitsArray)) {
        $hasilArray = calculateDenseRanking($rankedArray, $gitsArray);
        // Gabungkan array hasil menjadi string yang dipisahkan spasi
        $hasilOutput = implode(' ', $hasilArray);
    } else {
        $hasilOutput = "Input tidak boleh kosong.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dense Ranking Arcade</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen p-4">

    <div class="w-full max-w-2xl mx-auto bg-white rounded-2xl shadow-lg p-8 md:p-12">
        
        <div class="text-center mb-8">
            <h1 class="text-3xl md:text-4xl font-bold text-gray-800">Dense Ranking Arcade</h1>
            <p class="text-gray-500 mt-2">Mencari Peringkat GITS di Papan Skor</p>
        </div>

        <form action="" method="POST" class="space-y-6">
            <div>
                <label for="ranked_scores" class="block text-sm font-medium text-gray-700 mb-2">Skor Papan Peringkat (dipisah spasi):</label>
                <textarea 
                    id="ranked_scores" 
                    name="ranked_scores"
                    rows="3"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-shadow"
                    placeholder="Contoh: 100 100 50 40 20 10"
                ><?= htmlspecialchars($inputRanked) ?></textarea>
            </div>
            
            <div>
                <label for="gits_scores" class="block text-sm font-medium text-gray-700 mb-2">Skor GITS (dipisah spasi):</label>
                <textarea 
                    id="gits_scores" 
                    name="gits_scores"
                    rows="2"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-shadow"
                    placeholder="Contoh: 5 25 50 120"
                ><?= htmlspecialchars($inputGits) ?></textarea>
            </div>
            
            <div>
                <button type="submit" class="w-full bg-indigo-600 text-white font-bold py-3 px-4 rounded-lg hover:bg-indigo-700 focus:outline-none focus:ring-4 focus:ring-indigo-300 transition-all transform hover:scale-105">
                    Cari Peringkat GITS
                </button>
            </div>
        </form>

        <?php if (!empty($hasilOutput)): ?>
            <div class="mt-10 pt-6 border-t border-gray-200">
                <h2 class="text-xl font-semibold text-gray-800 text-center">Hasil Peringkat GITS:</h2>
                <div class="mt-4 bg-gray-50 p-6 rounded-lg">
                    <p class="text-gray-900 text-center text-2xl font-mono tracking-widest"><?= htmlspecialchars($hasilOutput) ?></p>
                </div>
            </div>
        <?php endif; ?>

            <div class="container mt-6 text-center">
            <button class="w-20 bg-red-600 text-white font-bold py-3 px-4 rounded-lg hover:bg-red-700 focus:outline-none focus:ring-4 focus:ring-red-300 transition-all transform hover:scale-20">
                <a href="1.php">No 1</a>
            </button>
            <button class="w-20 bg-red-600 text-white font-bold py-3 px-4 rounded-lg hover:bg-red-700 focus:outline-none focus:ring-4 focus:ring-red-300 transition-all transform hover:scale-20">
                <a href="3.php">No 3</a>
            </button>
        </div>

    </div>

</body>
</html>
