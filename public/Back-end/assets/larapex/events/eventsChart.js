document.addEventListener("DOMContentLoaded", function () {
    // 🔹 1) O‘sish grafigi (Bar chart)
    const growthCtx = document.getElementById('eventGrowthChart');
    if (growthCtx) {
        let maxVal = Math.max(...eventData.dailyCounts);
        if (maxVal === 0) maxVal = 5;

        const growthOptions = {
            series: [{
                name: 'Tadbirlar soni',
                data: eventData.dailyCounts
            }],
            chart: {
                type: 'bar',
                height: 350,
                fontFamily: 'inherit',
                toolbar: { show: false },
                animations: {
                    enabled: true,
                    easing: 'easeinout',
                    speed: 800,
                    animateGradually: { enabled: true, delay: 150 },
                    dynamicAnimation: { enabled: true, speed: 350 }
                }
            },
            colors: ['#4e73df'],
            plotOptions: {
                bar: {
                    borderRadius: 4,
                    columnWidth: '25%',
                    endingShape: 'rounded'
                }
            },
            dataLabels: { enabled: false },
            xaxis: {
                categories: eventData.dates,
                labels: { style: { colors: '#000' } }
            },
            yaxis: {
                min: 0,
                max: maxVal + 1,
                tickAmount: Math.min(maxVal + 1, 5),
                labels: {
                    style: { colors: '#000' },
                    formatter: function(val) { return Math.floor(val); }
                }
            },
            tooltip: { theme: 'light' }
        };
        new ApexCharts(growthCtx, growthOptions).render();
    }

    // 🔹 2) Kategoriyalar taqsimoti (RadialBar chart)
    const categoryCtx = document.getElementById('eventCategoryChart');
    if (categoryCtx) {
        const categoryOptions = {
            series: eventData.categoryCounts,
            chart: {
                type: 'radialBar',
                height: 350,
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
            labels: eventData.categories,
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
        new ApexCharts(categoryCtx, categoryOptions).render();
    }
});

                '#5a5c69', '#20c997', '#00bcd4', '#f39c12',
                '#ff4757', '#7f8c8d', '#a29bfe', '#ffa502',

                '#3b82f6', '#10b981', '#14b8a6', '#facc15',
                '#dc2626', '#9ca3af', '#7c3aed', '#ea580c'
            ],
            borderRadius: 8
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'bottom', labels: { color: '#000' } },
            tooltip: {
                backgroundColor: '#1e293b',
                titleColor: '#000',
                bodyColor: '#000'
            }
        }
    }
});
