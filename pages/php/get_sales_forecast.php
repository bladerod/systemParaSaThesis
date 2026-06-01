<?php
include "db.php";

header('Content-Type: application/json');

date_default_timezone_set('Asia/Manila');

$period = isset($_GET['period']) ? $_GET['period'] : 'weekly';

if ($period === 'weekly') {
    // Get sales data from the last 7 days for historical data (aligned with get_sales_data.php)
    $historicalQuery = "SELECT 
                DATE(CONVERT_TZ(date, '+00:00', '+08:00')) as sale_date, 
                SUM(total) as daily_sales 
              FROM transactiontb 
              WHERE date >= DATE_SUB(CONVERT_TZ(CURDATE(), '+00:00', '+08:00'), INTERVAL 6 DAY)
              AND `status` = 0
              GROUP BY DATE(CONVERT_TZ(date, '+00:00', '+08:00'))
              ORDER BY sale_date";

    $stmt = $conn->prepare($historicalQuery);
    $stmt->execute();
    $historicalResult = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $historicalData = [];
    
    // Create default data for the last 7 days in Philippine time
    $defaultSales = [];
    for ($i = 6; $i >= 0; $i--) {
        $date = date('Y-m-d', strtotime("-$i days"));
        $defaultSales[$date] = 0;
    }

    // Update with actual data
    foreach ($historicalResult as $row) {
        $date = $row['sale_date'];
        $defaultSales[$date] = (float)$row['daily_sales'];
    }

    // Convert to the required format
    foreach ($defaultSales as $date => $sales) {
        $historicalData[] = [
            'date' => $date,
            'sales' => $sales
        ];
    }

    // Get additional data for forecasting (last 30 days excluding the last 7 days)
    $forecastQuery = "SELECT 
                DATE(CONVERT_TZ(date, '+00:00', '+08:00')) as sale_date, 
                SUM(total) as daily_sales 
              FROM transactiontb 
              WHERE date >= DATE_SUB(CONVERT_TZ(CURDATE(), '+00:00', '+08:00'), INTERVAL 30 DAY) 
                AND date < DATE_SUB(CONVERT_TZ(CURDATE(), '+00:00', '+08:00'), INTERVAL 7 DAY)
              AND `status` = 0
              GROUP BY DATE(CONVERT_TZ(date, '+00:00', '+08:00'))
              ORDER BY sale_date";

    $stmt = $conn->prepare($forecastQuery);
    $stmt->execute();
    $forecastResult = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $forecastTrainingData = [];
    foreach ($forecastResult as $row) {
        $forecastTrainingData[] = [
            'date' => $row['sale_date'],
            'sales' => (float)$row['daily_sales']
        ];
    }

    // Combine all data for forecasting model (last 30 days total)
    $allTrainingData = array_merge($forecastTrainingData, $historicalData);

    // Prepare data for linear regression
    $dayNumbers = [];
    $sales = [];

    foreach ($allTrainingData as $index => $data) {
        $dayNumbers[] = $index; // Use index as day number (0, 1, 2, ...)
        $sales[] = $data['sales'];
    }

    
    if (count($dayNumbers) >= 2) {

        $n = count($dayNumbers);
        $sumX = array_sum($dayNumbers);
        $sumY = array_sum($sales);
        $sumXY = 0;
        $sumX2 = 0;
        
        for ($i = 0; $i < $n; $i++) {
            $sumXY += $dayNumbers[$i] * $sales[$i];
            $sumX2 += $dayNumbers[$i] * $dayNumbers[$i];
        }
        
        // Calculate slope (m) and intercept (b)
        $m = ($n * $sumXY - $sumX * $sumY) / ($n * $sumX2 - $sumX * $sumX);
        $b = ($sumY - $m * $sumX) / $n;
        
        // Generate forecast for next 7 days
        $forecast = [];
        $today = new DateTime('now', new DateTimeZone('Asia/Manila'));
        
        for ($i = 1; $i <= 7; $i++) {
            $nextDay = $n + $i - 1; // Continue the sequence
            $predictedSales = $m * $nextDay + $b;
            
            // Ensure sales don't go negative
            $predictedSales = max(0, $predictedSales);
            
            $nextDate = clone $today;
            $nextDate->modify("+$i days");
            
            $forecast[] = [
                'date' => $nextDate->format('Y-m-d'),
                'sales' => round($predictedSales, 2)
            ];
        }
        
        echo json_encode([
            'success' => true,
            'historical' => $historicalData,
            'forecast' => $forecast,
            'equation' => "y = " . round($m, 2) . "x + " . round($b, 2)
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Not enough data for forecasting',
            'historical' => $historicalData,
            'forecast' => []
        ]);
    }
} else {
    $historicalQuery = "SELECT 
                DATE_FORMAT(date, '%Y-%m') AS month,
                SUM(total) AS monthly_sales
              FROM transactiontb
              WHERE `status` = 0
              GROUP BY DATE_FORMAT(date, '%Y-%m')
              ORDER BY month DESC
              LIMIT 12"; // Last 12 months exactly like get_monthly_sales_data.php
    
    $stmt = $conn->prepare($historicalQuery);
    $stmt->execute();
    $historicalResult = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $historicalData = [];
    
    // Process data exactly like get_monthly_sales_data.php
    $tempData = [];
    foreach ($historicalResult as $row) {
        $tempData[] = [
            'year' => (int)date('Y', strtotime($row['month'] . '-01')),
            'month' => (int)date('n', strtotime($row['month'] . '-01')),
            'sales' => (float)$row['monthly_sales']
        ];
    }
    
    // Reverse to show oldest first (EXACTLY like get_monthly_sales_data.php)
    $historicalData = array_reverse($tempData);

    // Get additional data for forecasting (older data beyond the 12 months)
    // Let's get up to 24 months of older data for better forecasting
    $forecastQuery = "SELECT 
                DATE_FORMAT(date, '%Y-%m') AS month,
                SUM(total) AS monthly_sales
              FROM transactiontb
              WHERE `status` = 0
              AND date < (SELECT MIN(STR_TO_DATE(CONCAT(month, '-01'), '%Y-%m-%d')) 
                         FROM (SELECT DATE_FORMAT(date, '%Y-%m') AS month
                               FROM transactiontb 
                               WHERE `status` = 0 
                               ORDER BY date DESC 
                               LIMIT 12) AS recent_months)
              GROUP BY DATE_FORMAT(date, '%Y-%m')
              ORDER BY month DESC
              LIMIT 24"; // Get up to 24 months of older data
    
    $stmt = $conn->prepare($forecastQuery);
    $stmt->execute();
    $forecastResult = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $forecastTrainingData = [];
    foreach ($forecastResult as $row) {
        $forecastTrainingData[] = [
            'year' => (int)date('Y', strtotime($row['month'] . '-01')),
            'month' => (int)date('n', strtotime($row['month'] . '-01')),
            'sales' => (float)$row['monthly_sales']
        ];
    }

    // Reverse the forecast training data to be chronological
    $forecastTrainingData = array_reverse($forecastTrainingData);

    // Combine all data for forecasting model (older data + recent 12 months)
    $allTrainingData = array_merge($forecastTrainingData, $historicalData);

    // Prepare data for linear regression
    $monthNumbers = [];
    $sales = [];

    foreach ($allTrainingData as $index => $data) {
        $monthNumbers[] = $index; // Use index as month number (0, 1, 2, ...)
        $sales[] = $data['sales'];
    }

    // If we have enough data points, perform linear regression
    if (count($monthNumbers) >= 2) {
        // Calculate linear regression (y = mx + b)
        $n = count($monthNumbers);
        $sumX = array_sum($monthNumbers);
        $sumY = array_sum($sales);
        $sumXY = 0;
        $sumX2 = 0;
        
        for ($i = 0; $i < $n; $i++) {
            $sumXY += $monthNumbers[$i] * $sales[$i];
            $sumX2 += $monthNumbers[$i] * $monthNumbers[$i];
        }
        
        // Calculate slope (m) and intercept (b)
        $m = ($n * $sumXY - $sumX * $sumY) / ($n * $sumX2 - $sumX * $sumX);
        $b = ($sumY - $m * $sumX) / $n;
        
        // Generate forecast for next 6 months
        $forecast = [];
        
        // Start from the last month in historical data
        $lastHistorical = end($historicalData);
        $currentYear = $lastHistorical['year'];
        $currentMonth = $lastHistorical['month'];
        
        for ($i = 1; $i <= 6; $i++) {
            $nextMonth = $n + $i - 1; // Continue the sequence
            $predictedSales = $m * $nextMonth + $b;
            
            // Ensure sales don't go negative
            $predictedSales = max(0, $predictedSales);
            
            // Calculate forecast month and year
            $forecastMonth = $currentMonth + $i;
            $forecastYear = $currentYear;
            
            if ($forecastMonth > 12) {
                $forecastMonth -= 12;
                $forecastYear++;
            }
            
            $forecast[] = [
                'year' => $forecastYear,
                'month' => $forecastMonth,
                'sales' => round($predictedSales, 2)
            ];
        }
        
        echo json_encode([
            'success' => true,
            'historical' => $historicalData,
            'forecast' => $forecast,
            'equation' => "y = " . round($m, 2) . "x + " . round($b, 2),
            'training_data_count' => count($allTrainingData)
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Not enough data for monthly forecasting',
            'historical' => $historicalData,
            'forecast' => [],
            'training_data_count' => count($allTrainingData)
        ]);
    }
}
?>