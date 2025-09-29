<div class="card shadow-sm mb-4 rounded">
    <div class="card-header bg-success text-white">
        Monthly Sales Revenue
    </div>
    <div class="card-body">
        <canvas id="salesChart"></canvas>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const labels = ["Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"];

    fetch('/dashboard/monthly-revenue')
        .then(res => res.json())
        .then(data => {
            const ctx = document.getElementById("salesChart").getContext("2d");
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Revenue',
                        data: Object.values(data),
                        borderColor: 'green',               
                        backgroundColor: 'rgba(0,128,0,0.2)',
                        fill: true,
                        tension: 0.3
                    }]
                },
                options: {
                    responsive: true,
                    plugins: { legend: { display: true } }
                }
            });
        });
});
</script>
