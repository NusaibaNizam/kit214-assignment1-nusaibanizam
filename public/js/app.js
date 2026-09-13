/* =========================================================
   KIT514 Secure — single JS file
   ========================================================= */

document.addEventListener('DOMContentLoaded', () => {
    initPasswordToggles();
});

/**
 * Password Show/Hide toggle.
 * Every element with class .pw-toggle needs a data-target
 * attribute matching the id of the input to reveal.
 */
function initPasswordToggles() {
    document.querySelectorAll('.pw-toggle').forEach((btn) => {
        btn.addEventListener('click', () => {
            const targetId = btn.dataset.target;
            const input    = document.getElementById(targetId);
            if (!input) return;

            if (input.type === 'password') {
                input.type      = 'text';
                btn.textContent = 'Hide';
            } else {
                input.type      = 'password';
                btn.textContent = 'Show';
            }
        });
    });
}