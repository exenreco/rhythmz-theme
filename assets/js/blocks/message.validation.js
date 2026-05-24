document.addEventListener("DOMContentLoaded", function () {
  const form = document.querySelector(".message-custom-form");
  if (!form) return;

  const isValidEmail = (email) => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);

  // Helper: Show Error (Prevents duplicates)
  const showError = (input, message) => {
    input.style.borderColor = "red";
    // Check if error already exists for this field
    let errorText = input.parentElement.querySelector(".error");
    if (!errorText) {
      errorText = document.createElement("span");
      errorText.className = "error";
      input.parentElement.appendChild(errorText);
    }
    errorText.textContent = message;
  };

  // Helper: Clear error for a specific field
  const clearError = (input) => {
    const error = input.parentElement.querySelector(".error");
    if (error) error.remove();
    input.style.borderColor = "";
  };

  // Central Validation Function
  const validate = (isSubmitAction = false) => {
    let isValid = true;
    let firstInvalidInput = null;

    const fields = {
      fname: form.querySelector('input[name="fname"]'),
      lname: form.querySelector('input[name="lname"]'),
      email: form.querySelector('input[name="email"]'),
      message: form.querySelector('textarea[name="message"]'),
    };

    const markInvalid = (input, msg) => {
      isValid = false;
      showError(input, msg);
      if (!firstInvalidInput) firstInvalidInput = input;
    };

    // Generic check for all fields
    Object.keys(fields).forEach((key) => {
      const input = fields[key];
      if (!input) return;

      const val = input.value.trim();
      const isRequired = input.hasAttribute("required");

      // 1. Required Check
      if (isRequired && val === "") {
        markInvalid(input, "This field is required.");
      }
      // 2. Specific Email Format Check
      else if (key === "email" && val !== "" && !isValidEmail(val)) {
        markInvalid(input, "Please enter a valid email.");
      }
      // 3. If everything is fine, clear errors
      else {
        clearError(input);
      }
    });

    if (isSubmitAction && firstInvalidInput) {
      firstInvalidInput.focus();
    }

    return isValid;
  };

  // Re-validate on input/change so errors disappear as user fixes them
  form.addEventListener("input", function (e) {
    validate(false);
  });

  form.addEventListener("submit", function (e) {
    e.preventDefault();

    const isFormValid = validate(true);
    if (!isFormValid) return;

    // --- PROCEED TO AJAX (Rest of your original code) ---
    const formData = new FormData(form);
    formData.append("action", "submit_" + messageAppConfig.post_type);
    formData.append("security", messageAppConfig.nonce);

    const submitBtn = form.querySelector('button[type="submit"]');
    submitBtn.disabled = true;

    const xhr = new XMLHttpRequest();

    xhr.onload = function () {
      submitBtn.disabled = false;
      try {
        const response = JSON.parse(xhr.responseText);
        if (response.success) {
          alert(response.data.message);
          form.reset();
        } else {
          alert("Error: " + response.data.message);
        }
      } catch (err) {
        alert("Server error. Check console.");
      }
    };

    xhr.withCredentials = true;
    xhr.open("POST", messageAppConfig.ajax_url, true);
    xhr.send(formData);
  });
});
