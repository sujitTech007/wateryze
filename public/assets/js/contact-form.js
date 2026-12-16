(function () {
    const phoneInput = document.querySelector('[data-contact-phone]');
    const countryCodeInput = document.getElementById('contact-country-code');
    const phoneCountryInput = document.getElementById('contact-phone-country');

    if (!phoneInput || !countryCodeInput || !phoneCountryInput || !phoneInput.form) {
        return;
    }

    let phoneInputPlugin = null;

    if (typeof window.intlTelInput === 'function') {
        const countries = window.intlTelInput.getCountryData();
        const selectedCountry = countries.find(function (country) {
            return country.iso2 === phoneCountryInput.value;
        }) || countries.find(function (country) {
            return '+' + country.dialCode === countryCodeInput.value;
        });

        phoneInputPlugin = window.intlTelInput(phoneInput, {
            initialCountry: selectedCountry ? selectedCountry.iso2 : 'ca',
            separateDialCode: true,
            nationalMode: true,
            countrySearch: true,
        });
    }

    function updateCountryCode() {
        if (!phoneInputPlugin) {
            return;
        }

        const selectedCountry = phoneInputPlugin.getSelectedCountryData();

        if (selectedCountry && selectedCountry.dialCode) {
            countryCodeInput.value = '+' + selectedCountry.dialCode;
            phoneCountryInput.value = selectedCountry.iso2;
        }
    }

    phoneInput.addEventListener('input', function () {
        phoneInput.value = phoneInput.value.replace(/\D/g, '').slice(0, 15);
    });

    phoneInput.addEventListener('countrychange', updateCountryCode);
    phoneInput.form.addEventListener('submit', updateCountryCode);
    updateCountryCode();
})();
