document.addEventListener("DOMContentLoaded", function () {
    let currentMonthIndex = 2; // Mart (Ocak = 0)
    const months = ["Ocak", "Şubat", "Mart", "Nisan", "Mayıs"];
    const timesContainer = document.getElementById("times");
    const datesContainer = document.getElementById("dates");

    function renderCalendar() {
        document.getElementById("currentMonth").textContent = `${months[currentMonthIndex]} 2025`;
        datesContainer.innerHTML = "";

        for (let i = 10; i <= 20; i++) {
            let btn = document.createElement("button");
            btn.textContent = i;
            btn.classList.add("date-btn");
            btn.addEventListener("click", function () {
                selectDate(i);
            });
            datesContainer.appendChild(btn);
        }
    }

    function selectDate(day) {
        document.querySelectorAll(".date-btn").forEach(btn => btn.classList.remove("active"));
        event.target.classList.add("active");
        document.getElementById("selectedDateText").textContent = `Seçili Tarih: ${day} ${months[currentMonthIndex]}`;
        document.getElementById("selectedDate").textContent = `${day} ${months[currentMonthIndex]}`;

        renderTimes();
    }

    function renderTimes() {
        timesContainer.innerHTML = "";
        const times = ["11:00", "12:00", "13:00", "14:00", "15:00"];
        times.forEach(time => {
            let btn = document.createElement("button");
            btn.textContent = time;
            btn.classList.add("time-btn");
            btn.addEventListener("click", function () {
                selectTime(time);
            });
            timesContainer.appendChild(btn);
        });
    }

    function selectTime(time) {
        document.querySelectorAll(".time-btn").forEach(btn => btn.classList.remove("active"));
        event.target.classList.add("active");
        document.getElementById("selectedTime").textContent = time;
    }

    document.getElementById("prevMonth").addEventListener("click", function () {
        if (currentMonthIndex > 0) {
            currentMonthIndex--;
            renderCalendar();
        }
    });

    document.getElementById("nextMonth").addEventListener("click", function () {
        if (currentMonthIndex < months.length - 1) {
            currentMonthIndex++;
            renderCalendar();
        }
    });

    renderCalendar();
});
