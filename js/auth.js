document.addEventListener('DOMContentLoaded', () => {

    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', e => {
            e.preventDefault();

            const formData = new FormData(loginForm);
            formData.append('action', 'login');

            fetch('php/auth_handler.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.text()) // ✅ safer
            .then(data => {
                console.log(data); // DEBUG
                const json = JSON.parse(data);

                if (json.success) {
                    if (json.role === 'admin') {
                        window.location.href = 'dashboard/admin/index.php';
                    } else {
                        window.location.href = 'dashboard/index.php';
                    }
                } else {
                    alert(json.message);
                }
            })
            .catch(err => {
                console.error(err);
                alert('Network error');
            });
        });
    }

    const registerForm = document.getElementById('registerForm');
    if (registerForm) {
        registerForm.addEventListener('submit', e => {
            e.preventDefault();

            const formData = new FormData(registerForm);
            formData.append('action', 'register');

            fetch('php/auth_handler.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.text())
            .then(data => {
                console.log(data);
                const json = JSON.parse(data);

                if (json.success) {
                    alert('Registration successful! Please login.');
                    window.location.href = 'login.html';
                } else {
                    alert(json.message);
                }
            })
            .catch(err => {
                console.error(err);
                alert('Network error');
            });
        });
    }
});
