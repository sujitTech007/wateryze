(function () {
    const nameInput = document.getElementById('site-name');
    const feedback = document.getElementById('site-name-feedback');

    if (!nameInput || !feedback || !nameInput.form) {
        return;
    }

    let requestId = 0;
    let debounceTimer;

    function showFeedback(message) {
        feedback.textContent = message;
        nameInput.classList.toggle('is-invalid', message !== '');
    }

    function checkName(currentRequestId) {
        const name = nameInput.value.trim();
        const token = nameInput.form.querySelector('input[name="_token"]');

        if (name === '') {
            showFeedback('');
            return;
        }

        if (!token) {
            showFeedback('Unable to check the site name right now. Please try again.');
            return;
        }

        fetch(nameInput.dataset.siteNameUrl, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': token.value,
            },
            body: JSON.stringify({
                name: name,
                site_id: nameInput.dataset.siteId || null,
            }),
        })
            .then(function (response) {
                if (!response.ok) {
                    throw new Error('Site name check failed.');
                }

                return response.json();
            })
            .then(function (result) {
                if (currentRequestId !== requestId || name !== nameInput.value.trim()) {
                    return;
                }

                showFeedback(result.available ? '' : 'A site with this name already exists');
            })
            .catch(function () {
                if (currentRequestId === requestId) {
                    showFeedback('Unable to check the site name right now. Please try again.');
                }
            });
    }

    nameInput.addEventListener('input', function () {
        window.clearTimeout(debounceTimer);
        const currentRequestId = ++requestId;
        showFeedback('');

        if (nameInput.value.trim() !== '') {
            debounceTimer = window.setTimeout(function () {
                checkName(currentRequestId);
            }, 250);
        }
    });

    nameInput.addEventListener('blur', function () {
        window.clearTimeout(debounceTimer);
        checkName(++requestId);
    });
})();
