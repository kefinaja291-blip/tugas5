<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalkulator Luas Persegi Panjang</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            max-width: 400px;
            width: 100%;
            text-align: center;
        }

        .title {
            color: #333;
            margin-bottom: 30px;
            font-size: 24px;
            font-weight: 600;
        }

        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: 500;
            font-size: 14px;
        }

        input[type="number"] {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e1e5e9;
            border-radius: 10px;
            font-size: 16px;
            transition: all 0.3s ease;
            background: #f8f9fa;
        }

        input[type="number"]:focus {
            outline: none;
            border-color: #667eea;
            background: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.2);
        }

        .btn-submit {
            width: 100%;
            padding: 14px;
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        .result {
            margin-top: 25px;
            padding: 20px;
            background: linear-gradient(45deg, #4facfe, #00f2fe);
            border-radius: 15px;
            color: white;
            font-size: 18px;
            font-weight: 600;
            animation: slideIn 0.5s ease;
        }

        .error {
            background: linear-gradient(45deg, #ff6b6b, #ff8e8e);
            animation: shake 0.5s ease;
        }

        .formula {
            margin-top: 15px;
            font-size: 14px;
            color: rgba(255, 255, 255, 0.9);
            font-style: italic;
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

        @keyframes shake {
            0%, 20%, 40%, 60%, 80%, 100% { transform: translateX(0); }
            10%, 30%, 50%, 70%, 90% { transform: translateX(-10px); }
        }

        .icon {
            font-size: 48px;
            margin-bottom: 20px;
            color: #667eea;
        }

        .reset-btn {
            margin-top: 15px;
            padding: 8px 16px;
            background: transparent;
            color: #667eea;
            border: 2px solid #667eea;
            border-radius: 20px;
            cursor: pointer;
            font-size: 12px;
            transition: all 0.3s ease;
        }

        .reset-btn:hover {
            background: #667eea;
            color: white;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="icon">📐</div>
        <h1 class="title">Kalkulator Luas Persegi Panjang</h1>
        
        <form method="GET" id="rectangleForm">
            <div class="form-group">
                <label for="p">Panjang (cm):</label>
                <input type="number" 
                       id="p" 
                       name="p" 
                       step="0.01" 
                       min="0.01"
                       placeholder="Masukkan panjang"
                       value="<?php echo isset($_GET['p']) ? htmlspecialchars($_GET['p']) : ''; ?>"
                       required>
            </div>
            
            <div class="form-group">
                <label for="l">Lebar (cm):</label>
                <input type="number" 
                       id="l" 
                       name="l" 
                       step="0.01" 
                       min="0.01"
                       placeholder="Masukkan lebar"
                       value="<?php echo isset($_GET['l']) ? htmlspecialchars($_GET['l']) : ''; ?>"
                       required>
            </div>
            
            <button type="submit" class="btn-submit">🧮 Hitung Luas</button>
            <button type="button" class="reset-btn" onclick="resetForm()">Reset</button>
        </form>

        <?php
        if ($_SERVER['REQUEST_METHOD'] == "GET" && isset($_GET['p']) && isset($_GET['l'])) {
            $p = $_GET['p'];
            $l = $_GET['l'];
            
            // Validasi input
            if (is_numeric($p) && is_numeric($l) && $p > 0 && $l > 0) {
                $luas = $p * $l;
                $keliling = 2 * ($p + $l);
                echo '<div class="result">';
                echo '<div>🎯 <strong>Luas = ' . number_format($luas, 2) . ' cm²</strong></div>';
                echo '<div style="margin-top: 10px;">📏 Keliling = ' . number_format($keliling, 2) . ' cm</div>';
                echo '<div class="formula">Formula: Luas = Panjang × Lebar</div>';
                echo '</div>';
            } else {
                echo '<div class="result error">';
                echo '❌ <strong>Error!</strong><br>';
                echo 'Masukkan nilai panjang dan lebar yang valid (angka positif)';
                echo '</div>';
            }
        }
        ?>
    </div>

    <script>
        function resetForm() {
            document.getElementById('rectangleForm').reset();
            // Reload halaman untuk menghilangkan hasil
            window.location.href = window.location.pathname;
        }

        // Animasi saat input focus
        const inputs = document.querySelectorAll('input[type="number"]');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.style.transform = 'translateY(-2px)';
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.style.transform = 'translateY(0)';
            });
        });

        // Validasi real-time
        inputs.forEach(input => {
            input.addEventListener('input', function() {
                if (this.value < 0) {
                    this.style.borderColor = '#ff6b6b';
                } else {
                    this.style.borderColor = '#e1e5e9';
                }
            });
        });
    </script>
</body>
</html>