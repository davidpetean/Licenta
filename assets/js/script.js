function togglePassword(fieldId, button) {
    const input = document.getElementById(fieldId);
    const icon = button.querySelector("i");

    if (!input || !icon) return;

    if (input.type === "password") {
        input.type = "text";
        icon.classList.remove("bi-eye");
        icon.classList.add("bi-eye-slash");
    } else {
        input.type = "password";
        icon.classList.remove("bi-eye-slash");
        icon.classList.add("bi-eye");
    }
}

function validatePassword() {
    const passwordInput = document.getElementById("password");
    if (!passwordInput) return;

    const password = passwordInput.value;

    const lengthRule = document.getElementById("length-rule");
    const upperRule = document.getElementById("upper-rule");
    const numberRule = document.getElementById("number-rule");
    const specialRule = document.getElementById("special-rule");

    const hasMinLength = password.length >= 8;
    const hasUppercase = /[A-Z]/.test(password);
    const hasNumber = /[0-9]/.test(password);
    const hasSpecial = /[^a-zA-Z0-9]/.test(password);

    updateRule(lengthRule, hasMinLength, "Minim 8 caractere");
    updateRule(upperRule, hasUppercase, "Cel puțin o literă mare");
    updateRule(numberRule, hasNumber, "Cel puțin o cifră");
    updateRule(specialRule, hasSpecial, "Cel puțin un caracter special");
}

function updateRule(element, isValid, text) {
    if (!element) return;

    if (isValid) {
        element.textContent = "✓ " + text;
        element.classList.remove("text-danger");
        element.classList.add("text-success");
    } else {
        element.textContent = "× " + text;
        element.classList.remove("text-success");
        element.classList.add("text-danger");
    }
}

document.addEventListener("DOMContentLoaded", function () {
    const startDate = document.getElementById("start_date");
    const endDate = document.getElementById("end_date");
    const priceInput = document.getElementById("price_per_day");

    const totalDisplay = document.getElementById("total_price_display");
    const carPriceDisplay = document.getElementById("car_price_display");
    const carPriceSummary = document.getElementById("car_price_summary");
    const optionsPriceSummary = document.getElementById("options_price_summary");
    const finalPriceSummary = document.getElementById("final_price_summary");

    const optionCheckboxes = document.querySelectorAll(".booking-option");

    if (!startDate || !endDate || !priceInput) {
        return;
    }

    function calculateBookingTotal() {
        const start = new Date(startDate.value);
        const end = new Date(endDate.value);
        const pricePerDay = parseFloat(priceInput.value);

        let carTotal = 0;
        let optionsTotal = 0;

        if (!isNaN(start.getTime()) && !isNaN(end.getTime()) && end >= start && !isNaN(pricePerDay)) {
            const diffTime = end - start;
            const diffDays = Math.floor(diffTime / (1000 * 60 * 60 * 24)) + 1;
            carTotal = diffDays * pricePerDay;
        }

        optionCheckboxes.forEach(function (checkbox) {
            if (checkbox.checked) {
                optionsTotal += parseFloat(checkbox.dataset.price || 0);
            }
        });

        const finalTotal = carTotal + optionsTotal;

        if (totalDisplay) {
            totalDisplay.value = carTotal > 0 ? carTotal.toFixed(2) + " RON" : "";
        }

        if (carPriceDisplay) {
            carPriceDisplay.value = carTotal > 0 ? carTotal.toFixed(2) + " RON" : "";
        }

        if (carPriceSummary) {
            carPriceSummary.textContent = carTotal.toFixed(2) + " RON";
        }

        if (optionsPriceSummary) {
            optionsPriceSummary.textContent = optionsTotal.toFixed(2) + " RON";
        }

        if (finalPriceSummary) {
            finalPriceSummary.textContent = finalTotal.toFixed(2) + " RON";
        }
    }

    startDate.addEventListener("change", calculateBookingTotal);
    endDate.addEventListener("change", calculateBookingTotal);

    optionCheckboxes.forEach(function (checkbox) {
        checkbox.addEventListener("change", calculateBookingTotal);
    });
});