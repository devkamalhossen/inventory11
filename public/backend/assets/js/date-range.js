
const dateRangeSelect = document.getElementById("date-range");
const customDropdown = document.querySelector('.custom-dropdown');
const startDateInput = document.getElementById("custom-start-date");
const endDateInput = document.getElementById("custom-end-date");

dateRangeSelect.addEventListener("change", function () {
      let selectedValue = this.value;
      let today = new Date();
      let startDate, endDate;

      if (selectedValue === "custom") {
            customDropdown.style.display = "block"; // Show custom date dropdown
            return;
      } else {
            customDropdown.style.display = "none"; // Hide if another option is selected
      }

      switch (selectedValue) {
            case "today":
                  startDate = formatDate(today);
                  endDate = formatDate(today);
                  break;
            case "this_week":
                  startDate = formatDate(getWeekStart(today));
                  endDate = formatDate(today);
                  break;
            case "last_week":
                  let lastWeekStart = new Date(getWeekStart(today));
                  lastWeekStart.setDate(lastWeekStart.getDate() - 7);
                  let lastWeekEnd = new Date(lastWeekStart);
                  lastWeekEnd.setDate(lastWeekStart.getDate() + 6);
                  startDate = formatDate(lastWeekStart);
                  endDate = formatDate(lastWeekEnd);
                  break;
            case "this_month":
                  startDate = formatDate(new Date(today.getFullYear(), today.getMonth(), 1));
                  endDate = formatDate(today);
                  break;
            case "last_month":
                  let lastMonthStart = new Date(today.getFullYear(), today.getMonth() - 1, 1);
                  let lastMonthEnd = new Date(today.getFullYear(), today.getMonth(), 0);
                  startDate = formatDate(lastMonthStart);
                  endDate = formatDate(lastMonthEnd);
                  break;
            default:
                  return;
      }

      // Update the select box display text dynamically
      this.options[0].text = `${startDate} - ${endDate}`;
      this.selectedIndex = 0;
});

// Hide custom dropdown when clicking outside
document.addEventListener("click", function (event) {
      if (!dateRangeSelect.contains(event.target) && !customDropdown.contains(event.target)) {
            customDropdown.style.display = "none";
      }
});

function formatDate(date) {
      return date.toISOString().split("T")[0];
}

function getWeekStart(date) {
      let d = new Date(date);
      d.setDate(d.getDate() - d.getDay());
      return d;
}

