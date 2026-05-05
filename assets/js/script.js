let currentBookingStep = 1;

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

function showBookingStep(step) {
    const steps = document.querySelectorAll(".booking-step");
    const indicators = document.querySelectorAll(".step-indicator");

    steps.forEach(function (stepElement) {
        const stepNumber = parseInt(stepElement.dataset.step);
        stepElement.classList.toggle("d-none", stepNumber !== step);
    });

    indicators.forEach(function (indicator) {
        const indicatorStep = parseInt(indicator.dataset.step);

        indicator.classList.remove("active", "completed");

        if (indicatorStep < step) {
            indicator.classList.add("completed");
        } else if (indicatorStep === step) {
            indicator.classList.add("active");
        }
    });

    currentBookingStep = step;
    updateBookingSummary();
}

function nextBookingStep() {
    if (currentBookingStep === 1 && !validateBookingStepOne()) return;
    if (currentBookingStep === 2 && !validateBookingStepTwo()) return;
    if (currentBookingStep === 3 && !validateBookingStepThree()) return;

    if (currentBookingStep < 4) {
        showBookingStep(currentBookingStep + 1);
    }
}

function previousBookingStep() {
    if (currentBookingStep > 1) {
        showBookingStep(currentBookingStep - 1);
    }
}

function validateBookingStepOne() {
    const startDate = document.getElementById("start_date");
    const endDate = document.getElementById("end_date");
    const error = document.getElementById("step1_error");

    if (!startDate || !endDate) return true;

    const start = new Date(startDate.value);
    const end = new Date(endDate.value);

    const isValid =
        startDate.value !== "" &&
        endDate.value !== "" &&
        !isNaN(start.getTime()) &&
        !isNaN(end.getTime()) &&
        end >= start;

    if (error) error.classList.toggle("d-none", isValid);

    return isValid;
}

function validateBookingStepTwo() {
    const phone = document.getElementById("client_phone");
    const error = document.getElementById("step2_error");

    const isValid = phone && phone.value.trim() !== "";

    if (error) error.classList.toggle("d-none", isValid);

    return isValid;
}

function validateBookingStepThree() {
    const paymentMethod = document.getElementById("payment_method");
    const error = document.getElementById("step3_error");

    const isValid = paymentMethod && paymentMethod.value.trim() !== "";

    if (error) error.classList.toggle("d-none", isValid);

    return isValid;
}

function getPaymentLabel(value) {
    const paymentLabels = {
        cash: "Cash la preluare",
        card: "Card bancar",
        bank_transfer: "Transfer bancar",
        crypto: "Crypto",
        digital_wallet: "Revolut / Portofel digital"
    };

    return paymentLabels[value] || "-";
}

function calculateBookingTotals() {
    const startDate = document.getElementById("start_date");
    const endDate = document.getElementById("end_date");
    const priceInput = document.getElementById("price_per_day");

    const carPriceDisplay = document.getElementById("car_price_display");
    const carPriceSummary = document.getElementById("car_price_summary");
    const optionsPriceSummary = document.getElementById("options_price_summary");
    const finalPriceSummary = document.getElementById("final_price_summary");

    const optionCheckboxes = document.querySelectorAll(".booking-option");

    if (!startDate || !endDate || !priceInput) {
        return {
            carTotal: 0,
            optionsTotal: 0,
            finalTotal: 0
        };
    }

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

    return {
        carTotal: carTotal,
        optionsTotal: optionsTotal,
        finalTotal: finalTotal
    };
}

function updateBookingSummary() {
    calculateBookingTotals();

    const startDate = document.getElementById("start_date");
    const endDate = document.getElementById("end_date");
    const phone = document.getElementById("client_phone");
    const notes = document.getElementById("client_notes");
    const paymentMethod = document.getElementById("payment_method");

    const summaryDates = document.getElementById("summary_dates");
    const summaryPhone = document.getElementById("summary_phone");
    const summaryNotes = document.getElementById("summary_notes");
    const summaryPaymentMethod = document.getElementById("summary_payment_method");
    const summaryOptions = document.getElementById("summary_options");

    if (summaryDates && startDate && endDate) {
        summaryDates.textContent = startDate.value && endDate.value
            ? startDate.value + " - " + endDate.value
            : "-";
    }

    if (summaryPhone && phone) {
        summaryPhone.textContent = phone.value.trim() !== "" ? phone.value.trim() : "-";
    }

    if (summaryNotes && notes) {
        summaryNotes.textContent = notes.value.trim() !== "" ? notes.value.trim() : "-";
    }

    if (summaryPaymentMethod && paymentMethod) {
        summaryPaymentMethod.textContent = paymentMethod.value
            ? getPaymentLabel(paymentMethod.value)
            : "-";
    }

    if (summaryOptions) {
        summaryOptions.innerHTML = "";

        const selectedOptions = document.querySelectorAll(".booking-option:checked");

        if (selectedOptions.length === 0) {
            const li = document.createElement("li");
            li.classList.add("text-muted");
            li.textContent = "Nu ai selectat opționale.";
            summaryOptions.appendChild(li);
        } else {
            selectedOptions.forEach(function (option) {
                const li = document.createElement("li");
                const name = option.dataset.name || "Opțional";
                const price = parseFloat(option.dataset.price || 0).toFixed(2);
                li.textContent = name + " - " + price + " RON";
                summaryOptions.appendChild(li);
            });
        }
    }
}

function initBookingWizard() {
    const startDate = document.getElementById("start_date");
    const endDate = document.getElementById("end_date");
    const phone = document.getElementById("client_phone");
    const notes = document.getElementById("client_notes");
    const paymentMethod = document.getElementById("payment_method");
    const optionCheckboxes = document.querySelectorAll(".booking-option");

    if (document.querySelector(".booking-step")) {
        showBookingStep(1);
    }

    if (startDate) startDate.addEventListener("change", updateBookingSummary);
    if (endDate) endDate.addEventListener("change", updateBookingSummary);
    if (phone) phone.addEventListener("input", updateBookingSummary);
    if (notes) notes.addEventListener("input", updateBookingSummary);
    if (paymentMethod) paymentMethod.addEventListener("change", updateBookingSummary);

    optionCheckboxes.forEach(function (checkbox) {
        checkbox.addEventListener("change", updateBookingSummary);
    });
}

function initRealtimeChat() {
    const chatBox = document.getElementById("chatMessages");
    const chatForm = document.getElementById("chatForm");
    const chatInput = document.getElementById("chatMessageInput");
    const conversationInput = document.getElementById("conversation_id");

    if (!chatBox || !conversationInput) return;

    const conversationId = conversationInput.value;

    function loadMessages() {
        fetch("/car-rental-platform/chat/fetch_messages.php?conversation_id=" + conversationId)
            .then(function (response) {
                return response.text();
            })
            .then(function (html) {
                const shouldScroll =
                    chatBox.scrollTop + chatBox.clientHeight >= chatBox.scrollHeight - 80;

                chatBox.innerHTML = html;

                if (shouldScroll) {
                    chatBox.scrollTop = chatBox.scrollHeight;
                }
            });
    }

    loadMessages();
    setInterval(loadMessages, 3000);

    if (chatForm && chatInput) {
        chatForm.addEventListener("submit", function (e) {
            e.preventDefault();

            const formData = new FormData(chatForm);

            fetch("/car-rental-platform/chat/send.php", {
                method: "POST",
                body: formData
            }).then(function () {
                chatInput.value = "";
                loadMessages();
            });
        });
    }
}

document.addEventListener("DOMContentLoaded", function () {
    initBookingWizard();
    initRealtimeChat();
});