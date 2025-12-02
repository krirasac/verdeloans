const trueUser = "admin";
const truePass = "1234";

// Robust validate function: safe element lookups, clear feedback, and redirect on success.
function validate(event) {
    if (event && event.preventDefault) event.preventDefault();

    // Try to find inputs by id first, then by name on the form
    let usernameEl = document.getElementById('username');
    let passwordEl = document.getElementById('password');

    if (!usernameEl || !passwordEl) {
        // Fallback: try to find the form and use elements by name
        const form = document.getElementById('loginForm') || document.querySelector('form');
        if (form) {
            usernameEl = usernameEl || form.elements['username'];
            passwordEl = passwordEl || form.elements['password'];
        }
    }

    if (!usernameEl || !passwordEl) {
        console.error('Username or password input not found. Ensure inputs have id="username" and id="password" or names set.');
        return false;
    }

    const username = (usernameEl.value || '').toString().trim();
    const password = (passwordEl.value || '').toString();

    if (username === trueUser && password === truePass) {
        alert('Login successful');
        // Use href to be explicit
        window.location.href = 'dashboard.html';
        return false;
    }

    // Wrong credentials
    alert('Incorrect username or password');
    return false;
}

// Attach handlers when DOM is ready
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('loginForm') || document.querySelector('form');
    const btn = document.getElementById('loginBtn');

    if (form) {
        // If HTML already uses onsubmit, this adds a defensive listener too
        form.addEventListener('submit', validate);
    }

    if (btn) {
        // If button is type="button" ensure click triggers validation
        btn.addEventListener('click', function (e) {
            validate(e);
        });
    }
});