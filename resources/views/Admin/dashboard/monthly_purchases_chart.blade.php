<div class="card shadow-sm mb-4 rounded">
    <div class="card-header bg-info text-white">
        Monthly Purchases Spend
    </div>
    <div class="card-body">
        <canvas id="spendChart"></canvas>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const labels = ["Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"];

    fetch('/dashboard/monthly-spend')
        .then(res => res.json())
        .then(data => {
            const ctx = document.getElementById("spendChart").getContext("2d");
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Spend',
                        data: Object.values(data),
                           borderColor: '#17a2b8', 
                        backgroundColor: 'rgba(13,110,253,0.2)',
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
