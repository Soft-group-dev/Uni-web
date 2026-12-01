document.addEventListener("DOMContentLoaded", function () {

const data = window.chartData;


// Campus o‘sish grafigi
new Chart(document.getElementById("campusGrowthChart"), {

type: 'bar',

data: {
labels: data.dates,
datasets: [{
label: 'Campuslar soni',
data: data.campusCounts,
borderColor: '#007bff',
backgroundColor: 'rgba(0,123,255,0.1)',
tension: 0.4,
fill: true
}]
},

options: {
responsive: true,
plugins: { legend: { display: false } },
scales: { y: { beginAtZero: true } }
}

});



// Shahar bo‘yicha campuslar soni
new Chart(document.getElementById("cityCampusChart"), {

type: 'doughnut',

data: {
labels: data.cities,
datasets: [{
data: data.cityCampusCounts,
backgroundColor: [
'#28a745',
'#007bff',
'#ffc107',
'#dc3545',
'#6f42c1'
]
}]
},

options: {
plugins: { legend: { position: 'bottom' } }
}

});

});