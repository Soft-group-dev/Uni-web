document.addEventListener("DOMContentLoaded", function () {
    const data = window.coursesChartData;
    if (!data) return;

    // 1️⃣ Kurslar o‘sish grafigi (so‘nggi 7 kun) - Column Chart
    const growthCtx = document.getElementById("coursesGrowthChart");
    if (growthCtx) {
        let maxVal = Math.max(...data.courseCounts);
        if (maxVal === 0) maxVal = 5; // ensure some height if all zeros

        const options1 = {
            series: [{
                name: "Qo‘shilgan kurslar soni",
                data: data.courseCounts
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
            colors: ['#4e73df'],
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
                max: maxVal + 2,
                tickAmount: Math.min(maxVal + 2, 5),
                labels: {
                    style: { colors: '#000' },
                    formatter: function(val) { return Math.floor(val); }
                }
            },
            tooltip: { theme: 'light' }
        };
        new ApexCharts(growthCtx, options1).render();
    }

    // 2️⃣ O‘qituvchilar bo‘yicha kurslar taqsimoti - Pie Chart
    const teacherCtx = document.getElementById("teacherCourseChart");
    if (teacherCtx) {
        const options2 = {
            series: data.teacherCourseCounts,
            chart: {
                type: 'radialBar', // RadialBar chart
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
            labels: data.teachers,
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
        new ApexCharts(teacherCtx, options2).render();
    }
});
