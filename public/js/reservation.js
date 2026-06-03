flatpickr("#checkin", {
    dateFormat: "Y-m-d",
    minDate: "today",
    onChange: function(selectedDates, dateStr, instance) {
        let checkout = document.getElementById('checkout');
        checkout._flatpickr.set('minDate', dateStr);
    }
});
flatpickr("#checkout", {
    dateFormat: "Y-m-d",
    minDate: "today"
});

