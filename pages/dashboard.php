
<?php 
session_start();
if(!(isset($_SESSION['role']))){
    header("location:login.php");
}
$role = isset($_SESSION['role']) ? $_SESSION['role'] : null;
if($role === 'Cashier'){
    header("location:errorPage.php");
}
include "includes/sidebar.php"; 
require_once "php/function.php";
$membersCount = displayMembersCount();


?>

<style>
    body{
        overflow-x: hidden;
    }
    button, .mobiletoggle{
            display: none;
    } 
    aside, #mobileSidenav{
        display: none;
    }

    @media only screen and (max-width: 1199px){
        .destoptoggle{
            visibility: hidden;
        }
        button, .mobiletoggle{
            display: block;
        } 
        #mobileSidenav {
            transform: translateX(-100%);
            transition: transform 0.3s ease-in-out;
            z-index: 9999;
            width: 280px !important;
        }
        #mobileSidenav.sidenav-shown {
            display: block;
            transform: translateX(0);
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
        }
        .sidenav-backdrop {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 9998;
        }
        .mobiletoggle {
            display: block !important;
        }
        
    }

.icon-wrapper {
    flex-shrink: 0;
}

.badge {
    border-radius: 6px;
}

@media only screen and (max-width: 575px){
    .tae{
        margin-top: 24px;
    }
}
</style>

<?php
    include "./includes/side_Bar.php";
?>

<main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
  <?php include "includes/nav_bar.php";?>
    
    <div class="container-fluid py-4">
        <!-- Summary Cards -->
        <div class="row mb-4">
            <!-- Profit / Today Card -->
            <div class="col-lg-3 col-sm-6 mb-xl-0 mb-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="flex-grow-1">
                                <p class="text-uppercase text-muted mb-1" style="font-size: 0.75rem; font-weight: 600; letter-spacing: 0.5px;">Profit | Today</p>
                                <h3 class="font-weight-bold mb-0" id="today-sales" style="color: #2d3748; font-size: 1.75rem;">₱0.00</h3>
                            </div>
                            <div class="icon-wrapper" style="width: 56px; height: 56px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);">
                                <i class="fa-solid fa-peso-sign" style="font-size: 28px; color: white;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Orders / Today Card -->
            <div class="col-lg-3 col-sm-6 mb-xl-0 mb-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="flex-grow-1">
                                <p class="text-uppercase text-muted mb-1" style="font-size: 0.75rem; font-weight: 600; letter-spacing: 0.5px;">Orders | Today</p>
                                <h3 class="font-weight-bold mb-0" id="total-orders" style="color: #2d3748; font-size: 1.75rem;">0</h3>
                            </div>
                            <div class="icon-wrapper" style="width: 56px; height: 56px; background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 12px rgba(245, 87, 108, 0.3);">
                                <i class="bx bx-cart" style="font-size: 28px; color: white;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Customers / Today Card -->
            <div class="col-lg-3 col-sm-6">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="flex-grow-1">
                                <p class="text-uppercase text-muted mb-1" style="font-size: 0.75rem; font-weight: 600; letter-spacing: 0.5px;">Customers | Today</p>
                                <h3 class="font-weight-bold mb-0" id="customer_count" style="color: #2d3748; font-size: 1.75rem;">0</h3>
                            </div>
                            <div class="icon-wrapper" style="width: 56px; height: 56px; background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 12px rgba(79, 172, 254, 0.3);">
                                <i class="bx bx-user" style="font-size: 28px; color: white;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6 tae">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="flex-grow-1">
                                <p class="text-uppercase text-muted mb-1" style="font-size: 0.75rem; font-weight: 600; letter-spacing: 0.5px;">Members Count</p>
                                <h3 class="font-weight-bold mb-0" id="members-count" style="color: #2d3748; font-size: 1.75rem;">
                                    <?php 
                                    // Fetch the actual count from the result
                                    if ($membersCount) {
                                        $countData = $membersCount->fetch(PDO::FETCH_ASSOC);
                                        echo $countData['member_count'] ?? '0';
                                    } else {
                                        echo '0';
                                    }
                                    ?>
                                </h3>
                            </div>
                            <div class="icon-wrapper" style="width: 56px; height: 56px; background: linear-gradient(135deg, #d86c1eff 0%, #cc6216ff 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 12px rgba(133, 72, 29, 0.3);">
                                <i class="fa fa-users" style="font-size: 28px; color: white;" aria-hidden="true"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <!-- Sales Trend Chart -->
        <div class="row mt-4">
            <div class="col-lg-12 mb-4">
                <div class="card z-index-2">
                    <div class="card-header pb-0 bg-transparent">
                        <div class="row">
                            <div class="col col-lg-6">
                                <h6 class="mb-0">Sales Forecast</h6>
                            </div>
                            <div class="col col-lg-6">
                                <div class="dropdown" style="float: right;">
                                    <button class="btn btn-sm dropdown-toggle" type="button" id="forecastPeriodDropdown" data-bs-toggle="dropdown" aria-expanded="false" style="border:1px solid #5e3517; color: #5e3517;">
                                        Weekly
                                    </button>
                                    <ul class="dropdown-menu" aria-labelledby="forecastPeriodDropdown">
                                        <li><a class="dropdown-item forecast-period-filter" href="#" data-period="weekly">Weekly</a></li>
                                        <li><a class="dropdown-item forecast-period-filter" href="#" data-period="monthly">Monthly</a></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="card-body p-3"  style="border-top: 1px solid rgba(0, 0, 0, 0.1);">
                                <div class="chart">
                                    <canvas id="chart-forecast-sales" class="chart-canvas" height="300"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Product Sales Bar Chart -->
        <div class="row">
            <div class="col-lg-6 mb-4">
                <div class="card z-index-2">
                    <div class="card-header pb-0 bg-transparent">
                        <div class="row">
                            <div class="col col-lg-6">
                                <h6 class="mb-0">Top Selling Products</h6>
                            </div>
                            <div class="col col-lg-6">
                                <div class="dropdown" style="float: right; margin-left: 10px;">
                                    <button class="btn btn-sm dropdown-toggle" type="button" id="productPeriodDropdown" data-bs-toggle="dropdown" aria-expanded="false" style="border:1px solid #5e3517; color: #5e3517;">
                                        Monthly
                                    </button>
                                    <ul class="dropdown-menu" aria-labelledby="productPeriodDropdown">
                                        <li><a class="dropdown-item product-period-filter" href="#" data-period="weekly">Weekly</a></li>
                                        <li><a class="dropdown-item product-period-filter" href="#" data-period="monthly">Monthly</a></li>
                                        <!-- <li><a class="dropdown-item product-period-filter" href="#" data-period="annual">Annual</a></li> -->
                                    </ul>
                                </div>
                                <div class="dropdown" style="float: right;">
                                    <button class="btn btn-sm dropdown-toggle" type="button" id="productCountDropdown" data-bs-toggle="dropdown" aria-expanded="false" style="border:1px solid #5e3517; color: #5e3517;">
                                        Top 5 Items
                                    </button>
                                    <ul class="dropdown-menu" aria-labelledby="productCountDropdown">
                                        <li><a class="dropdown-item product-count-filter" href="#" data-count="5">Top 5 Items</a></li>
                                        <li><a class="dropdown-item product-count-filter" href="#" data-count="10">Top 10 Items</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-3">
                        <!-- Bar chart -->
                        <div class="chart">
                            <canvas id="chart-bar-products" class="chart-canvas" height="400"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 mb-4">
                <div class="card z-index-2">
                    <div class="card-header  pb-0 bg-transparent">
                        <h6 class="mb-0" style="padding-bottom: 17px;">Customer Distribution: Members vs Non-members</h6>
                    </div>
                    <div class="card-body p-3">
                        <div class="chart">
                            <canvas id="chart-pie-customers" class="chart-canvas" height="400"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

<!--   Core JS Files   -->
<script src="../assets/js/core/popper.min.js"></script>
<script src="../assets/js/core/bootstrap.min.js"></script>
<script src="../assets/js/plugins/perfect-scrollbar.min.js"></script>
<script src="../assets/js/plugins/smooth-scrollbar.min.js"></script>
<script src="../assets/js/plugins/chartjs.min.js"></script>
<!-- <script src="../pages/js/dashboard.js"></script> -->
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.0.0"></script>


<script>
Chart.register(ChartDataLabels);
let customerDistributionChart;


function displayClusterInsights(clusterAnalysis) {
    const insightsContainer = document.getElementById('cluster-insights');
    if (!insightsContainer) return;
    
    if (!clusterAnalysis || clusterAnalysis.length === 0) {
        insightsContainer.innerHTML = '<p class="text-muted">No cluster analysis data available.</p>';
        return;
    }
    
    let insightsHTML = '<div class="row">';
    
    clusterAnalysis.forEach((cluster, index) => {
        const clusterNames = ['High-Value Customers', 'Medium-Value Customers', 'Low-Value Customers'];
        const clusterColors = ['#4CAF50', '#FF9800', '#F44336'];
        
        insightsHTML += `
            <div class="col-md-4 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-transparent border-0 pb-0">
                        <div class="d-flex align-items-center">
                            <div class="rounded-circle me-3" style="width: 20px; height: 20px; background-color: ${clusterColors[index]}"></div>
                            <h6 class="mb-0">${clusterNames[index] || `Cluster ${index + 1}`}</h6>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="mb-2">
                            <small class="text-muted">Total Transactions</small>
                            <h5 class="mb-0">${cluster.total_customers}</h5>
                        </div>
                        <div class="row mb-2">
                            <div class="col-6">
                                <small class="text-muted">Members</small>
                                <div class="fw-bold">${cluster.member_count} (${cluster.member_percentage.toFixed(1)}%)</div>
                            </div>
                            <div class="col-6">
                                <small class="text-muted">Non-Members</small>
                                <div class="fw-bold">${cluster.non_member_count} (${cluster.non_member_percentage.toFixed(1)}%)</div>
                            </div>
                        </div>
                        <div class="mb-2">
                            <small class="text-muted">Avg Items/Transaction</small>
                            <div class="fw-bold">${cluster.avg_items_per_transaction.toFixed(1)}</div>
                        </div>
                        <div class="mb-0">
                            <small class="text-muted">Avg Transaction Value</small>
                            <div class="fw-bold">₱${cluster.avg_transaction_amount.toFixed(2)}</div>
                        </div>
                    </div>
                </div>
            </div>
        `;
    });
    
    insightsHTML += '</div>';
    insightsContainer.innerHTML = insightsHTML;
}



function updateCustomerDistributionChart() {
    fetch('php/get_customer_distribution.php')
        .then(response => response.json())
        .then(data => {
            // Use original member/non-member data for the scatter plot
            const memberData = data.member.map(point => ({
                x: point.x,
                y: point.y
            }));
            
            const nonMemberData = data.non_member.map(point => ({
                x: point.x,
                y: point.y
            }));

            if (!customerDistributionChart) {
                const ctxCustomers = document.getElementById("chart-pie-customers").getContext("2d");
                customerDistributionChart = new Chart(ctxCustomers, {
                    type: "scatter",
                    data: {
                        datasets: [
                            {
                                label: 'Non-Member',
                                data: nonMemberData,
                                backgroundColor: '#FF9800',
                                borderColor: '#ffffff',
                                borderWidth: 1,
                                pointRadius: 6,
                                pointHoverRadius: 8
                            },
                            {
                                label: 'Member',
                                data: memberData,
                                backgroundColor: '#2196F3',
                                borderColor: '#ffffff',
                                borderWidth: 1,
                                pointRadius: 6,
                                pointHoverRadius: 8
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            datalabels: {
                                display: false,
                                color: function(context) {
                                    return context.dataset.backgroundColor;
                                },
                                font: {
                                    size: 9,
                                    weight: 'bold'
                                },
                                formatter: function(value, context) {
                                    return context.dataset.label === 'Member' ? 'M' : 'NM';
                                },
                                padding: 4
                            },
                            legend: {
                                display: true,
                                position: 'top',
                                labels: {
                                    color: '#4a5568',
                                    usePointStyle: true,
                                    padding: 15,
                                    font: {
                                        size: 12,
                                        weight: '500',
                                        family: "'Inter', sans-serif"
                                    }
                                }
                            },
                            tooltip: {
                                backgroundColor: 'rgba(0, 0, 0, 0.85)',
                                titleColor: '#fff',
                                bodyColor: '#fff',
                                borderColor: 'rgba(255, 255, 255, 0.1)',
                                borderWidth: 1,
                                padding: 12,
                                cornerRadius: 8,
                                displayColors: true,
                                callbacks: {
                                    title: function(tooltipItems) {
                                        const datasetLabel = tooltipItems[0].dataset.label;
                                        return `${datasetLabel} Transaction`;
                                    },
                                    label: function(context) {
                                        const point = context.raw;
                                        return [
                                            `Items: ${point.x}`,
                                            `Amount: ₱${point.y.toLocaleString('en-US', {
                                                minimumFractionDigits: 2,
                                                maximumFractionDigits: 2
                                            })}`
                                        ];
                                    }
                                }
                            },
                            title: {
                                display: true,
                                text: 'Customer Distribution: Transaction Analysis',
                                font: {
                                    size: 16
                                },
                                padding: {
                                    bottom: 20
                                }
                            }
                        },
                        scales: {
                            y: {
                                title: {
                                    display: true,
                                    text: 'Transaction Amount (₱)'
                                },
                                beginAtZero: true,
                                grid: {
                                    drawBorder: false,
                                    color: '#f8f9fa',
                                    borderDash: [5, 5]
                                },
                                ticks: {
                                    color: '#7b809a',
                                    padding: 10,
                                    callback: function(value) {
                                        return '₱' + value.toLocaleString('en-US');
                                    }
                                }
                            },
                            x: {
                                title: {
                                    display: true,
                                    text: 'Number of Items'
                                },
                                beginAtZero: true,
                                grid: {
                                    drawBorder: false,
                                    color: '#f8f9fa',
                                    borderDash: [5, 5]
                                },
                                ticks: {
                                    color: '#7b809a',
                                    padding: 10,
                                    stepSize: 1
                                }
                            }
                        },
                        animation: {
                            duration: 1000,
                            easing: 'easeOutQuart'
                        }
                    }
                });
            } else {
                // Update existing chart data
                customerDistributionChart.data.datasets[0].data = nonMemberData;
                customerDistributionChart.data.datasets[1].data = memberData;
                customerDistributionChart.update();
            }
            
            // Display cluster insights for members vs non-members
            if (data.cluster_analysis) {
                displayClusterInsights(data.cluster_analysis);
            }
            
            // Update customer stats display
            updateCustomerStats(data);
        })
        .catch(error => {
            console.error('Error fetching customer distribution data:', error);
        });
}

function displayMemberInsights(clusterAnalysis) {
    console.log('=== MEMBER VS NON-MEMBER CLUSTER ANALYSIS ===');
    
    clusterAnalysis.forEach((cluster, index) => {
        const memberPercentage = cluster.total_customers > 0 ? 
            (cluster.member_count / cluster.total_customers * 100).toFixed(1) : 0;
        const nonMemberPercentage = cluster.total_customers > 0 ? 
            (cluster.non_member_count / cluster.total_customers * 100).toFixed(1) : 0;
        
        console.log(`
Cluster ${index + 1}:
- Total Transactions: ${cluster.total_customers}
- Members: ${cluster.member_count} (${memberPercentage}%)
- Non-Members: ${cluster.non_member_count} (${nonMemberPercentage}%)
- Avg Items per Transaction: ${cluster.avg_items_per_transaction.toFixed(1)}
- Avg Transaction Amount: ₱${cluster.avg_transaction_amount.toFixed(2)}
        `);
    });
    
    // Display insights in HTML
    const insightsContainer = document.getElementById('cluster-insights');
    if (insightsContainer) {
        let insightsHTML = '<h6>Member vs Non-Member Cluster Analysis</h6>';
        
        clusterAnalysis.forEach((cluster, index) => {
            const memberPercentage = cluster.total_customers > 0 ? 
                (cluster.member_count / cluster.total_customers * 100).toFixed(1) : 0;
            const nonMemberPercentage = cluster.total_customers > 0 ? 
                (cluster.non_member_count / cluster.total_customers * 100).toFixed(1) : 0;
            
            insightsHTML += `
                <div class="cluster-info mb-3 p-3 border rounded bg-light">
                    <strong>Cluster ${index + 1}</strong>
                    <div class="row mt-2">
                        <div class="col-md-6">
                            <small class="text-muted">Total Transactions</small><br>
                            <strong>${cluster.total_customers}</strong>
                        </div>
                        <div class="col-md-6">
                            <small class="text-muted">Avg Items</small><br>
                            <strong>${cluster.avg_items_per_transaction.toFixed(1)}</strong>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-6">
                            <small class="text-muted">Members</small><br>
                            <strong>${cluster.member_count} (${memberPercentage}%)</strong>
                        </div>
                        <div class="col-md-6">
                            <small class="text-muted">Non-Members</small><br>
                            <strong>${cluster.non_member_count} (${nonMemberPercentage}%)</strong>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-12">
                            <small class="text-muted">Avg Transaction Value</small><br>
                            <strong>₱${cluster.avg_transaction_amount.toFixed(2)}</strong>
                        </div>
                    </div>
                </div>
            `;
        });
        
        insightsContainer.innerHTML = insightsHTML;
    }
}

// Function to update customer statistics (optional - if you want to display counts)
function updateCustomerStats(data) {
    const nonMemberCount = data.non_member.length;
    const memberCount = data.member.length;
    const totalCustomers = nonMemberCount + memberCount;
    
    // You can display these stats somewhere if needed
    console.log(`Non-Members: ${nonMemberCount}, Members: ${memberCount}, Total: ${totalCustomers}`);
}

let currentForecastPeriod = 'weekly';

// Function to update sales forecast chart based on period
function updateSalesForecastChart(period = 'weekly') {
    // Update the dropdown button text
    document.querySelector('#forecastPeriodDropdown').textContent = 
        period.charAt(0).toUpperCase() + period.slice(1);
    
    // Determine the API endpoint based on period
    let apiUrl = 'php/get_sales_forecast.php';
    if (period === 'monthly') {
        apiUrl = 'php/get_sales_forecast.php?period=monthly';
    }
    
    fetch(apiUrl)
        .then(response => response.json())
        .then(data => {
            if (!data.success) {
                console.warn(data.message);
                document.getElementById('chart-forecast-sales').closest('.card').style.display = 'none';
                return;
            }

            // Extract historical and forecast data
            let historicalDates, forecastDates, chartTitle, xAxisTitle;
            let historicalLabel, forecastLabel; // New variables for dataset labels
            
            if (period === 'weekly') {
                historicalDates = data.historical.map(item => {
                    const date = new Date(item.date);
                    return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
                });
                
                forecastDates = data.forecast.map(item => {
                    const date = new Date(item.date);
                    return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
                });
                
                chartTitle = 'Actual vs Forecasted Sales (Last 7 Days + Next 7 Days)';
                xAxisTitle = 'Date';
                historicalLabel = 'Weekly Sales'; // Changed from 'Historical Sales'
                forecastLabel = 'Forecasted Weekly Sales';
            } else {
                // Monthly format
                historicalDates = data.historical.map(item => {
                    const date = new Date(item.year, item.month - 1);
                    return date.toLocaleDateString('en-US', { year: 'numeric', month: 'short' });
                });
                
                forecastDates = data.forecast.map(item => {
                    const date = new Date(item.year, item.month - 1);
                    return date.toLocaleDateString('en-US', { year: 'numeric', month: 'short' });
                });
                
                chartTitle = 'Actual vs Forecasted Sales Graph (Last 6 Months + Next 6 Months)';
                xAxisTitle = 'Month';
                historicalLabel = 'Monthly Sales'; // Changed from 'Historical Sales'
                forecastLabel = 'Forecasted Monthly Sales';
            }
            
            const historicalSales = data.historical.map(item => item.sales);
            const forecastSales = data.forecast.map(item => item.sales);
            
            // Combine dates for the chart labels
            const allDates = [...historicalDates, ...forecastDates];
            
            // Create the chart with both historical and forecast data
            const ctx = document.getElementById('chart-forecast-sales').getContext('2d');
            
            if (window.salesForecastChart) {
                window.salesForecastChart.destroy();
            }
            
            window.salesForecastChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: allDates,
                    datasets: [
                        {
                            label: historicalLabel, // Use dynamic label
                            data: [...historicalSales, ...Array(forecastSales.length).fill(null)],
                            borderColor: '#4CAF50',
                            backgroundColor: 'rgba(76, 175, 80, 0.1)',
                            fill: true,
                            tension: 0.4,
                            pointBackgroundColor: '#4CAF50',
                            pointBorderColor: '#fff',
                            pointRadius: 5,
                            pointHoverRadius: 7,
                            borderDash: []
                        },
                        {
                            label: forecastLabel, // Use dynamic label
                            data: [...Array(historicalSales.length).fill(null), ...forecastSales],
                            borderColor: '#e91e63',
                            backgroundColor: 'rgba(233, 30, 99, 0.1)',
                            fill: true,
                            tension: 0.4,
                            pointBackgroundColor: '#e91e63',
                            pointBorderColor: '#fff',
                            pointRadius: 5,
                            pointHoverRadius: 7,
                            borderDash: [5, 5]
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        datalabels: {
                            display: true,
                            color: '#333',
                            backgroundColor: 'rgba(255, 255, 255, 0.8)',
                            borderRadius: 4,
                            padding: 4,
                            font: {
                                size: 10,
                                weight: 'bold'
                            },
                            formatter: function(value) {
                                return '₱' + Math.round(value).toLocaleString();
                            }
                        },
                        title: {
                            display: true,
                            text: chartTitle,
                            font: {
                                size: 16
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return context.dataset.label + ': ₱' + context.parsed.y.toLocaleString('en-US', {
                                        minimumFractionDigits: 2,
                                        maximumFractionDigits: 2
                                    });
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Sales (₱)'
                            },
                            ticks: {
                                callback: function(value) {
                                    return '₱' + value.toLocaleString('en-US');
                                }
                            }
                        },
                        x: {
                            title: {
                                display: true,
                                text: xAxisTitle
                            }
                        }
                    }
                }
            });
        })
        .catch(error => {
            console.error('Error fetching forecast data:', error);
            document.getElementById('chart-forecast-sales').closest('.card').style.display = 'none';
        });
}


// Fallback function to create forecast-only chart
function createForecastOnlyChart(data) {
    const forecastDates = data.forecast.map(item => {
        const date = new Date(item.date);
        return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
    });
    
    const forecastSales = data.forecast.map(item => item.sales);
    
    const ctx = document.getElementById('chart-forecast-sales').getContext('2d');
    
    if (window.salesForecastChart) {
        window.salesForecastChart.destroy();
    }
    
    window.salesForecastChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: forecastDates,
            datasets: [
                {
                    label: 'Forecasted Sales',
                    data: forecastSales,
                    borderColor: '#e91e63',
                    backgroundColor: 'rgba(233, 30, 99, 0.1)',
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#e91e63',
                    pointBorderColor: '#fff',
                    pointRadius: 5,
                    pointHoverRadius: 7
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                title: {
                    display: true,
                    text: 'Forecasted Sales (Next 7 Days)',
                    font: {
                        size: 16
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return '₱' + context.parsed.y.toLocaleString('en-US', {
                                minimumFractionDigits: 2,
                                maximumFractionDigits: 2
                            });
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Sales (₱)'
                    },
                    ticks: {
                        callback: function(value) {
                            return '₱' + value.toLocaleString('en-US');
                        }
                    }
                },
                x: {
                    title: {
                        display: true,
                        text: 'Date'
                    }
                }
            }
        }
    });
}


let salesTrendChart;
let productSalesChart;

function setupMobileSidebar() {
    const mobileSidebarToggle = document.getElementById('mobileSidebarToggle');
    const mobileSidenav = document.getElementById('mobileSidenav');
    const sidenavBackdrop = document.getElementById('sidenavBackdrop');
    
    if (mobileSidebarToggle && mobileSidenav) {
        // Toggle sidebar when burger icon is clicked
        mobileSidebarToggle.addEventListener('click', function() {
            mobileSidenav.classList.add('sidenav-shown');
            sidenavBackdrop.style.display = 'block';
            document.body.style.overflow = 'hidden'; // Prevent scrolling when sidebar is open
        });
        
        // Close sidebar when backdrop is clicked
        if (sidenavBackdrop) {
            sidenavBackdrop.addEventListener('click', function() {
                mobileSidenav.classList.remove('sidenav-shown');
                sidenavBackdrop.style.display = 'none';
                document.body.style.overflow = ''; // Re-enable scrolling
            });
        }
        
        // Close sidebar when a menu item is clicked (on mobile)
        const mobileMenuLinks = mobileSidenav.querySelectorAll('.nav-link');
        mobileMenuLinks.forEach(link => {
            link.addEventListener('click', function() {
                // Only close if it's not a dropdown toggle
                if (!this.getAttribute('data-bs-toggle') || this.getAttribute('data-bs-toggle') !== 'collapse') {
                    mobileSidenav.classList.remove('sidenav-shown');
                    sidenavBackdrop.style.display = 'none';
                    document.body.style.overflow = ''; // Re-enable scrolling
                }
            });
        });
    }
}

let currentProductPeriod = 'weekly';
let currentProductCount = 5;

function updateProductSalesChart(period = 'weekly', count = 5) {
    // Update the dropdown button texts
    document.querySelector('#productPeriodDropdown').textContent = 
        period.charAt(0).toUpperCase() + period.slice(1);
    document.querySelector('#productCountDropdown').textContent = `Top ${count} Items`;
    
    // Determine the API endpoint based on period
    let apiUrl;
    if (period === 'weekly') {
        apiUrl = 'php/get_weekly_product_sales_daily.php';
    } else if (period === 'monthly') {
        apiUrl = 'php/get_product_sales.php';
    } 
    // else if (period === 'annual') {
    //     apiUrl = 'php/get_annual_product_sales.php';
    // }
    
    // Add count parameter to URL
    apiUrl += '?count=' + count;
    
    // Fetch new data
    fetch(apiUrl)
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            if (data.error) {
                console.error('Server error:', data.error);
                return;
            }

            // Prepare datasets for stacked chart
            const datasets = [];
            const colors = ['#5e3517', '#8B4513', '#A0522D', '#CD853F', '#D2691E', '#8B0000', '#A52A2A', '#B22222', '#DC143C', '#FF0000'];
            
            // Create a dataset for each product
            data.products.forEach((product, index) => {
                // Determine which sales data to use based on period
                let salesData;
                if (period === 'weekly') {
                    salesData = product.dailySales;
                } else if (period === 'monthly') {
                    salesData = product.monthlySales;
                } else if (period === 'annual') {
                    salesData = product.yearlySales;
                }
                
                datasets.push({
                    label: product.name,
                    data: salesData,
                    backgroundColor: colors[index % colors.length],
                    borderColor: colors[index % colors.length],
                    borderWidth: 1
                });
            });

            // Determine chart title and labels based on period
            let chartTitle;
            let yAxisTitle = 'Quantity Sold';
            
            if (period === 'weekly') {
                chartTitle = `Daily Product Sales`;
            } else if (period === 'monthly') {
                chartTitle = `Monthly Product Sales`;
            } else if (period === 'annual') {
                chartTitle = `Annual Product Sales (Last 5 Years)`;
            }

            // Initialize or update chart
            if (!productSalesChart) {
                const ctxProducts = document.getElementById("chart-bar-products").getContext("2d");
                
                productSalesChart = new Chart(ctxProducts, {
                    type: "bar",
                    data: {
                        labels: data.labels,
                        datasets: datasets
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            datalabels: {
                                display: false, 
                            },
                            legend: {
                                display: true,
                                position: 'top',
                                labels: {
                                    color: '#7b809a',
                                    usePointStyle: true,
                                    boxWidth: 12,
                                    padding: 20
                                }
                            },
                            tooltip: {
                                mode: 'index',
                                intersect: false,
                                callbacks: {
                                    label: function(context) {
                                        return `${context.dataset.label}: ${context.parsed.y} units`;
                                    }
                                }
                            },
                            title: {
                                display: true,
                                text: chartTitle,
                                font: {
                                    size: 16
                                },
                                padding: {
                                    top: 10,
                                    bottom: 20
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                stacked: true, // Enable stacking
                                title: {
                                    display: true,
                                    text: yAxisTitle
                                },
                                grid: {
                                    drawBorder: false,
                                    display: true,
                                    color: '#f8f9fa',
                                    borderDash: [5, 5]
                                },
                                ticks: {
                                    padding: 10,
                                    color: '#7b809a'
                                }
                            },
                            x: {
                                stacked: true, // Enable stacking
                                grid: {
                                    drawBorder: false,
                                    display: false,
                                    drawOnChartArea: false,
                                    drawTicks: false
                                },
                                ticks: {
                                    color: '#004977',
                                    padding: 10,
                                    // Auto-adjust rotation based on period
                                    maxRotation: period === 'weekly' ? 0 : 45,
                                    minRotation: period === 'weekly' ? 0 : 45
                                }
                            }
                        },
                        interaction: {
                            mode: 'index',
                            intersect: false
                        }
                    }
                });
            } else {
                // Update existing chart
                productSalesChart.data.labels = data.labels;
                productSalesChart.data.datasets = datasets;
                productSalesChart.options.plugins.title.text = chartTitle;
                
                // Update x-axis rotation based on period
                productSalesChart.options.scales.x.ticks.maxRotation = period === 'weekly' ? 0 : 45;
                productSalesChart.options.scales.x.ticks.minRotation = period === 'weekly' ? 0 : 45;
                
                productSalesChart.update();
            }
        })
        .catch(error => {
            console.error('Error fetching product sales data:', error);
        });
}



document.querySelectorAll('.product-count-filter').forEach(item => {
    item.addEventListener('click', function(e) {
        e.preventDefault();
        const count = parseInt(this.getAttribute('data-count'));
        currentProductCount = count;
        updateProductSalesChart(currentProductPeriod, currentProductCount);
    });
});


document.querySelectorAll('.product-period-filter').forEach(item => {
    item.addEventListener('click', function(e) {
        e.preventDefault();
        const period = this.getAttribute('data-period');
        currentProductPeriod = period;
        updateProductSalesChart(currentProductPeriod, currentProductCount);
    });
});

// Initialize dashboard when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    // Load weekly data by default
    setupMobileSidebar();
    // updateSalesTrendChart('weekly');
    updateProductSalesChart('weekly');
    updateCustomerDistributionChart();
    updateSalesForecastChart('weekly');


    document.querySelectorAll('.forecast-period-filter').forEach(item => {
        item.addEventListener('click', function(e) {
            e.preventDefault();
            const period = this.getAttribute('data-period');
            currentForecastPeriod = period;
            updateSalesForecastChart(period);
        });
    });

    // Add event listeners for period filters
    // document.querySelectorAll('.period-filter').forEach(item => {
    //     item.addEventListener('click', function(e) {
    //         e.preventDefault();
    //         const period = this.getAttribute('data-period');
    //         updateSalesTrendChart(period);
    //     });
    // });

    document.querySelectorAll('.product-period-filter').forEach(item => {
        item.addEventListener('click', function(e) {
            e.preventDefault();
            const period = this.getAttribute('data-period');
            updateProductSalesChart(period);
        });
    });

    // Fetch and display monthly sales data
    fetch('php/get_daily_sales.php')
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            const formattedAmount = '₱' + parseFloat(data.daily_sales || 0).toLocaleString('en-US', { // Changed from monthly_sales to daily_sales
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
            document.getElementById('today-sales').textContent = formattedAmount;
        })

    // Fetch and display order statistics
    fetch('php/get_order_stats.php')
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            // Total Orders
            const totalOrdersElement = document.getElementById('total-orders');
            if (totalOrdersElement) {
                totalOrdersElement.textContent = data.order_count ? data.order_count.toLocaleString() : '0';
            }
            
            const totalOrdersElement1 = document.getElementById('customer_count');
            // const avgOrderValueElement = document.getElementById('customer_count');
            if (totalOrdersElement1) {
                totalOrdersElement1.textContent = data.customer_count ? data.customer_count.toLocaleString() : '0';
            }
        })
        .catch(error => {
            console.error('Error fetching order stats:', error);
            const totalOrdersElement = document.getElementById('total-orders');
            const avgOrderValueElement = document.getElementById('avg-order-value');
            
            if (totalOrdersElement) totalOrdersElement.textContent = '0';
        });

    // Sidebar toggle functionality
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidenav = document.querySelector('.sidenav');
    const mainContent = document.querySelector('.main-content');
    
    if (sidebarToggle && sidenav && mainContent) {
        sidebarToggle.addEventListener('click', function() {
            // Only toggle on screens 900px and wider
            if (window.innerWidth >= 900) {
                sidenav.classList.toggle('sidenav-hidden');
                mainContent.classList.toggle('main-content-expanded');
            }
        });
    }
    
    // Handle window resize
    window.addEventListener('resize', function() {
        if (window.innerWidth < 900) {
            // Ensure sidebar is visible on smaller screens
            if (sidenav) sidenav.classList.remove('sidenav-hidden');
            if (mainContent) mainContent.classList.remove('main-content-expanded');
        }
    });
});

</script>
