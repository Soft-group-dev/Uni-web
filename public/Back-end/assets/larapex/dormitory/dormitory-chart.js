document.addEventListener("DOMContentLoaded", () => {
    const { months, growthCounts, dormitoryNames, dormitoryStudentCounts } = window.dashboardData;

    // 1. TTJdagi talabalar o‘sishi (ApexCharts - Column chart)
    const growthOptions = {
        series: [{
            name: 'Talabalar soni',
            data: growthCounts
        }],
        chart: {
            type: 'bar', // Column chart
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
        colors: ['#007bff'],
        plotOptions: {
            bar: {
                borderRadius: 4,
                columnWidth: '50%',
            }
        },
        dataLabels: {
            enabled: false
        },
        xaxis: {
            categories: months,
            labels: {
                style: { colors: '#000' }
            }
        },
        yaxis: {
            labels: {
                style: { colors: '#000' }
            }
        },
        tooltip: {
            theme: 'light' // ensures dark text on white background
        }
    };

    const growthChart = new ApexCharts(document.querySelector("#dormitoryGrowthChart"), growthOptions);
    growthChart.render();

    // 2. Har bir TTJdagi talabalar soni (ApexCharts - RadialBar)
    const distributionOptions = {
        series: dormitoryStudentCounts,
        chart: {
            type: 'radialBar',
            height: 350,
            fontFamily: 'inherit',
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
                        label: 'Umumiy bosh joylar',
                        formatter: function (w) {
                            return w.globals.seriesTotals.reduce((a, b) => {
                                return a + b
                            }, 0)
                        }
                    }
                }
            }
        },
        labels: dormitoryNames,
        colors: [
            '#28a745', '#007bff', '#ffc107', '#dc3545', '#17a2b8', '#6c757d'
        ],
        dataLabels: {
            enabled: true,
            style: {
                colors: ['#fff']
            }
        },
        stroke: {
            show: true,
            colors: '#fff',
            width: 2
        },
        legend: {
            position: 'bottom',
            labels: { colors: '#000' }
        },
        tooltip: {
            theme: 'light'
        }
    };

    const distributionChart = new ApexCharts(document.querySelector("#dormitoryDistributionChart"), distributionOptions);
    distributionChart.render();
});
