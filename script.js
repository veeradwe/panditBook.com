document.getElementById('bookingForm').addEventListener('submit', function(e) {
    const phone = document.querySelector('input[name="phone"]').value;
    if(phone.length < 10) {
        alert("Please enter a valid phone number.");
        e.preventDefault();
    }
});