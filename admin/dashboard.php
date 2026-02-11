<?php require '../includes/auth.php'; ?>
<h2>Dashboard Administrador</h2>

<!-- Gráfica con Chart.js -->
<canvas id="ventasChart" width="400" height="200"></canvas>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('ventasChart');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Enero', 'Febrero', 'Marzo', 'Abril'],
        datasets: [{
            label: 'Ventas ($)',
            data: [45000, 68000, 52000, 89000],
            backgroundColor: 'rgba(54, 162, 235, 0.6)'
        }]
    },
    options: { responsive: true }
});
</script>
