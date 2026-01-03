document.addEventListener("DOMContentLoaded", function () {
    const saveBtn = document.getElementById("saveCalendarBtn");
    const form = document.getElementById("calendarForm");

    if (!saveBtn || !form) {
        console.error("Save button or form not found");
        return;
    }

    saveBtn.addEventListener("click", function () {
        console.log("Save button clicked");
        
        // Collect all form data
        const formData = new FormData(form);
        
        // Also collect all checkbox states
        document.querySelectorAll('.day-checkbox').forEach(checkbox => {
            if (!checkbox.checked) {
                // Add hidden input for unchecked checkboxes
                const hiddenInput = document.createElement('input');
                hiddenInput.type = 'hidden';
                hiddenInput.name = checkbox.name;
                hiddenInput.value = '0';
                form.appendChild(hiddenInput);
                setTimeout(() => form.removeChild(hiddenInput), 100);
            }
        });

        fetch("save_calendar.php", {
            method: "POST",
            body: formData
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            console.log("Response:", data);
            if (data.status === 'success') {
                alert("✅ " + data.message);
                // Optional: redirect or refresh
                // window.location.reload();
            } else {
                alert("❌ " + data.message);
            }
        })
        .catch(error => {
            console.error("Fetch error:", error);
            alert("❌ Save failed: " + error.message);
        });
    });
});