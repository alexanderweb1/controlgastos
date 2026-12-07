document.addEventListener("DOMContentLoaded", function () {
    const contenedor = document.getElementById("contenedorGraficosFinanzas");
    if (!contenedor || typeof Chart === "undefined") {
        return;
    }

    const totalIngresos = parseFloat(contenedor.dataset.ingresos) || 0;
    const totalGastos = parseFloat(contenedor.dataset.gastos) || 0;
    const totalBalance = parseFloat(contenedor.dataset.balance) || 0;

    const ctxBarras = document.getElementById("graficoBarrasFinanzas");
    if (ctxBarras) {
        new Chart(ctxBarras, {
            type: "bar",
            data: {
                labels: ["Total Ingresos", "Total Gastos"],
                datasets: [{
                    label: "Monto ($)",
                    data: [totalIngresos, totalGastos],
                    backgroundColor: ["#28a745", "#dc3545"],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    }

    const ctxDona = document.getElementById("graficoDonaFinanzas");
    if (ctxDona) {
        new Chart(ctxDona, {
            type: "doughnut",
            data: {
                labels: ["Ingresos", "Gastos", "Disponible"],
                datasets: [{
                    data: [totalIngresos, totalGastos, totalBalance],
                    backgroundColor: ["#28a745", "#dc3545", "#ffc107"]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });
    }
});