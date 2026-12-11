(function () {
    document.querySelectorAll('[data-newsletter-form]').forEach(function (form) {
        const email = form.querySelector('input[name="email"]');
        const button = form.querySelector('button[type="submit"]');
        const feedback = form.querySelector('[data-newsletter-feedback]');

        if (!email || !button || !feedback) {
            return;
        }

        function showMessage(message, type) {
            feedback.textContent = message;
            feedback.className = 'small mt-2 text-' + type;
            feedback.setAttribute('role', type === 'danger' ? 'alert' : 'status');
            feedback.hidden = false;
        }

        form.addEventListener('submit', async function (event) {
            event.preventDefault();
            feedback.hidden = true;
            email.removeAttribute('aria-invalid');
            form.setAttribute('aria-busy', 'true');
            button.disabled = true;
            const buttonText = button.textContent;
            button.textContent = 'Subscribing...';

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: new FormData(form),
                    credentials: 'same-origin'
                });
                const result = await response.json().catch(function () {
                    return {};
                });

                if (!response.ok) {
                    const emailErrors = result.errors && result.errors.email;
                    const message = (Array.isArray(emailErrors) && emailErrors[0])
                        || result.message
                        || 'We could not subscribe this email. Please check it and try again.';
                    email.setAttribute('aria-invalid', 'true');
                    showMessage(message, 'danger');
                    return;
                }

                showMessage(result.message || 'Thank you for subscribing', result.status === 'warning' ? 'warning' : 'success');
                email.value = '';
            } catch (error) {
                showMessage('We could not submit your subscription right now. Please try again.', 'danger');
            } finally {
                form.removeAttribute('aria-busy');
                button.disabled = false;
                button.textContent = buttonText;
            }
        });
    });
})();
