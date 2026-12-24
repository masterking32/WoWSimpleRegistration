// Bootsnav moves the page into a wrapper on DOM ready. Focus after it finishes.
if (window.jQuery) {
    window.jQuery(function ($) {
        $('.wsr-modal').on('shown.bs.modal', function () {
            const control = this.querySelector('.alert, input:not([type="hidden"]), select, .wsr-table');
            (control || this.querySelector('.close'))?.focus();
        });

        const feedback = document.querySelector('.wsr-form .alert');
        const retryDialog = feedback?.closest('.wsr-modal');
        if (retryDialog) {
            document.querySelector('[data-target="#' + retryDialog.id + '"]')?.click();
        } else {
            feedback?.focus();
        }
    });
}

document.querySelectorAll('.wsr-form input[autocomplete="new-password"]').forEach(function (input) {
    const hint = document.getElementById(input.getAttribute('aria-describedby'));
    input.addEventListener('input', function () {
        const tooShort = Array.from(input.value).length < input.minLength;
        const tooLong = new TextEncoder().encode(input.value).length > input.maxLength;
        input.setCustomValidity(tooShort || tooLong ? hint.textContent : '');
    });
});
