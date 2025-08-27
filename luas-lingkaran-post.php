<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalkulator Luas Lingkaran</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background: linear-gradient(135deg, #ff6b6b 0%, #4ecdc4 100%);
            min-height: 100vh;
            box-sizing: border-box;
        }
        
        .container {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            backdrop-filter: blur(10px);
        }
        
        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
            font-size: 2em;
        }
        
        form {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        
        .input-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        
        label {
            font-weight: 600;
            color: #555;
            font-size: 1.1em;
        }
        
        input[type="number"] {
            padding: 12px 15px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 1.1em;
            transition: all 0.3s ease;
            background: #f8f9fa;
        }
        
        input[type="number"]:focus {
            outline: none;
            border-color: #ff6b6b;
            background: white;
            box-shadow: 0 0 0 3px rgba(255, 107, 107, 0.1);
        }
        
        input[type="submit"] {
            padding: 15px;
            background: linear-gradient(135deg, #ff6b6b 0%, #4ecdc4 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1.2em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        input[type="submit"]:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 107, 107, 0.4);
        }
        
        input[type="submit"]:active {
            transform: translateY(0);
        }
        
        .result {
            margin-top: 25px;
            padding: 20px;
            background: linear-gradient(135deg, #a8e6cf 0%, #dcedc1 100%);
            border-radius: 8px;
            text-align: center;
            font-size: 1.3em;
            font-weight: 600;
            color: #333;
            border: 2px solid #4ecdc4;
            animation: slideIn 0.5s ease-out;
        }
        
        .error {
            background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%);
            color: #d63384;
            border-color: #ff6b6b;
        }
        
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .formula {
            margin: 15px 0;
            text-align: center;
            font-style: italic;
            color: #666;
            font-size: 0.9em;
            background: #f8f9fa;
            padding: 10px;
            border-radius: 5px;
        }
        
        .circle-visual {
            text-align: center;
            margin: 20px 0;
            font-size: 4em;
            color: #4ecdc4;
        }
        
        .calculation-steps {
            background: #e3f2fd;
            padding: 15px;
            border-radius: 8px;
            margin-top: 10px;
            font-size: 0.9em;
            color: #1976d2;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>⭕ Kalkulator Luas Lingkaran</h1>
        
        <div class="circle-visual">●</div>
        
        <form method="POST">
            <div class="input-group">
                <label for="r">📏 Jari-jari (r) dalam cm</label>
                <input type="number" id="r" name="r" step="0.01" min="0.01" 
                       placeholder="Masukkan jari-jari lingkaran..." 
                       value="<?php echo isset($_POST['r']) ? htmlspecialchars($_POST['r']) : ''; ?>" 
                       required>
            </div>
            
            <input type="submit" value="Hitung Luas Lingkaran">
        </form>
        
        <div class="formula">
            <strong>Rumus:</strong> Luas = π × r²<br>
            <small>dimana π (pi) ≈ 3.14159</small>
        </div>
        
        <?php
        if ($_SERVER['REQUEST_METHOD'] == "POST") {
            if (isset($_POST['r']) && !empty($_POST['r'])) {
                $r = floatval($_POST['r']);
                
                if ($r > 0) {
                    $pi = pi(); // Menggunakan konstanta pi PHP
                    $luas = $pi * pow($r, 2);
                    
                    echo '<div class="result">';
                    echo '✅ <strong>Hasil Perhitungan:</strong><br>';
                    echo 'Jari-jari (r) = ' . number_format($r, 2, ',', '.') . ' cm<br>';
                    echo 'Luas Lingkaran = <strong>' . number_format($luas, 2, ',', '.') . ' cm²</strong>';
                    echo '</div>';
                    
                    echo '<div class="calculation-steps">';
                    echo '<strong>📊 Langkah Perhitungan:</strong><br>';
                    echo '1. r = ' . $r . ' cm<br>';
                    echo '2. π ≈ ' . number_format($pi, 5, ',', '.') . '<br>';
                    echo '3. Luas = π × r²<br>';
                    echo '4. Luas = ' . number_format($pi, 5, ',', '.') . ' × ' . $r . '²<br>';
                    echo '5. Luas = ' . number_format($pi, 5, ',', '.') . ' × ' . number_format(pow($r, 2), 2, ',', '.') . '<br>';
                    echo '6. Luas = <strong>' . number_format($luas, 2, ',', '.') . ' cm²</strong>';
                    echo '</div>';
                    
                } else {
                    echo '<div class="result error">';
                    echo '❌ <strong>Error:</strong> Jari-jari harus lebih besar dari 0!';
                    echo '</div>';
                }
            } else {
                echo '<div class="result error">';
                echo '❌ <strong>Error:</strong> Mohon masukkan nilai jari-jari!';
                echo '</div>';
            }
        }
        ?>
        
        <div style="margin-top: 30px; padding: 15px; background: #fff3cd; border-radius: 8px; font-size: 0.9em; color: #856404;">
            <strong>💡 Tips:</strong><br>
            • Jari-jari adalah jarak dari titik pusat ke tepi lingkaran<br>
            • Jika diketahui diameter, maka r = diameter ÷ 2<br>
            • Hasil perhitungan menggunakan nilai π yang akurat dari PHP
        </div>
    </div>
</body>
</html>