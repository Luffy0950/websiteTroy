// === FORM TOGGLE LOGIC ===
function showForm(formId) {
  const loginForm = document.getElementById('login-form');
  const registerForm = document.getElementById('register-form');

  if (loginForm && registerForm) {
    if (formId === 'register-form') {
      loginForm.classList.remove('active');
      registerForm.classList.add('active');
    } else {
      registerForm.classList.remove('active');
      loginForm.classList.add('active');
    }
  }
}

document.addEventListener("DOMContentLoaded", function () {
  // === CALENDAR LOGIC ===

  let events = JSON.parse(localStorage.getItem("calendarEvents")) || {};

  const monthYear = document.getElementById("monthYear");
  const dates = document.getElementById("dates");
  const prevBtn = document.getElementById("prev");
  const nextBtn = document.getElementById("next");
  const modal = document.getElementById("eventModal");
  const modalDate = document.getElementById("modalDate");
  const eventText = document.getElementById("eventText");
  const eventInput = document.getElementById("eventInput");
  const saveEvent = document.getElementById("saveEvent");
  const closeModal = document.getElementById("closeModal");

  let currentDate = new Date();
  let selectedDate = "";

  function renderCalendar(date) {
    const year = date.getFullYear();
    const month = date.getMonth();
    const firstDay = new Date(year, month, 1);
    const lastDate = new Date(year, month + 1, 0).getDate();
    const startDay = firstDay.getDay();

    const today = new Date();
    monthYear.innerText = `${date.toLocaleString("default", { month: "long" })} ${year}`;
    dates.innerHTML = "";

    for (let i = 0; i < startDay; i++) {
      const emptyDiv = document.createElement("div");
      dates.appendChild(emptyDiv);
    }

    for (let day = 1; day <= lastDate; day++) {
      const isToday =
        day === today.getDate() &&
        month === today.getMonth() &&
        year === today.getFullYear();

      const dateStr = `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;

      const dayDiv = document.createElement("div");
      dayDiv.className = isToday ? "today" : "";
      dayDiv.dataset.date = dateStr;
      dayDiv.textContent = day;

      dayDiv.addEventListener("click", () => openModal(dateStr));

      dates.appendChild(dayDiv);
    }
  }

  function openModal(date) {
    selectedDate = date;
    modalDate.textContent = `Event on ${date}`;
    eventText.textContent = events[date] || "No events.";
    eventInput.value = events[date] || "";
    modal.style.display = "block";
  }

  function closeModalFn() {
    modal.style.display = "none";
  }

  if (closeModal) {
    closeModal.addEventListener("click", closeModalFn);
  }

  window.addEventListener("click", (e) => {
    if (e.target === modal) {
      closeModalFn();
    }
  });

  if (saveEvent) {
    saveEvent.addEventListener("click", () => {
      const val = eventInput.value.trim();
      if (val) {
        events[selectedDate] = val;
        localStorage.setItem("calendarEvents", JSON.stringify(events));
        closeModalFn();
        renderCalendar(currentDate);
      }
    });
  }

  if (prevBtn) {
    prevBtn.addEventListener("click", () => {
      currentDate.setMonth(currentDate.getMonth() - 1);
      renderCalendar(currentDate);
    });
  }

  if (nextBtn) {
    nextBtn.addEventListener("click", () => {
      currentDate.setMonth(currentDate.getMonth() + 1);
      renderCalendar(currentDate);
    });
  }

  renderCalendar(currentDate);
});
