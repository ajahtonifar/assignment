document.addEventListener("DOMContentLoaded", function () {
    const passwordInput = document.querySelector('input[name="password"]');

    if (!passwordInput) return;

    // Create a show/hide password button
    const toggleButton = document.createElement("button");
    toggleButton.type = "button";
    toggleButton.textContent = "Show";
    toggleButton.style.marginTop = "8px";
    toggleButton.style.cursor = "pointer";

    passwordInput.insertAdjacentElement("afterend", toggleButton);

    toggleButton.addEventListener("click", function () {
        if (passwordInput.type === "password") {
            passwordInput.type = "text";
            toggleButton.textContent = "Hide";
        } else {
            passwordInput.type = "password";
            toggleButton.textContent = "Show";
        }
    });

    // Password requirements
    const message = document.createElement("small");
    message.style.display = "block";
    message.style.marginTop = "8px";
    passwordInput.insertAdjacentElement("afterend", message);

    passwordInput.addEventListener("input", function () {
        const password = passwordInput.value;

        const hasLength = password.length >= 8;
        const hasSpecial = /[^A-Za-z0-9\s]/.test(password);

        if (hasLength && hasSpecial) {
            message.textContent = "Password requirements met.";
            message.style.color = "green";
        } else {
            message.textContent =
                "Use at least 8 characters and include a special character.";
            message.style.color = "red";
        }
    });
});