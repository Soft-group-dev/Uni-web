document.addEventListener('DOMContentLoaded', function () {
    const data = window.grantChartData;
    if (!data) return;

    // 1) Grant turlari bo'yicha (column)
    const typeEl = document.getElementById('grantTypeChart');
    if (typeEl) {
        new ApexCharts(typeEl, {
            series: [{
                name: 'Talabalar',
                data: data.grantTypeCounts
            }],
            chart: {
                type: 'bar',
                height: 360,
                fontFamily: 'inherit',
                animations: { enabled: true, easing: 'easeinout', speed: 800 }
            },
            plotOptions: {
                bar: {
                    borderRadius: 4,
                    columnWidth: '25%',
                    endingShape: 'rounded'
                }
            },
            dataLabels: { enabled: false },
            xaxis: {
                categories: data.grantTypeLabels,
                labels: { style: { colors: '#000' } }
            },
            yaxis: {
                labels: { style: { colors: '#000' } },
                title: { text: 'Talabalar soni' }
            },
            colors: ['#4e73df'],
            tooltip: { theme: 'light' }
        }).render();
    }

    // 2) Grant statuslari bo'yicha (radialBar)
    const statusEl = document.getElementById('grantStatusChart');
    if (statusEl) {
        new ApexCharts(statusEl, {
            series: data.grantStatusCounts,
            chart: {
                type: 'radialBar',
                height: 360,
                fontFamily: 'inherit',
                animations: { enabled: true, easing: 'easeinout', speed: 800 }
            },
            plotOptions: {
                radialBar: {
                    dataLabels: {
                        name: { fontSize: '18px' },
                        value: { fontSize: '16px' },
                        total: {
                            show: true,
                            label: 'Jami',
                            formatter: function (w) {
                                return w.globals.seriesTotals.reduce((a, b) => a + b, 0);
                            }
                        }
                    }
                }
            },
            labels: data.grantStatusLabels,
            colors: ['#198754', '#e74a3b', '#0d6efd', '#6c757d'],
            legend: {
                position: 'bottom',
                labels: { colors: '#000' }
            },
            tooltip: { theme: 'light' }
        }).render();
    }
});
