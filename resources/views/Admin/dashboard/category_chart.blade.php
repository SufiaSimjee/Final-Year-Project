<div class="card shadow-sm mb-4 rounded">
    <div class="card-header bg-primary text-white">
        Products per Category
    </div>
    <div class="card-body" >
        <canvas id="categoryChart"></canvas>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        fetch("{{ route('category.chart') }}")
            .then(res => res.json())
            .then(data => {
                const ctx = document.getElementById("categoryChart").getContext("2d");
                new Chart(ctx, {
                    type: 'pie',
                    data: {
                        labels: Object.keys(data),
                        datasets: [{
                            label: 'Number of Products',
                            data: Object.values(data),
                            backgroundColor: [
                                'rgba(255, 0, 0, 0.9)', 
                                'rgba(0, 123, 255, 0.9)', 
                                'rgba(255, 206, 0, 0.9)', 
                                'rgba(0, 255, 128, 0.9)', 
                                'rgba(153, 0, 255, 0.9)', 
                                'rgba(255, 102, 0, 0.9)', 
                                'rgba(128, 128, 128, 0.9)' 
                            ],
                            borderColor: '#fff',
                            borderWidth: 2
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                position: 'bottom'
                            }
                        }
                    }
                });
            });
    });
</script>