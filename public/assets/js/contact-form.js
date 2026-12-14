(function () {
    const phoneInput = document.querySelector('[data-digits-only]');

    if (!phoneInput) {
        return;
    }

    phoneInput.addEventListener('input', function () {
        phoneInput.value = phoneInput.value.replace(/\D/g, '').slice(0, 10);
    });
})();
