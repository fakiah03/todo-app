// assets/js/auth.js
document.addEventListener('DOMContentLoaded', () => {
    const registerForm = document.getElementById('register-form');

    if (registerForm) {
        registerForm.addEventListener('submit', (e) => {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm_password').value;

            if (password !== confirmPassword) {
                e.preventDefault();
                const errorContainer = document.getElementById('auth-error');
                
                if (errorContainer) {
                    // Target the span to preserve your FontAwesome icon
                    const errorSpan = errorContainer.querySelector('span');
                    if (errorSpan) {
                        errorSpan.textContent = 'Passwords do not match';
                    } else {
                        errorContainer.textContent = 'Passwords do not match';
                    }
                    errorContainer.style.display = 'block';
                } else {
                    alert('Passwords do not match');
                }
            }
        });
    }
});