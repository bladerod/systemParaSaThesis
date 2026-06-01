<?php
include "db.php";

/**
 * K-MEANS CLUSTERING ALGORITHM
 * Groups customers into segments based on items purchased and transaction amount
 */
function kmeansClustering($data, $k = 3, $max_iterations = 100) {
    if (empty($data) || count($data) < $k) {
        return [
            'clusters' => [],
            'centroids' => [],
            'iterations' => 0
        ];
    }
    
    // STEP 1: Initialize random centroids
    $centroids = initializeCentroids($data, $k);
    $clusters = [];
    $iterations = 0;
    $converged = false;
    
    while (!$converged && $iterations < $max_iterations) {
        // STEP 2: Assign points to nearest centroid
        $new_clusters = assignToClusters($data, $centroids);
        
        // STEP 3: Update centroids
        $new_centroids = updateCentroids($new_clusters);
        
        // STEP 4: Check for convergence
        $converged = centroidsConverged($centroids, $new_centroids);
        
        $centroids = $new_centroids;
        $clusters = $new_clusters;
        $iterations++;
    }
    
    return [
        'clusters' => $clusters,
        'centroids' => $centroids,
        'iterations' => $iterations
    ];
}

/**
 * INITIALIZE RANDOM CENTROIDS
 * Selects k random points from data as initial centroids
 */
function initializeCentroids($data, $k) {
    $centroids = [];
    $random_keys = array_rand($data, $k);
    
    if (!is_array($random_keys)) {
        $random_keys = [$random_keys];
    }
    
    foreach ($random_keys as $key) {
        $centroids[] = [
            'x' => $data[$key]['x'],
            'y' => $data[$key]['y']
        ];
    }
    
    return $centroids;
}

/**
 * ASSIGN POINTS TO NEAREST CENTROID
 * Calculates Euclidean distance and assigns points to closest centroid
 */
function assignToClusters($data, $centroids) {
    $clusters = array_fill(0, count($centroids), []);
    
    foreach ($data as $point_index => $point) {
        $min_distance = PHP_FLOAT_MAX;
        $closest_centroid = 0;
        
        foreach ($centroids as $centroid_index => $centroid) {
            $distance = euclideanDistance($point, $centroid);
            
            if ($distance < $min_distance) {
                $min_distance = $distance;
                $closest_centroid = $centroid_index;
            }
        }
        
        $clusters[$closest_centroid][] = [
            'point' => $point,
            'distance' => $min_distance
        ];
    }
    
    return $clusters;
}

/**
 * CALCULATE EUCLIDEAN DISTANCE
 * Distance between two points in 2D space
 */
function euclideanDistance($point1, $point2) {
    $dx = $point1['x'] - $point2['x'];
    $dy = $point1['y'] - $point2['y'];
    
    return sqrt($dx * $dx + $dy * $dy);
}

/**
 * UPDATE CENTROIDS
 * Recalculates centroids as mean of all points in cluster
 */
function updateCentroids($clusters) {
    $new_centroids = [];
    
    foreach ($clusters as $cluster_index => $cluster) {
        if (empty($cluster)) {
            // If cluster is empty, keep previous centroid or randomize
            continue;
        }
        
        $sum_x = 0;
        $sum_y = 0;
        $count = count($cluster);
        
        foreach ($cluster as $cluster_point) {
            $sum_x += $cluster_point['point']['x'];
            $sum_y += $cluster_point['point']['y'];
        }
        
        $new_centroids[] = [
            'x' => $sum_x / $count,
            'y' => $sum_y / $count
        ];
    }
    
    return $new_centroids;
}

/**
 * CHECK CENTROID CONVERGENCE
 * Determines if centroids have stopped moving significantly
 */
function centroidsConverged($old_centroids, $new_centroids, $threshold = 0.001) {
    if (count($old_centroids) != count($new_centroids)) {
        return false;
    }
    
    foreach ($old_centroids as $i => $old_centroid) {
        $distance = euclideanDistance($old_centroid, $new_centroids[$i]);
        if ($distance > $threshold) {
            return false;
        }
    }
    
    return true;
}

/**
 * PERFORM CUSTOMER SEGMENTATION
 * Applies k-means clustering to identify customer segments
 */
function performCustomerSegmentation($member_data, $non_member_data) {
    // Combine all data for clustering
    $all_data = array_merge($member_data, $non_member_data);
    
    if (empty($all_data)) {
        return [];
    }
    
    // Determine optimal k (number of clusters) - using 3 as default for small/medium/high
    $k = min(3, count($all_data));
    
    // Perform k-means clustering
    $clustering_result = kmeansClustering($all_data, $k);
    
    // Analyze clusters
    $cluster_analysis = analyzeClusters($clustering_result['clusters'], $member_data, $non_member_data);
    
    return $cluster_analysis;
}

/**
 * ANALYZE CLUSTERS
 * Provides insights about each cluster including member/non-member composition
 */
function analyzeClusters($clusters, $member_data, $non_member_data) {
    $analysis = [];
    
    foreach ($clusters as $cluster_index => $cluster_points) {
        if (empty($cluster_points)) {
            continue;
        }
        
        $member_count = 0;
        $non_member_count = 0;
        $total_items = 0;
        $total_amount = 0;
        
        foreach ($cluster_points as $cluster_point) {
            $point = $cluster_point['point'];
            
            // Count members vs non-members
            if ($point['customer_type'] === 'Member') {
                $member_count++;
            } else {
                $non_member_count++;
            }
            
            $total_items += $point['x'];
            $total_amount += $point['y'];
        }
        
        $total_customers = count($cluster_points);
        
        $analysis[] = [
            'cluster_id' => $cluster_index + 1,
            'total_customers' => $total_customers,
            'member_count' => $member_count,
            'non_member_count' => $non_member_count,
            'avg_items_per_transaction' => $total_items / $total_customers,
            'avg_transaction_amount' => $total_amount / $total_customers,
            'member_percentage' => ($member_count / $total_customers) * 100,
            'non_member_percentage' => ($non_member_count / $total_customers) * 100
        ];
    }
    
    // Sort clusters by average transaction amount (high to low)
    usort($analysis, function($a, $b) {
        return $b['avg_transaction_amount'] <=> $a['avg_transaction_amount'];
    });
    
    return $analysis;
}

/**
 * CALCULATE PEARSON CORRELATION COEFFICIENT
 * Measures the strength and direction of linear relationship between items and amount
 */
function calculateCorrelation($data) {
    $n = count($data);
    if ($n < 2) return 0;
    
    $sum_x = 0; $sum_y = 0;
    $sum_xy = 0; $sum_x2 = 0; $sum_y2 = 0;
    
    foreach ($data as $point) {
        $x = $point['x']; // Total quantity
        $y = $point['y']; // Transaction amount
        
        $sum_x += $x;
        $sum_y += $y;
        $sum_xy += $x * $y;
        $sum_x2 += $x * $x;
        $sum_y2 += $y * $y;
    }
    
    // Pearson correlation formula
    $numerator = ($n * $sum_xy) - ($sum_x * $sum_y);
    $denominator = sqrt(($n * $sum_x2 - $sum_x * $sum_x) * ($n * $sum_y2 - $sum_y * $sum_y));
    
    if ($denominator == 0) return 0;
    
    return $numerator / $denominator;
}

/**
 * CALCULATE DESCRIPTIVE STATISTICS
 * Provides measures of central tendency and dispersion for both variables
 */
function calculateDescriptiveStats($data) {
    if (empty($data)) {
        return [
            'count' => 0,
            'items_mean' => 0, 'items_median' => 0, 'items_std' => 0,
            'amount_mean' => 0, 'amount_median' => 0, 'amount_std' => 0,
            'items_range' => 0, 'amount_range' => 0
        ];
    }
    
    $items = array_column($data, 'x');
    $amounts = array_column($data, 'y');
    
    sort($items);
    sort($amounts);
    
    $n = count($data);
    $mid = floor($n / 2);
    
    return [
        'count' => $n,
        'items_mean' => array_sum($items) / $n,
        'items_median' => ($n % 2 == 0) ? ($items[$mid - 1] + $items[$mid]) / 2 : $items[$mid],
        'items_std' => calculateStandardDeviation($items),
        'amount_mean' => array_sum($amounts) / $n,
        'amount_median' => ($n % 2 == 0) ? ($amounts[$mid - 1] + $amounts[$mid]) / 2 : $amounts[$mid],
        'amount_std' => calculateStandardDeviation($amounts),
        'items_range' => max($items) - min($items),
        'amount_range' => max($amounts) - min($amounts)
    ];
}

/**
 * CALCULATE STANDARD DEVIATION
 * Measures the dispersion or spread of the data
 */
function calculateStandardDeviation($array) {
    $n = count($array);
    if ($n < 2) return 0;
    
    $mean = array_sum($array) / $n;
    $variance = 0.0;
    
    foreach ($array as $value) {
        $variance += pow($value - $mean, 2);
    }
    
    return sqrt($variance / ($n - 1)); // Sample standard deviation
}

/**
 * COMPARE MEMBER VS NON-MEMBER GROUPS
 * Statistical comparison between the two customer segments
 */
function compareGroups($member_data, $non_member_data) {
    $member_stats = calculateDescriptiveStats($member_data);
    $non_member_stats = calculateDescriptiveStats($non_member_data);
    
    return [
        'mean_difference_items' => $member_stats['items_mean'] - $non_member_stats['items_mean'],
        'mean_difference_amount' => $member_stats['amount_mean'] - $non_member_stats['amount_mean'],
        'percentage_difference_items' => $non_member_stats['items_mean'] > 0 ? 
            (($member_stats['items_mean'] - $non_member_stats['items_mean']) / $non_member_stats['items_mean'] * 100) : 0,
        'percentage_difference_amount' => $non_member_stats['amount_mean'] > 0 ? 
            (($member_stats['amount_mean'] - $non_member_stats['amount_mean']) / $non_member_stats['amount_mean'] * 100) : 0
    ];
}

/**
 * CALCULATE FREQUENCY DISTRIBUTION
 * Groups transactions into meaningful ranges for analysis
 */
function calculateFrequencyDistribution($data) {
    if (empty($data)) return [];
    
    // Define ranges for items and amounts
    $item_ranges = [
        '1-5_items' => 0,
        '6-10_items' => 0,
        '11-20_items' => 0,
        '21+_items' => 0
    ];
    
    $amount_ranges = [
        'low_amount' => 0,      // 0-500
        'medium_amount' => 0,   // 501-1500
        'high_amount' => 0,     // 1501+
    ];
    
    foreach ($data as $point) {
        // Categorize by total quantity
        if ($point['x'] <= 5) {
            $item_ranges['1-5_items']++;
        } elseif ($point['x'] <= 10) {
            $item_ranges['6-10_items']++;
        } elseif ($point['x'] <= 20) {
            $item_ranges['11-20_items']++;
        } else {
            $item_ranges['21+_items']++;
        }
        
        // Categorize by transaction amount
        if ($point['y'] <= 500) {
            $amount_ranges['low_amount']++;
        } elseif ($point['y'] <= 1500) {
            $amount_ranges['medium_amount']++;
        } else {
            $amount_ranges['high_amount']++;
        }
    }
    
    return [
        'item_distribution' => $item_ranges,
        'amount_distribution' => $amount_ranges
    ];
}

/**
 * GENERATE BUSINESS INSIGHTS
 * Translates statistical findings into actionable business insights
 */
function generateBusinessInsights($analysis, $member_count, $non_member_count) {
    $insights = [];
    
    $member_stats = $analysis['descriptive_stats']['member'];
    $non_member_stats = $analysis['descriptive_stats']['non_member'];
    $comparative = $analysis['comparative'];
    $correlation = $analysis['correlation'];
    
    // Insight 1: Customer behavior comparison
    if ($comparative['mean_difference_amount'] > 0) {
        $insights[] = "Members spend " . abs(round($comparative['percentage_difference_amount'], 1)) . "% more on average than non-members.";
    } else {
        $insights[] = "Non-members spend " . abs(round($comparative['percentage_difference_amount'], 1)) . "% more on average than members.";
    }
    
    // Insight 2: Basket size comparison
    if ($comparative['mean_difference_items'] > 0) {
        $insights[] = "Members purchase " . abs(round($comparative['mean_difference_items'], 1)) . " more items on average per transaction.";
    } else {
        $insights[] = "Non-members purchase " . abs(round($comparative['mean_difference_items'], 1)) . " more items on average per transaction.";
    }
    
    // Insight 3: Spending consistency
    if ($member_stats['amount_std'] < $non_member_stats['amount_std']) {
        $insights[] = "Members show more consistent spending patterns than non-members.";
    } else {
        $insights[] = "Non-members show more consistent spending patterns than members.";
    }
    
    // Insight 4: Relationship strength between items and amount
    $member_corr_strength = abs($correlation['member']);
    $non_member_corr_strength = abs($correlation['non_member']);
    
    if ($member_corr_strength > 0.7) {
        $insights[] = "Strong correlation between number of items and total amount for members.";
    } elseif ($member_corr_strength > 0.3) {
        $insights[] = "Moderate correlation between number of items and total amount for members.";
    } else {
        $insights[] = "Weak correlation between number of items and total amount for members.";
    }
    
    // Insight 5: Customer base composition
    $total_customers = $member_count + $non_member_count;
    $member_percentage = ($member_count / $total_customers) * 100;
    $insights[] = "Members represent " . round($member_percentage, 1) . "% of the customer base.";
    
    return $insights;
}

/**
 * CALCULATE TOTAL QUANTITY FROM ORDER JSON
 * Properly sums up the quantity for each product in the order
 */
function calculateTotalQuantity($order_data) {
    $total_quantity = 0;
    
    if (is_array($order_data)) {
        foreach ($order_data as $item) {
            // Handle different possible JSON structures
            if (isset($item['quantity'])) {
                $total_quantity += (int)$item['quantity'];
            } elseif (isset($item['qty'])) {
                $total_quantity += (int)$item['qty'];
            } elseif (isset($item['amount'])) {
                $total_quantity += (int)$item['amount'];
            }
            // If no quantity field found, count as 1
            else {
                $total_quantity += 1;
            }
        }
    }
    
    return $total_quantity;
}

/**
 * BIVARIATE DESCRIPTIVE STATISTICS ANALYSIS
 * Analyzes the relationship between number of items (x) and transaction amount (y)
 * for members vs non-members
 */
function bivariateAnalysis($member_data, $non_member_data) {
    $analysis = [];
    
    // ANALYSIS 1: CORRELATION ANALYSIS - Relationship between items and amount
    $analysis['correlation'] = [
        'member' => calculateCorrelation($member_data),
        'non_member' => calculateCorrelation($non_member_data)
    ];
    
    // ANALYSIS 2: DESCRIPTIVE STATISTICS - Central tendency and dispersion
    $analysis['descriptive_stats'] = [
        'member' => calculateDescriptiveStats($member_data),
        'non_member' => calculateDescriptiveStats($non_member_data)
    ];
    
    // ANALYSIS 3: COMPARATIVE ANALYSIS - Member vs Non-member differences
    $analysis['comparative'] = compareGroups($member_data, $non_member_data);
    
    // ANALYSIS 4: FREQUENCY DISTRIBUTION - How transactions are distributed
    $analysis['frequency_distribution'] = [
        'member' => calculateFrequencyDistribution($member_data),
        'non_member' => calculateFrequencyDistribution($non_member_data)
    ];
    
    // ANALYSIS 5: K-MEANS CLUSTERING - Customer segmentation
    $analysis['cluster_analysis'] = performCustomerSegmentation($member_data, $non_member_data);
    
    return $analysis;
}

try {
    // STEP 1: FETCH TRANSACTION DATA FROM DATABASE
    $sql = "SELECT 
                t.transact_id,
                CASE 
                    WHEN t.members_id IS NULL OR t.members_id = 0 THEN 'Non-Member' 
                    ELSE 'Member' 
                END as customer_type,
                t.total as transaction_amount,
                t.`order` as order_data
            FROM transactiontb t
            WHERE t.status = 0
            AND t.total > 0
            ORDER BY t.transact_id DESC
            LIMIT 1000";

    $stmt = $conn->prepare($sql);
    $stmt->execute();
    
    $member_data = [];
    $non_member_data = [];

    // STEP 2: PROCESS DATABASE RESULTS
    if ($stmt->rowCount() > 0) {
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            // Parse JSON order data
            $order_data = json_decode($row['order_data'], true);
            
            // Calculate total quantity by summing up all item quantities
            $total_quantity = calculateTotalQuantity($order_data);
            
            // Only include valid transactions with items
            if ($total_quantity > 0) {
                $point = [
                    'x' => (int)$total_quantity,               // Total quantity (x-axis)
                    'y' => (float)$row['transaction_amount'],  // Transaction amount (y-axis)
                    'customer_type' => $row['customer_type'],  // Member or Non-Member
                    'transact_id' => $row['transact_id']       // Transaction ID for reference
                ];
                
                // Separate into member/non-member arrays
                if ($row['customer_type'] === 'Member') {
                    $member_data[] = $point;
                } else {
                    $non_member_data[] = $point;
                }
            }
        }
    }

    // STEP 3: PERFORM BIVARIATE DESCRIPTIVE STATISTICS ANALYSIS
    $statistical_analysis = bivariateAnalysis($member_data, $non_member_data);
    
    // STEP 4: GENERATE BUSINESS INSIGHTS
    $business_insights = generateBusinessInsights(
        $statistical_analysis, 
        count($member_data), 
        count($non_member_data)
    );

    // STEP 5: PREPARE FINAL RESPONSE DATA
    $response = [
        'member' => $member_data,           // Member data for scatter plot
        'non_member' => $non_member_data,   // Non-member data for scatter plot
        'statistical_analysis' => $statistical_analysis, // Bivariate statistics
        'business_insights' => $business_insights,       // Actionable insights
        'cluster_analysis' => $statistical_analysis['cluster_analysis'], // K-means clusters
        'summary' => [
            'total_members' => count($member_data),
            'total_non_members' => count($non_member_data),
            'total_transactions' => count($member_data) + count($non_member_data),
            'total_quantity_members' => array_sum(array_column($member_data, 'x')),
            'total_quantity_non_members' => array_sum(array_column($non_member_data, 'x'))
        ],
        'labels' => ['Non-Member', 'Member'],
        'values' => [count($non_member_data), count($member_data)]
    ];

    header('Content-Type: application/json');
    echo json_encode($response);

} catch (PDOException $e) {
    // ERROR HANDLING: Return empty data with error message
    $errorData = [
        'member' => [],
        'non_member' => [],
        'statistical_analysis' => [],
        'business_insights' => [],
        'cluster_analysis' => [],
        'summary' => [
            'total_members' => 0, 
            'total_non_members' => 0, 
            'total_transactions' => 0,
            'total_quantity_members' => 0,
            'total_quantity_non_members' => 0
        ],
        'labels' => ['Non-Member', 'Member'],
        'values' => [0, 0],
        'error' => 'Database error: ' . $e->getMessage()
    ];
    
    header('Content-Type: application/json');
    echo json_encode($errorData);
}
?>