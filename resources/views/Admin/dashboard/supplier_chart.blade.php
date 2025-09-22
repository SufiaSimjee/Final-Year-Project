<div class="card shadow-sm mb-4 rounded">
    <div class="card-header bg-dark text-white">
        Top Suppliers This Month
    </div>
    <div class="card-body">
        <canvas id="suppliersChart"></canvas>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    fetch("{{ route('suppliers.chart') }}")
        .then(res => res.json())
        .then(data => {
            const ctx = document.getElementById("suppliersChart").getContext("2d");
            new Chart(ctx, {
                type: 'bar', 
                data: {
                    labels: Object.keys(data),
                    datasets: [{
                        label: 'Total Products Imported',
                        data: Object.values(data),
                        backgroundColor: [
                            'rgba(255, 99, 132, 0.7)',   
                            'rgba(54, 162, 235, 0.7)',  
                            'rgba(255, 206, 86, 0.7)',   
                            'rgba(75, 192, 192, 0.7)',   
                            'rgba(153, 102, 255, 0.7)',  
                            'rgba(255, 159, 64, 0.7)',   
                            'rgba(255, 0, 255, 0.7)',    
                            'rgba(0, 255, 255, 0.7)'     
                        ],
                        borderColor: '#fff',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { display: false } 
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Total Products Imported'
                            }
                        },
                        x: {
                            title: {
                                display: true,
                                text: 'Suppliers'
                            }
                        }
                    }
                }
            });
        });
});
</script>
