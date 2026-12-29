document.addEventListener('click', function (event) {
    const openButton = event.target.closest('[data-modal-open]');
    const closeButton = event.target.closest('[data-modal-close]');

    if (openButton) {
        const modal = document.getElementById(openButton.dataset.modalOpen);
        if (modal) modal.hidden = false;
    }

    if (closeButton) {
        const modal = closeButton.closest('.modal');
        if (modal) modal.hidden = true;
    }
});
