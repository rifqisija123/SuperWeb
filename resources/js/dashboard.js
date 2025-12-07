document.addEventListener("DOMContentLoaded", () => {

    const mapElement = document.getElementById("map");
    const chartCanvas = document.getElementById("dashboardChart");
    const prevBtn = document.getElementById("prev-btn");
    const nextBtn = document.getElementById("next-btn");

    let showingMap = true;
    let chart = null;

    function toggleView() {
        showingMap = !showingMap;

        if (showingMap) {
            mapElement.classList.remove("hidden");
            chartCanvas.classList.add("hidden");
        } else {
            mapElement.classList.add("hidden");
            chartCanvas.classList.remove("hidden");

            if (!chart) {
                const ctx = chartCanvas.getContext("2d");

                chart = new Chart(ctx, {
                    type: "bar",
                    data: {
                        labels: ["Jan","Feb","Mar","Apr","Mei"],
                        datasets: [{
                            label: "Data",
                            data: [12,19,3,5,2],
                            backgroundColor: "rgba(54,162,235,0.7)"
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false
                    }
                });
            }
        }
    }

    prevBtn.addEventListener("click", toggleView);
    nextBtn.addEventListener("click", toggleView);
});
