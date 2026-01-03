<?php
session_start();
if (isset($_GET['success'])) {
    echo "<script>alert('Calendar saved successfully!');</script>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Add Work Calendar</title>
  <link rel="stylesheet" href="style.css">

  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 p-4">

<form id="calendarForm" method="POST">

<div class="max-w-6xl mx-auto p-6 calendar-card">
  <h2 class="text-xl font-semibold mb-4">Add Work Calendar</h2>

  <!-- Half Day Toggle -->
  <div class="mb-6">
    <label class="inline-flex items-center gap-2">
      <input type="checkbox" id="halfDayToggle" name="half_day" value="1">
      Half working day & half weekend
    </label>
  </div>

  <!-- Calendar Table -->
  <div class="overflow-x-auto">
    <table class="w-full border-separate border-spacing-2">
      <thead>
        <tr>
          <th></th>
          <th>All</th>
          <th>1st</th>
          <th>2nd</th>
          <th>3rd</th>
          <th>4th</th>
          <th>5th</th>
        </tr>
      </thead>

      <tbody>
        <?php
        $days = ["Sunday","Monday","Tuesday","Wednesday","Thursday","Friday","Saturday"];
        $weeks = ["all","1st","2nd","3rd","4th","5th"];

        foreach ($days as $day) {
          echo "<tr>";
          echo "<td class='font-medium'>$day</td>";

          foreach ($weeks as $week) {
            echo "
            <td class='text-center'>
              <input type='checkbox'
                class='day-checkbox'
                name='calendar[$day][$week][work]'
                value='1'>

              <select
                name='calendar[$day][$week][half]'
                class='half-dropdown hidden mt-1 w-full text-sm border border-gray-300 rounded px-1 py-0.5'>
                <option value='Full Day'>Full Day</option>
                <option value='1st Half'>1st Half</option>
                <option value='2nd Half'>2nd Half</option>
              </select>
            </td>";
          }
          echo "</tr>";
        }
        ?>
      </tbody>
    </table>
  </div>

  <!-- Buttons -->
  <div class="flex justify-end gap-3 mt-6">
    <button type="reset" class="px-4 py-2 border rounded">
      Cancel
    </button>

    <button
      type="button"
      id="saveCalendarBtn"
      class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
      Save
    </button>
  </div>
</div>
</form>

<!-- Half-day toggle -->
<script>
const toggle = document.getElementById("halfDayToggle");
toggle.addEventListener("change", () => {
  document.querySelectorAll(".half-dropdown").forEach(select => {
    select.classList.toggle("hidden", !toggle.checked);
  });
});
</script>

<!-- AJAX Save -->
<script src="save.js"></script>

</body>
</html>
