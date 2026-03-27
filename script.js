document.getElementById('login-form').addEventListener('submit', function(event) {
    event.preventDefault();
    // Get username and password values
    const username = document.getElementById("username").value;
    const password = document.getElementById("password").value;

    // Validate input fields
    if (username === "" || password === "") {
        alert("Please fill in both fields.");
    } else {
        // Here you can add further processing, like sending data to the server
        alert("Login successful!"); // Placeholder for successful login
        // Uncomment below to actually submit the form
        // this.submit();
    }

    // Add login functionality here
});

document.getElementById('signup-form').addEventListener('submit', function(event) {
    event.preventDefault();
    // Add signup functionality here
});
// Get the form element by ID
const bookingForm = document.getElementById('bookingForm');

// Add an event listener for form submission
bookingForm.addEventListener('submit', function(event) {
    event.preventDefault(); // Prevent the form from submitting normally

    // Get form values
    const where = document.getElementById('where').value;
    const when = document.getElementById('when').value;
    const time = document.getElementById('time').value;
    const hotel = document.getElementById('hotels').value;

    // Perform some basic validation (optional)
    if (!where || !when || !time || !hotel) {
        alert("Please fill in all the fields before booking.");
        return;
    }

    // Create a message to display the booking details
    const bookingMessage = `You have booked a stay at ${hotel} located in ${where} on ${when} at ${time}.`;
    
    // Display the booking message
    alert(bookingMessage);

    // Here you can also send data to a server, for example, using fetch()
    // fetch('your-server-endpoint', {
    //   method: 'POST',
    //   body: JSON.stringify({ where, when, time, hotel })
    // })
});
