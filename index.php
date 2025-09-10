<?php
// Kalau form dikirim, ambil ekspresi dari input
$hasil = "";
if (isset($_POST['ekspresi'])) {
    $ekspresi = $_POST['ekspresi'];

    // Sanitasi input biar aman
    $ekspresi = str_replace(['--', '++', '**', '//'], '', $ekspresi);

    // Coba hitung
    try {
        // Perhitungan pakai eval (untuk demo, hati-hati di real project)
        eval('$hasil = ' . $ekspresi . ';');
    } catch (Exception $e) {
        $hasil = "Error";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kalkulator PHP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="kalkulator">
        <form method="POST" id="calc-form">
            <!-- Display -->
            <input type="text" id="display" name="ekspresi" value="<?php echo isset($_POST['ekspresi']) ? $_POST['ekspresi'] : ''; ?>">
            <div class="hasil">= <?php echo $hasil; ?></div>

            <!-- Tombol -->
            <div class="buttons">
                <button type="button" onclick="clearDisplay()">C</button>
                <button type="button" onclick="appendChar('/')">/</button>
                <button type="button" onclick="appendChar('*')">×</button>
                <button type="button" onclick="appendChar('-')">-</button>

                <button type="button" onclick="appendChar('7')">7</button>
                <button type="button" onclick="appendChar('8')">8</button>
                <button type="button" onclick="appendChar('9')">9</button>
                <button type="button" onclick="appendChar('+')">+</button>

                <button type="button" onclick="appendChar('4')">4</button>
                <button type="button" onclick="appendChar('5')">5</button>
                <button type="button" onclick="appendChar('6')">6</button>
                <button type="submit">=</button>

                <button type="button" onclick="appendChar('1')">1</button>
                <button type="button" onclick="appendChar('2')">2</button>
                <button type="button" onclick="appendChar('3')">3</button>
                <button type="button" onclick="appendChar('.')">.</button>

                <button type="button" onclick="appendChar('0')">0</button>
            </div>
        </form>
    </div>

    <script src="script.js"></script>
</body>
</html>
