document.addEventListener("DOMContentLoaded", function () {

    const ctx = document.getElementById('progressChart');
    if (!ctx) return;

    const progressValue = ctx.getAttribute('data-progress');

    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Completed', 'Remaining'],
            datasets: [{
                data: [progressValue, 100 - progressValue],
                backgroundColor: ['#22c55e', '#e5e7eb'],
                borderWidth: 0
            }]
        },
        options: {
            cutout: '70%',
            plugins: {
                legend: { display: false }
            }
        }
    });
});