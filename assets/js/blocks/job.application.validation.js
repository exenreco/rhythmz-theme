document.addEventListener("DOMContentLoaded", function () {
  const form = document.querySelector(".job-app-custom-form");
  if (!form) return;

  const isValidEmail = (email) => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
  const isValidPhone = (phone) =>
    /^(\+\d{1,2}\s?)?\(?\d{3}\)?[\s.-]?\d{3}[\s.-]?\d{4}$/.test(phone);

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
      phone: form.querySelector('input[name="phone"]'),
      message: form.querySelector('textarea[name="message"]'),
      resume: form.querySelector('input[name="resume"]'),
    };

    // Helper to mark invalid
    const markInvalid = (input, msg) => {
      isValid = false;
      showError(input, msg);
      if (!firstInvalidInput) firstInvalidInput = input;
    };

    // 1. First Name
    if (fields.fname) {
      if (fields.fname.value.trim() === "")
        markInvalid(fields.fname, "Please enter your first name.");
      else clearError(fields.fname);
    }

    // 2. Last Name
    if (fields.lname) {
      if (fields.lname.value.trim() === "")
        markInvalid(fields.lname, "Please enter your last name.");
      else clearError(fields.lname);
    }

    // 3. Email
    if (fields.email) {
      if (fields.email.value.trim() === "")
        markInvalid(fields.email, "Please enter your email.");
      else if (!isValidEmail(fields.email.value))
        markInvalid(fields.email, "Please enter a valid email.");
      else clearError(fields.email);
    }

    // 4. Phone
    if (fields.phone) {
      const isReq = fields.phone.hasAttribute("required");
      if (isReq && fields.phone.value.trim() === "")
        markInvalid(fields.phone, "Please enter your phone number.");
      else if (
        fields.phone.value.trim() !== "" &&
        !isValidPhone(fields.phone.value)
      )
        markInvalid(fields.phone, "Invalid phone format.");
      else clearError(fields.phone);
    }

    // 5. Message
    if (fields.message && fields.message.hasAttribute("required")) {
      if (fields.message.value.trim() === "")
        markInvalid(fields.message, "Please enter a message.");
      else clearError(fields.message);
    }

    // 6. Resume
    if (fields.resume && fields.resume.hasAttribute("required")) {
      const file = fields.resume.files[0];
      const allowedExtensions = /(\.pdf|\.doc|\.docx)$/i;

      if (fields.resume.files.length === 0) {
        markInvalid(fields.resume, "Please upload your resume.");
      } else if (!allowedExtensions.exec(fields.resume.value)) {
        markInvalid(fields.resume, "Use PDF or Doc files.");
      } else if (file.size / 1024 / 1024 > 5) {
        markInvalid(fields.resume, "File too large (Max 5MB).");
      } else {
        clearError(fields.resume);
      }
    }

    // Only focus the first error during a submit attempt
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
    formData.append("action", "submit_" + jobAppConfig.post_type);
    formData.append("security", jobAppConfig.nonce);

    const progressContainer = form.querySelector(".progress-container");
    const progressBar = form.querySelector(".progress-bar");
    const progressStatus = form.querySelector(".progress-status");
    const submitBtn = form.querySelector('button[type="submit"]');

    progressContainer.style.display = "flex";
    submitBtn.disabled = true;

    const xhr = new XMLHttpRequest();
    xhr.upload.addEventListener("progress", (e) => {
      if (e.lengthComputable) {
        const percent = Math.round((e.loaded / e.total) * 100);
        progressBar.style.width = percent + "%";
        progressStatus.innerText = "Uploading: " + percent + "%";
      }
    });

    xhr.onload = function () {
      submitBtn.disabled = false;
      try {
        const response = JSON.parse(xhr.responseText);
        if (response.success) {
          alert(response.data.message);
          form.reset();
          progressContainer.style.display = "none";
        } else {
          alert("Error: " + response.data.message);
        }
      } catch (err) {
        alert("Server error. Check console.");
      }
    };

    xhr.withCredentials = true;
    xhr.open("POST", jobAppConfig.ajax_url, true);
    xhr.send(formData);
  });
});
