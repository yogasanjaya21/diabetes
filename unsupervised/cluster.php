<!DOCTYPE html>
<html lang="id">
<head>
    <title>Unsupervised Learning - K-Means | Diabetes ML</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📊 Unsupervised Learning</h1>
            <p class="subtitle">K-Means Clustering - Segmentasi Pasien Diabetes</p>
        </div>
        
        <?php 
        // 🔥 INCLUDE K-MEANS + INIT VARIABLES
        include 'kmeans.php';
        $cluster_result = null;
        $csv_status = '';
        
        if (isset($_POST['cluster']) && !empty($_POST)) {
            $k_value = (int)$_POST['k'];
            
            // AMBIL SEMUA DATA dari diabetes.csv (768 pasien) - TETAP SAMA!
            $data = [];
            if (($handle = fopen('../dataset/diabetes.csv', 'r')) !== FALSE) {
                fgetcsv($handle); // Skip header
                while (($row = fgetcsv($handle, 1000, ",")) !== FALSE) {
                    if (count($row) >= 8) { 
                        $glucose = max(0.01, $row[1] / 200.0);
                        $bmi = max(0.01, $row[5] / 67.0);
                        $age = max(0.01, $row[7] / 81.0);
                        $data[] = [$glucose, $bmi, $age];
                    }
                }
                fclose($handle);
                $csv_status = '<span class="status">✅ CSV Terbaca: <strong>' . count($data) . '</strong> pasien (SEMUA DATA)</span>';
                
                // 🔥 CALL K-MEANS FUNCTION
                $cluster_result = kmeansDiabetes($data, $k_value);
            } else {
                $csv_status = '<div class="error">❌ File dataset/diabetes.csv tidak ditemukan!</div>';
            }
        }
        ?>
        
        <!-- FORM CLUSTER -->
        <form method="POST">
            <div class="form-group">
                <label>🎯 Jumlah Cluster (K):</label>
                <select name="k" required>
                    <option value="" selected>Pilih jumlah cluster</option>
                    <option value="2">2 Cluster</option>
                    <option value="3">3 Cluster</option>
                </select>
                <div style="color:#666;font-size:0.9em;margin-top:5px">
                    K=3 optimal untuk segmentasi diabetes risk
                </div>
            </div>
            
            <button type="submit" name="cluster" class="btn">
                🚀 PROSES CLUSTERING
            </button>
            
            <?php if ($csv_status): ?>
            <div style="margin-top:15px;padding:10px;background:#e8f5e8;border-radius:8px;font-size:0.95em">
                <?= $csv_status ?>
            </div>
            <?php endif; ?>
        </form>
        
        <?php if ($cluster_result): ?>
        <div class="results">
            <h3 style="text-align:center;margin:30px 0 20px 0;color:#1976d2">
                ✅ Hasil Segmentasi Pasien Diabetes(<?= $cluster_result['k_value'] ?> Cluster)
            </h3>
            
            <?php foreach ($cluster_result['summary'] as $id => $summary): ?>
            <div class="cluster-card cluster-<?= $id ?>">
                <h4 style="margin-bottom:15px">
                    👥 Cluster <?= $id + 1 ?> (<?= $summary['count'] ?> pasien)
                </h4>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;font-size:1.2em">
                    <div>
                        <strong>📊 Rata-rata Glucose:</strong><br>
                        <?= $summary['glucose'] ?> mg/dL
                    </div>
                    <div>
                        <strong>⚖️ Rata-rata BMI:</strong><br>
                        <?= $summary['bmi'] ?>
                    </div>
                </div>
                <p style="margin-top:15px;font-size:1.1em">
                    <?php 
                    if ($cluster_result['k_value'] == 2) {
                        if ($id == 0) echo "🔴 HIGH RISK - Perlu perhatian medis";
                        else echo "🟢 LOW RISK - Normal";
                    } else { // K=3
                        if ($id == 0) echo "🔴 HIGH RISK - Perlu perhatian medis";
                        elseif ($id == 1) echo "🟡 MEDIUM RISK - Perlu dipantau secara berkala";
                        else echo "🟢 LOW RISK - Normal";
                    }
                    ?>
                </p>
            </div>
            <?php endforeach; ?>
            
           </div>
        <?php endif; ?>
        
        <a href="../index.php" class="back-link">← Kembali ke Home</a>
        <footer style="text-align:center;padding:15px;background:#f8f9fa;margin-top:60px;border-top:4px solid #2196f3" >
        <p>🩸 Diabetes Risk Analyzer | UAS AI 2025 | Yoga Sanjaya</p>
    </footer>
    </div>
</body>
</html>
