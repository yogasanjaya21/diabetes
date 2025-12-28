<?php
function kmeansDiabetes($data, $k_value, $max_iter = 10) {
    // K-Means dengan random centroid initialization (lebih robust)
    $centroids = [];
    for ($c = 0; $c < $k_value; $c++) {
        $rand_idx = rand(0, count($data) - 1);
        $centroids[] = $data[$rand_idx];
    }
    
    // K-Means Algorithm
    for ($iter = 0; $iter < $max_iter; $iter++) {
        // Assign ke cluster terdekat (Euclidean distance)
        foreach ($data as &$point) {
            $minDist = PHP_INT_MAX;
            $clusterId = 0;
            foreach ($centroids as $i => $centroid) {
                $dist = sqrt(pow($point[0]-$centroid[0], 2) + pow($point[1]-$centroid[1], 2));
                if ($dist < $minDist) {
                    $minDist = $dist;
                    $clusterId = $i;
                }
            }
            $point[] = $clusterId; // Tambah cluster ID
        }
        
        // Update centroids
        for ($i = 0; $i < $k_value; $i++) {
            $cluster_points = array_filter($data, function($p) use($i) { 
                return end($p) == $i; 
            });
            if (count($cluster_points) > 0) {
                $avg_x = array_sum(array_column($cluster_points, 0)) / count($cluster_points);
                $avg_y = array_sum(array_column($cluster_points, 1)) / count($cluster_points);
                $centroids[$i] = [$avg_x, $avg_y];
            }
        }
    }
    
    // Hitung summary tiap cluster
    $clusters = array_count_values(array_column($data, count($data[0])-1));
    $cluster_summary = [];
    
    foreach ($clusters as $id => $count) {
        $cluster_data = array_filter($data, function($p) use($id) { 
            return end($p) == $id; 
        });
        $avg_glucose = round(array_sum(array_column($cluster_data, 0)) / count($cluster_data) * 200, 1);
        $avg_bmi = round(array_sum(array_column($cluster_data, 1)) / count($cluster_data) * 67, 1);
        $cluster_summary[$id] = ['count' => $count, 'glucose' => $avg_glucose, 'bmi' => $avg_bmi];
    }
    
    return [
        'clusters' => $clusters,
        'summary' => $cluster_summary,
        'k_value' => $k_value,
        'total' => count($data)
    ];
}
?>
