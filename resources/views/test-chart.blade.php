<!DOCTYPE html>
<html>
<head>
    <title>Test Chart</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
</head>
<body>
    <h1>Test Chart Data</h1>
    
    <h2>PHP Data:</h2>
    <pre>{{ json_encode($chartData, JSON_PRETTY_PRINT) }}</pre>
    
    <h2>Chart:</h2>
    <div style="width: 800px; height: 400px;">
        <canvas id="myChart"></canvas>
    </div>
    
    <script>
        const data = @json($chartData);
        console.log('Data:', data);
        
        if (data && data['7days']) {
            const ctx = document.getElementById('myChart');
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: data['7days'].labels,
                    datasets: [{
                        label: 'Exam Counts',
                        data: data['7days'].examCounts,
                        borderColor: '#667eea',
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false
                }
            });
        } else {
            document.body.innerHTML += '<p style="color: red;">NO DATA!</p>';
        }
    </script>
</body>
</html>
