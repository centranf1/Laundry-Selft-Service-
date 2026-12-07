import Chart from 'chart.js/auto';

const canvas = document.querySelector('#revenue-chart');

if (canvas) {
    const labels = JSON.parse(canvas.dataset.labels ?? '[]');
    const values = JSON.parse(canvas.dataset.values ?? '[]');
    const styles = getComputedStyle(document.documentElement);
    const accent = styles.getPropertyValue('--color-accent').trim();
    const secondary = styles.getPropertyValue('--color-text-secondary').trim();

    new Chart(canvas, {
        type: 'bar',
        data: {
            labels,
            datasets: [{
                label: 'Pendapatan dibayar (Rp)',
                data: values,
                backgroundColor: accent,
                borderRadius: 8,
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: (context) => `Rp ${new Intl.NumberFormat('id-ID').format(context.parsed.y)}`,
                    },
                },
            },
            scales: {
                x: {
                    ticks: { color: secondary },
                    grid: { display: false },
                },
                y: {
                    beginAtZero: true,
                    ticks: {
                        color: secondary,
                        callback: (value) => `Rp ${new Intl.NumberFormat('id-ID').format(value)}`,
                    },
                },
            },
        },
    });
}
