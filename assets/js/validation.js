document.addEventListener("DOMContentLoaded", function () {
    const contactForm = document.getElementById("contactForm");

    if (!contactForm) return;

    contactForm.addEventListener("submit", function (event) {
        let isValid = true;

        // Reset elements on click
        document.querySelectorAll(".error-msg").forEach(error => {
            error.textContent = "";
            error.style.display = "none";
        });
        document.querySelectorAll("input, textarea").forEach(input => {
            input.classList.remove("input-error");
        });

        // Pull form targets cleanly
        const firstNameInput = document.getElementById("firstName");
        const lastNameInput = document.getElementById("lastName");
        const emailInput = document.getElementById("email");
        const messageInput = document.getElementById("message");

        const firstName = firstNameInput.value.trim();
        const lastName = lastNameInput.value.trim();
        const email = emailInput.value.trim();
        const message = messageInput.value.trim();

        // Validate First Name
        if (firstName === "") {
            const err = document.getElementById("firstNameErr");
            err.textContent = "First name is required.";
            err.style.display = "block";
            firstNameInput.classList.add("input-error");
            isValid = false;
        } else if (/[0-9]/.test(firstName)) {
            const err = document.getElementById("firstNameErr");
            err.textContent = "Names cannot contain numbers.";
            err.style.display = "block";
            firstNameInput.classList.add("input-error");
            isValid = false;
        }

        // Validate Last Name
        if (lastName === "") {
            const err = document.getElementById("lastNameErr");
            err.textContent = "Last name is required.";
            err.style.display = "block";
            lastNameInput.classList.add("input-error");
            isValid = false;
        } else if (/[0-9]/.test(lastName)) {
            const err = document.getElementById("lastNameErr");
            err.textContent = "Names cannot contain numbers.";
            err.style.display = "block";
            lastNameInput.classList.add("input-error");
            isValid = false;
        }

        // Validate Email
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (email === "") {
            const err = document.getElementById("emailErr");
            err.textContent = "Email is required.";
            err.style.display = "block";
            emailInput.classList.add("input-error");
            isValid = false;
        } else if (!emailPattern.test(email)) {
            const err = document.getElementById("emailErr");
            err.textContent = "Please enter a valid email address.";
            err.style.display = "block";
            emailInput.classList.add("input-error");
            isValid = false;
        }

        // Validate Message
        if (message === "") {
            const err = document.getElementById("messageErr");
            err.textContent = "Message is required.";
            err.style.display = "block";
            messageInput.classList.add("input-error");
            isValid = false;
        }

        // Cancel delivery process if markers fail checks
        if (!isValid) {
            event.preventDefault();
        }
    });
});