document.addEventListener("DOMContentLoaded", function () {
    const data = window.chartData;
    if (!data || !data.categories || !data.categoryCounts) return;

    const ctx = document.getElementById("newsChart");
    if (ctx) {
        const pieOptions = {
            series: data.categoryCounts,
            chart: {
                type: 'radialBar',
                height: 300,
                fontFamily: 'inherit',
                animations: {
                    enabled: true,
                    easing: 'easeinout',
                    speed: 800,
                    animateGradually: { enabled: true, delay: 150 },
                    dynamicAnimation: { enabled: true, speed: 350 }
                }
            },
            plotOptions: {
                radialBar: {
                    dataLabels: {
                        name: {
                            fontSize: '22px',
                        },
                        value: {
                            fontSize: '16px',
                        },
                        total: {
                            show: true,
                            label: 'Total',
                            formatter: function (w) {
                                return w.globals.seriesTotals.reduce((a, b) => {
                                    return a + b
                                }, 0)
                            }
                        }
                    }
                }
            },
            labels: data.categories,
            colors: [
                '#4e73df', '#1cc88a', '#36b9cc', '#f6c23e',
                '#e74a3b', '#858796', '#9b59b6', '#fd7e14',
                '#2e59d9', '#17a673', '#2c9faf', '#f4b619',
                '#c0392b', '#6c757d', '#8e44ad', '#e67e22',
                '#5a5c69', '#20c997', '#00bcd4', '#f39c12'
            ],
            dataLabels: {
                enabled: true,
                style: { colors: ['#fff'] }
            },
            stroke: {
                show: true,
                colors: '#ffffff',
                width: 2
            },
            legend: {
                position: 'bottom',
                labels: { colors: '#000' }
            },
            tooltip: { theme: 'light' }
        };
        new ApexCharts(ctx, pieOptions).render();
    }
});
