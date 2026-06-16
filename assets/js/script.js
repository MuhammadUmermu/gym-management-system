/**
 * Iron Temple Gym - Core Client-Side Validation Engine
 * File Location: assets/js/main.js
 */

document.addEventListener('DOMContentLoaded', function () {
    'use strict';

    // 1. Fetch all forms that need custom Bootstrap validation states
    const forms = document.querySelectorAll('.needs-validation');

    // Loop over forms and prevent submission if validation metrics fail
    Array.from(forms).forEach(form => {
        form.addEventListener('submit', event => {
            
            // Password dynamic measurement check (Specific to registration form)
            const passwordInput = document.getElementById('reg_password');
            if (passwordInput && passwordInput.value.trim().length < 8) {
                passwordInput.setCustomValidity('Invalid span index length.');
                event.preventDefault();
                event.stopPropagation();
            } else if (passwordInput) {
                passwordInput.setCustomValidity('');
            }

            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }

            form.classList.add('was-validated');
        }, false);
    });

    // 2. Real-time Password structural evaluations event listener
    const regPassword = document.getElementById('reg_password');
    if (regPassword) {
        regPassword.addEventListener('input', function() {
            if (this.value.trim().length < 8) {
                this.classList.add('is-invalid');
            } else {
                this.classList.remove('is-invalid');
                this.classList.add('is-valid');
            }
        });
    }
});