var ctx = document.getElementById('courseChart').getContext('2d');
var courseChart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: courseCodes,
        datasets: [{
            label: 'Total Students Registered',
            data: studentCounts,
            backgroundColor: [
                'rgba(30, 144, 255, 0.8)',
                'rgba(60, 179, 113, 0.8)',
                'rgba(255, 165, 0, 0.8)',
                'rgba(255, 99, 132, 0.8)',
                'rgba(153, 102, 255, 0.8)',
                'rgba(255, 206, 86, 0.8)',
                'rgba(54, 162, 235, 0.8)'
            ],
            borderWidth: 1,
            borderRadius: 12,
            maxBarThickness: 40
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            title: {
                display: true,
                text: 'Students Registered per Course',
                color: '#fff',
                font: { size: 18, weight: 'bold' }
            },
            legend: { display: false },
            tooltip: {
                backgroundColor: '#343a40',
                titleColor: '#fff',
                bodyColor: '#fff',
                borderColor: '#fff',
                borderWidth: 1,
                padding: 8
            }
        },
        scales: {
            x: {
                title: {
                    display: true,
                    text: 'Course Code',
                    color: '#fff',
                    font: { size: 14, weight: 'bold' }
                },
                ticks: {
                    color: '#fff',
                    font: { size: 11 },
                    maxRotation: 0,
                    autoSkip: true
                },
                grid: { color: 'rgba(255,255,255,0.06)' }
            },
            y: {
                title: {
                    display: true,
                    text: 'Students',
                    color: '#fff',
                    font: { size: 14, weight: 'bold' }
                },
                ticks: {
                    color: '#fff',
                    stepSize: 1,
                    font: { size: 11 }
                },
                grid: { color: 'rgba(255,255,255,0.08)' },
                beginAtZero: true
            }
        },
        animation: {
            duration: 800,
            easing: 'easeOutQuart'
        },
        layout: {
            padding: 12
        }
    }
});
