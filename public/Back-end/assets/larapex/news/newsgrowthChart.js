document.addEventListener("DOMContentLoaded", function () {
    const data = window.chartData;
    if (!data || !data.dates || !data.counts) {
        console.error("❌ chartData aniqlanmagan yoki noto‘g‘ri tuzilgan:", data);
        return;
    }

    const growthCtx = document.getElementById('userGrowth');
    if (growthCtx) {
        let maxVal = Math.max(...data.counts);
        if (maxVal === 0) maxVal = 5;

        const growthOptions = {
            series: [{
                name: 'Yangiliklar soni',
                data: data.counts
            }],
            chart: {
                type: 'bar',
                height: 400,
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
            colors: ['#4f46e5'],
            plotOptions: {
                bar: {
                    borderRadius: 4,
                    columnWidth: '50%',
                }
            },
            dataLabels: { enabled: false },
            xaxis: {
                categories: data.dates,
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
});
