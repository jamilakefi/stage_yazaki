document.addEventListener('DOMContentLoaded', function () {
    const form = document.querySelector('.login-form');
    if (!form) {
        return;
    }

    form.addEventListener('submit', function (event) {
        const email = form.querySelector('#email');
        const password = form.querySelector('#password');

        if (email.value.trim() === '' || password.value.trim() === '') {
            event.preventDefault();
            alert('Veuillez remplir tous les champs.');
        }
    });
});
