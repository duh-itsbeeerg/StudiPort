/* ================================
   Utility: Prevent Double Submit
================================ */
function disableButton(btn) {
    btn.disabled = true;
    btn.style.opacity = "0.6";
    btn.style.cursor = "not-allowed";
}

/* ================================
   Register Page: Validate Passwords
================================ */
function validateRegisterForm() {
    const pass = document.getElementById("password");
    const confirm = document.getElementById("confirm_password");

    if (!pass || !confirm) return true; // Not on register.php

    if (pass.value !== confirm.value) {
        alert("Passwords do not match.");
        return false;
    }
    return true;
}

/* ================================
   Reset Password: Validate Passwords
================================ */
function validateResetForm() {
    const pass = document.getElementById("password");
    const confirm = document.getElementById("confirm_password");

    if (!pass || !confirm) return true;

    if (pass.value !== confirm.value) {
        alert("Passwords do not match.");
        return false;
    }
    return true;
}

/* ================================
   Attach Validation to Forms
================================ */
document.addEventListener("DOMContentLoaded", () => {
    
    // REGISTER FORM
    const registerForm = document.getElementById("registerForm");
    if (registerForm) {
        registerForm.addEventListener("submit", function(e) {
            if (!validateRegisterForm()) {
                e.preventDefault();
                return;
            }
            disableButton(registerForm.querySelector("button[type='submit']"));
        });
    }

    // RESET PASSWORD FORM
    const resetForm = document.querySelector("form[action='update_password.php']");
    if (resetForm) {
        resetForm.addEventListener("submit", function(e) {
            if (!validateResetForm()) {
                e.preventDefault();
                return;
            }
            disableButton(resetForm.querySelector("button[type='submit']"));
        });
    }

    // LOGIN FORM - disable button after clicking
    const loginForm = document.getElementById("loginForm");
    if (loginForm) {
        loginForm.addEventListener("submit", function() {
            disableButton(loginForm.querySelector("button[type='submit']"));
        });
    }

});

/* ================================
   Notifications
================================ */
function toggleNotif() {
  const box = document.getElementById('notifBox');
  box.style.display = box.style.display === 'none' ? 'block' : 'none';
}

function loadNotifications() {
  fetch('../backend/get_notifications.php')
    .then(res => res.json())
    .then(data => {
      const list = document.getElementById('notifList');
      const count = document.getElementById('notifCount');
      list.innerHTML = '';
      let unread = 0;

      data.notifications.forEach(n => {
        if (!n.is_read) unread++;
        list.innerHTML += `<li>${n.message}<br><small>${new Date(n.created_at).toLocaleString()}</small></li>`;
      });

      count.textContent = unread > 0 ? unread : '';
    });
}

document.addEventListener('DOMContentLoaded', loadNotifications);