<!DOCTYPE html>
<html>
<head>
    <title>Test Chart Data</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <style>
        body { font-family: Arial; padding: 20px; }
        .container { max-width: 800px; margin: 0 auto; }
        #chartContainer { height: 400px; margin-top: 20px; }
        pre { background: #f5f5f5; padding: 15px; overflow: auto; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Test Chart Data</h1>
        
        <h2>Sample Data:</h2>
        <pre id="dataDisplay"></pre>
        
        <h2>Chart:</h2>
        <div id="chartContainer">
            <canvas id="testChart"></canvas>
        </div>
    </div>

    <script>
        // Sample test data
        const testData = {
            labels: ['CN', 'T2', 'T3', 'T4', 'T5', 'T6', 'T7'],
            examCounts: [2, 3, 1, 4, 2, 5, 3],
            averageScores: [75.5, 82.3, 68.0, 90.5, 77.8, 88.2, 85.0]
        };

        // Display data
        document.getElementById('dataDisplay').textContent = JSON.stringify(testData, null, 2);

        // Create chart
        console.log('Creating test chart...');
        console.log('Chart.js available:', typeof Chart !== 'undefined');
        
        const ctx = document.getElementById('testChart');
        console.log('Canvas element:', ctx);

        try {
            const chart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: testData.labels,
                    datasets: [{
                        label: 'Số bài thi',
                        data: testData.examCounts,
                        borderColor: '#667eea',
                        backgroundColor: 'rgba(102, 126, 234, 0.1)',
                        tension: 0.4,
                        fill: true,
                        borderWidth: 3
                    }, {
                        label: 'Điểm trung bình',
                        data: testData.averageScores,
                        borderColor: '#4ade80',
                        backgroundColor: 'rgba(74, 222, 128, 0.1)',
                        tension: 0.4,
                        fill: true,
                        borderWidth: 3,
                        yAxisID: 'y1'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            type: 'linear',
                            display: true,
                            position: 'left',
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Số bài thi'
                            }
                        },
                        y1: {
                            type: 'linear',
                            display: true,
                            position: 'right',
                            beginAtZero: true,
                            max: 100,
                            title: {
                                display: true,
                                text: 'Điểm trung bình (%)'
                            },
                            grid: {
                                drawOnChartArea: false
                            }
                        }
                    }
                }
            });
            console.log('Chart created successfully:', chart);
        } catch (error) {
            console.error('Error creating chart:', error);
            document.getElementById('chartContainer').innerHTML = 
                '<div style="color: red; padding: 20px;">ERROR: ' + error.message + '</div>';
        }
    </script>
</body>
</html>
