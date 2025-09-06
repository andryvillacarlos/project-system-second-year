import { sendRequest } from "./utils/send_reques.js";

const loader = document.querySelector('.loader');
const loginForm = document.querySelector('.login-form');

loginForm.addEventListener('submit', async (e) => {
    e.preventDefault();

    loader.style.display = "block"; 
    const email = document.getElementById('email').value;
    const pass = document.getElementById('password').value;

    const server = "http://localhost/Website/connect/login.php";
    const data = { email, pass };
    const method = "POST";

    try {
        const response = await sendRequest(method, data, server);
        const trimmedResponse = response.trim();

      
        setTimeout(() => {
            loader.style.display = "none";

            if (trimmedResponse === "Admin") {
                window.location.href = "http://localhost/Website/pages/Admin/admin_landing_page.php";
            } else if (trimmedResponse === "User") {
                window.location.href = "http://localhost/Website/pages/User/user_landing_page.php";
            } else {
                alert("Incorrect email or password. Please try again.");
            }
        }, 2000);
    } catch (error) {
       
        setTimeout(() => {
            loader.style.display = "none";
            alert("An error occurred while logging in. Please try again.");
            console.error("Error:", error);
        }, 2000);
    }
});
