<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalkulator Luas Persegi Panjang</title>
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
        
        button {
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
        
        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        
        button:active {
            transform: translateY(0);
        }
        
        .result {
            margin-top: 25px;
            padding: 20px;
            background: linear-gradient(135deg, #84fab0 0%, #8fd3f4 100%);
            border-radius: 8px;
            text-align: center;
            font-size: 1.3em;
            font-weight: 600;
            color: #333;
            min-height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.5s ease;
        }
        
        .result.show {
            opacity: 1;
            transform: translateY(0);
        }
        
        .error {
            background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%);
            color: #d63384;
        }
        
        .formula {
            margin-top: 15px;
            text-align: center;
            font-style: italic;
            color: #666;
            font-size: 0.9em;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔢 Kalkulator Luas Persegi Panjang</h1>
        
        <form id="rectangleForm">
            <div class="input-group">
                <label for="panjang">📏 Panjang (cm)</label>
                <input type="number" id="panjang" name="panjang" step="0.01" min="0.01" placeholder="Masukkan panjang..." required>
            </div>
            
            <div class="input-group">
                <label for="lebar">📐 Lebar (cm)</label>
                <input type="number" id="lebar" name="lebar" step="0.01" min="0.01" placeholder="Masukkan lebar..." required>
            </div>
            
            <button type="submit">Hitung Luas</button>
        </form>
        
        <div id="result" class="result">
            Masukkan panjang dan lebar untuk menghitung luas
        </div>
        
        <div class="formula">
            <strong>Rumus:</strong> Luas = Panjang × Lebar
        </div>
    </div>

    <script>
        document.getElementById('rectangleForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const panjang = parseFloat(document.getElementById('panjang').value);
            const lebar = parseFloat(document.getElementById('lebar').value);
            const resultDiv = document.getElementById('result');
            
            // Validasi input
            if (isNaN(panjang) || isNaN(lebar)) {
                resultDiv.textContent = '❌ Mohon masukkan angka yang valid!';
                resultDiv.className = 'result error show';
                return;
            }
            
            if (panjang <= 0 || lebar <= 0) {
                resultDiv.textContent = '❌ Panjang dan lebar harus lebih besar dari 0!';
                resultDiv.className = 'result error show';
                return;
            }
            
            // Hitung luas
            const luas = panjang * lebar;
            
            // Tampilkan hasil
            resultDiv.textContent = `✅ Luas persegi panjang = ${luas.toLocaleString('id-ID', {
                minimumFractionDigits: 0,
                maximumFractionDigits: 2
            })} cm²`;
            resultDiv.className = 'result show';
            
            // Animasi hasil
            setTimeout(() => {
                resultDiv.style.transform = 'scale(1.05)';
                setTimeout(() => {
                    resultDiv.style.transform = 'scale(1)';
                }, 200);
            }, 100);
        });
        
        // Reset hasil saat input berubah
        document.getElementById('panjang').addEventListener('input', resetResult);
        document.getElementById('lebar').addEventListener('input', resetResult);
        
        function resetResult() {
            const resultDiv = document.getElementById('result');
            resultDiv.textContent = 'Masukkan panjang dan lebar untuk menghitung luas';
            resultDiv.className = 'result';
        }
    </script>
</body>
</html>