(function () {
    var form = document.getElementById('checkout-return-form');
    if (!form) {
        return;
    }

    window.addEventListener('pageshow', function (event) {
        var navigation = window.performance && window.performance.getEntriesByType
            ? window.performance.getEntriesByType('navigation')[0]
            : null;
        var returnedToPage = event.persisted
            || (navigation && navigation.type === 'back_forward')
            || (window.performance && window.performance.navigation && window.performance.navigation.type === 2);

        if (!returnedToPage) {
            return;
        }

        fetch(form.action, {
            method: 'POST',
            body: new FormData(form),
            headers: { Accept: 'application/json' },
            credentials: 'same-origin'
        })
            .then(function (response) {
                if (!response.ok) {
                    throw new Error('The checkout status could not be confirmed.');
                }

                return response.json();
            })
            .then(function (result) {
                if (result.status === 'expired' || result.status === 'paid') {
                    window.location.reload();
                }
            })
            .catch(function (error) {
                console.error('Could not confirm payment status after returning from checkout.', error);
            });
    });
})();
