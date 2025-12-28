<!DOCTYPE html>
<html lang="id">
<head>
    <title>Supervised Learning - Naive Bayes</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🔬 Supervised Learning</h1>
            <p class="subtitle">Naive Bayes - Prediksi Risiko Diabetes</p>
        </div>
        
        <?php 
        // 🔥 INCLUDE NAIVE BAYES + INIT VARIABLES
        include 'naive_bayes.php';
        $result_data = null;
        $show_result = false;
        
        if (isset($_POST['predict']) && !empty($_POST)) {
            $input = [
                'pregnancies' => $_POST['pregnancies'],
                'glucose' => $_POST['glucose'],
                'blood_pressure' => $_POST['blood_pressure'], 
                'bmi' => $_POST['bmi'],
                'age' => $_POST['age']
            ];
            $result_data = naiveBayesDiabetes($input);
            $show_result = true;
        }
        ?>
        
        <!-- FORM SELALU KOSONG -->
        <form method="POST">
            <div class="form-group">
                <label>🔢 Jumlah Kehamilan:</label>
                <input type="number" name="pregnancies" min="0" max="17" value="" required>
                <div class="help-text">Rata-rata: 3-4 kehamilan</div>
            </div>
            
            <div class="form-group">
                <label>🩸 Glucose (mg/dL):</label>
                <input type="number" name="glucose" min="0" max="199" step="0.1" value="" required>
                <div class="help-text">&gt;120 mg/dL = High Risk</div>
            </div>
            
            <div class="form-group">
                <label>❤️ Tekanan Darah Diastolik (mmHg):</label>
                <input type="number" name="blood_pressure" min="0" max="122" step="0.1" value="" required>
                <div class="help-text">&gt;80 mmHg = Hipertensi (High Risk)</div>
            </div>

            <div class="form-group">
                <label>⚖️ BMI:</label>
                <input type="number" name="bmi" min="0" max="67" step="0.1" value="" required>
                <div class="help-text">&gt;30 = Obesitas (High Risk)</div>
            </div>
            
            <div class="form-group">
                <label>👴 Umur (tahun):</label>
                <input type="number" name="age" min="21" max="81" value="" required>
                <div class="help-text">&gt;40 tahun = High Risk</div>
            </div>
            
            <button type="submit" name="predict" class="btn">
                🔮 PREDIKSI RISIKO DIABETES
            </button>
        </form>
        
        <?php if ($show_result && $result_data): ?>
        <div class="result <?= $result_data['risk_class'] ?>" style="display:block !important">
            <h2 style="margin:0;font-size:2.5em"><?= htmlspecialchars($result_data['result']) ?></h2>
            <p style="font-size:1.5em;margin:20px 0">
                Keyakinan Model: <strong><?= $result_data['confidence'] ?>%</strong>
            </p>
            
            <!-- INPUT DATA DARI FUNCTION -->
            <?php extract($result_data['input']); ?>
            <div style="background:#fff3e0;padding:20px;border-radius:12px;margin:20px 0;border-left:5px solid #ff9800">
                <h4 style="color:#e65100;margin-bottom:15px">📋 Data yang Diinput:</h4>
                <div style="display:grid;grid-template-columns:1fr;gap:8px;font-size:1.1em">
    <div><strong>Kehamilan:</strong> <?= $pregnancies ?></div>
    <div><strong>Glucose:</strong> <?= $glucose ?> mg/dL</div>
    <div><strong>Tekanan Darah Diastolik:</strong> <?= $blood_pressure ?> mmHg</div>
    <div><strong>BMI:</strong> <?= number_format($bmi,1) ?></div>
    <div><strong>Umur:</strong> <?= $age ?> tahun</div>
</div>
            </div>
            
            <div style="background:#f0f8ff;padding:20px;border-radius:10px;margin-top:20px;font-size:1.1em">
                <strong>✅ Prediksi Naive Bayes</strong><br>
                Berdasarkan dataset Pima Indians Diabetes (768 pasien)
            </div>
        </div>
        <?php endif; ?>
        
        <a href="../index.php" class="back-link">← Kembali ke Home</a>
         <footer style="text-align:center;padding:15px;background:#f8f9fa;margin-top:60px;border-top:4px solid #2196f3" >
        <p>🩸 Diabetes Risk Analyzer | UAS AI 2025 | Yoga Sanjaya</p>
    </footer>
    </div>
    </body>
</html>
