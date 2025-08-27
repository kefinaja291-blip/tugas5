<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalkulator Luas Lingkaran - Metode GET</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
            border-color: #667eea;
            background: white;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        input[type="submit"] {
            padding: 15px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        
        input[type="submit"]:active {
            transform: translateY(0);
        }
        
        .result {
            margin-top: 25px;
            padding: 20px;
            background: linear-gradient(135deg, #56ab2f 0%, #a8e6cf 100%);
            border-radius: 8px;
            text-align: center;
            font-size: 1.3em;
            font-weight: 600;
            color: #333;
            border: 2px solid #56ab2f;
            animation: slideIn 0.5s ease-out;
        }
        
        .error {
            background: linear-gradient(135deg, #ff6b6b 0%, #feca57 100%);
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
            color: #667eea;
        }
        
        .calculation-steps {
            background: #e8f4f8;
            padding: 15px;
            border-radius: 8px;
            margin-top: 10px;
            font-size: 0.9em;
            color: #2c5aa0;
        }
        
        .url-info {
            background: #fff3cd;
            padding: 15px;
            border-radius: 8px;
            margin-top: 15px;
            font-size: 0.9em;
            color: #856404;
            border: 1px solid #ffeaa7;
        }
        
        .method-badge {
            display: inline-block;
            background: #6c5ce7;
            color: white;
            padding: 5px 12px;
            border-radius: 15px;
            font-size: 0.8em;
            font-weight: bold;
            margin-bottom: 10px;
        }
        
        .clear-btn {
            display: inline-block;
            margin-top: 10px;
            padding: 8px 16px;
            background: #95a5a6;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-size: 0.9em;
            transition: background 0.3s;
        }
        
        .clear-btn:hover {
            background: #7f8c8d;
        }
    </style>
</head>
<body>
    <div class="container">
        <span class="method-badge">GET METHOD</span>
        <h1>⭕ Kalkulator Luas Lingkaran</h1>
        
        <div class="circle-visual">●</div>
        
        <form method="GET">
            <div class="input-group">
                <label for="r">📏 Jari-jari (r) dalam cm</label>
                <input type="number" id="r" name="r" step="0.01" min="0.01" 
                       placeholder="Masukkan jari-jari lingkaran..." 
                       value="<?php echo isset($_GET['r']) ? htmlspecialchars($_GET['r']) : ''; ?>" 
                       required>
            </div>
            
            <input type="submit" value="Hitung Luas Lingkaran">
        </form>
        
        <div class="formula">
            <strong>Rumus:</strong> Luas = π × r²<br>
            <small>dimana π (pi) ≈ 3.14159</small>
        </div>
        
        <?php
        if ($_SERVER['REQUEST_METHOD'] == "GET" && isset($_GET['r'])) {
            if (!empty($_GET['r'])) {
                $r = floatval($_GET['r']);
                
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
                    
                    // Menampilkan URL yang digunakan
                    echo '<div class="url-info">';
                    echo '<strong>🌐 URL Parameter:</strong><br>';
                    echo 'URL saat ini: <code>' . htmlspecialchars($_SERVER['REQUEST_URI']) . '</code><br>';
                    echo 'Parameter: r = ' . htmlspecialchars($_GET['r']);
                    echo '<br><a href="?" class="clear-btn">🔄 Reset Form</a>';
                    echo '</div>';
                    
                } else {
                    echo '<div class="result error">';
                    echo '❌ <strong>Error:</strong> Jari-jari harus lebih besar dari 0!';
                    echo '<br><a href="?" class="clear-btn">🔄 Reset Form</a>';
                    echo '</div>';
                }
            } else {
                echo '<div class="result error">';
                echo '❌ <strong>Error:</strong> Mohon masukkan nilai jari-jari!';
                echo '<br><a href="?" class="clear-btn">🔄 Reset Form</a>';
                echo '</div>';
            }
        }
        ?>
        
        <div style="margin-top: 30px; padding: 15px; background: #e8f4f8; border-radius: 8px; font-size: 0.9em; color: #2c5aa0;">
            <strong>📋 Tentang Metode GET:</strong><br>
            • Data dikirim melalui URL parameter<br>
            • Parameter dapat dilihat di address bar browser<br>
            • Cocok untuk operasi pencarian dan sharing link<br>
            • Data akan tersimpan di browser history<br>
            • Contoh URL: <code>?r=5</code> untuk jari-jari = 5
        </div>
        
        <div style="margin-top: 15px; padding: 15px; background: #fff3cd; border-radius: 8px; font-size: 0.9em; color: #856404;">
            <strong>💡 Tips:</strong><br>
            • Jari-jari adalah jarak dari titik pusat ke tepi lingkaran<br>
            • Jika diketahui diameter, maka r = diameter ÷ 2<br>
            • Anda bisa share URL dengan hasil perhitungan ke orang lain<br>
            • Hasil perhitungan menggunakan nilai π yang akurat dari PHP
        </div>
    </div>
</body>
</html>