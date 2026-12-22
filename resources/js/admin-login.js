const password = document.getElementById('password');
const toggle = document.getElementById('togglePassword');
const passwordField = password ? password.closest('.lm-field-pass') : null;

if (password && toggle && passwordField) {
    toggle.addEventListener('click', () => {
        const show = password.type === 'password';
        password.type = show ? 'text' : 'password';
        passwordField.classList.toggle('is-visible', show);
        toggle.setAttribute('aria-pressed', String(show));
        toggle.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        password.focus({ preventScroll: true });
    });
}
