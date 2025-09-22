<div class="card shadow-sm mb-4 rounded">
    <div class="card-header bg-primary text-white">
        Products per Brand
    </div>
    <div class="card-body">
        <canvas id="brandChart"></canvas>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    fetch("{{ route('brand.chart') }}")
        .then(res => res.json())
        .then(data => {
            const ctx = document.getElementById("brandChart").getContext("2d");
            new Chart(ctx, {
                type: 'pie',
                data: {
                    labels: Object.keys(data),
                    datasets: [{
                        label: 'Number of Products',
                        data: Object.values(data),
                       backgroundColor: [
                            'rgba(0, 123, 255, 0.8)',   
                            'rgba(220, 53, 69, 0.8)',   
                            'rgba(255, 193, 7, 0.8)',   
                            'rgba(40, 167, 69, 0.8)',   
                            'rgba(255, 102, 0, 0.8)',   
                            'rgba(153, 102, 255, 0.8)', 
                            'rgba(0, 204, 204, 0.8)',   
                            'rgba(255, 0, 255, 0.8)'    
                        ],
                        borderColor: '#fff',
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { position: 'bottom' }
                    }
                }
            });
        });
});
</script>
