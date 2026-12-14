(function () {
    const phoneInput = document.getElementById('phone');
    const emailInput = document.getElementById('email');
    const countryCodeInput = document.getElementById('country_code');
    const phoneCountryInput = document.getElementById('phone_country');
    const countryCodeLabel = document.getElementById('country-code-label');
    const phoneError = document.getElementById('phone-error');
    const emailError = document.getElementById('email-error');

    if (!phoneInput || !emailInput || !phoneInput.form || !phoneError || !emailError) {
        return;
    }

    function updateEmailValidation() {
        emailInput.setCustomValidity('');
        const invalid = emailInput.value !== '' && !emailInput.validity.valid;
        const message = invalid ? 'Enter a valid email address, for example name@example.com.' : '';
        emailInput.setCustomValidity(message);
        emailInput.classList.toggle('is-invalid', invalid);
        emailError.textContent = message;
    }

    function updatePhoneValidation() {
        const digits = phoneInput.value.replace(/\D/g, '').slice(0, 10);
        if (phoneInput.value !== digits) {
            phoneInput.value = digits;
        }

        phoneInput.setCustomValidity('');
        const invalid = phoneInput.value !== '' && !/^[0-9]{10}$/.test(phoneInput.value);
        const message = invalid ? 'Enter exactly 10 digits for your phone number.' : '';
        phoneInput.setCustomValidity(message);
        phoneInput.classList.toggle('is-invalid', invalid);
        phoneError.textContent = message;
    }

    emailInput.addEventListener('input', updateEmailValidation);
    emailInput.addEventListener('blur', updateEmailValidation);
    phoneInput.addEventListener('input', updatePhoneValidation);
    phoneInput.addEventListener('blur', updatePhoneValidation);

    if (countryCodeInput && phoneCountryInput && typeof window.intlTelInput === 'function') {
        const previousDialCode = countryCodeInput.value.replace(/^\+/, '');
        const countries = window.intlTelInput.getCountryData();
        const matchingCountry = countries.find(function (country) {
            return country.iso2 === phoneCountryInput.value;
        }) || countries.find(function (country) {
            return country.dialCode === previousDialCode;
        });

        const phoneInputPlugin = window.intlTelInput(phoneInput, {
            initialCountry: matchingCountry ? matchingCountry.iso2 : 'in',
            separateDialCode: true,
            nationalMode: true,
            countrySearch: true,
        });

        countryCodeInput.type = 'hidden';
        countryCodeInput.required = false;
        countryCodeLabel.hidden = true;

        function updateCountryCode() {
            const selectedCountry = phoneInputPlugin.getSelectedCountryData();

            if (selectedCountry && selectedCountry.dialCode) {
                countryCodeInput.value = '+' + selectedCountry.dialCode;
                phoneCountryInput.value = selectedCountry.iso2;
            }
        }

        phoneInput.addEventListener('countrychange', updateCountryCode);
        updateCountryCode();
    }
})();
