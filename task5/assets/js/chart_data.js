// Chart.js configuration
const ctx = document.getElementById("adminChart").getContext("2d");
const data = {
  labels: ["Users", "Jobs", "Applications"],
  datasets: [{
    label: "JobQuest Stats",
    data: [totalUsers, totalJobs, totalApps],
    backgroundColor: ["#007bff", "#28a745", "#ffc107"]
  }]
};
const config = {
  type: "bar",
  data: data,
  options: { responsive: true, scales: { y: { beginAtZero: true } } }
};
new Chart(ctx, config);
