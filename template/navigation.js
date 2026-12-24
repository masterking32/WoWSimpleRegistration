document.addEventListener('click', function (event) {
    const link = event.target.closest('a[data-tab-target]');
    if (link) {
        event.preventDefault();
        document.getElementById(link.dataset.tabTarget)?.click();
    }
});
