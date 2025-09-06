import { sendRequest } from "./utils/send_reques.js";

document.addEventListener("DOMContentLoaded", function () {
    // Get the class of signup-form
    const form = document.querySelector('.signup-form');
    // Get the class of loader
    const loader = document.querySelector('.loader');

    form.addEventListener('submit', (e) => {
        e.preventDefault();

        // Set the display style of loader class into block
        loader.style.display = "block";
        // Get all value of input field then assign to the variable
        const firstName = document.getElementById('first-name').value;
        const lastName = document.getElementById('last-name').value;
        const dateBirth = document.getElementById('dob').value;
        const gender = document.getElementById('gender').value;
        const email = document.getElementById('email').value;
        const pass = document.getElementById('password').value;
        const address = document.getElementById('address').value;
        const server = "http://localhost/Website/connect/signIn.php";
        const data = { firstName, lastName, dateBirth, gender,address, email, pass };
        const method = "POST";
        
        // Perform a send request to the server
        sendRequest(method, data, server)
             // Get the response to the backend
            .then(response => {
               // After 3 seconds run this setTimeout function
                setTimeout(() => {
                    // Set the loader display to none
                    loader.style.display = "none"; 
                     // Check if the response is success
                    if (response.trim() === 'Success') {
                        // Show the success modal
                        const successModal = new bootstrap.Modal(document.getElementById("successModal"));
                        successModal.show();
                        // Get the id then attach an eventListener which is click
                        document.getElementById("successModal").addEventListener("hidden.bs.modal", function () {
                            window.location.href = "http://localhost/Website/index.php";
                        });
                    } else {
                        alert("Sign-up failed: " + response);
                    }
                }, 2000);
            })
            .catch(error => {
              // Run after 3 second
                setTimeout(() => {
                    loader.style.display = "none"; 
                    console.error("Error :", error);
                    alert("An error occurred. Please try again.");
                }, 3000); 
            });
    });
});
