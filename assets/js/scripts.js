document.addEventListener('DOMContentLoaded', function() {
        // Close modal on Escape key press
        window.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                const modals = document.querySelectorAll('.modal.show');
                modals.forEach(modal => {
                    const iframe = modal.querySelector('iframe');
                    if (iframe) {
                        iframe.src = iframe.src; // Reset video
                    }
                    const bsModal = bootstrap.Modal.getInstance(modal);
                    if (bsModal) bsModal.hide();
                });
            }
        });

        // Close modal and stop video on click outside modal content
        document.querySelectorAll('.modal').forEach(modal => {
            modal.addEventListener('click', function(e) {
                if (e.target === modal) {
                    const iframe = modal.querySelector('iframe');
                    if (iframe) {
                        iframe.src = ''; // Reset video
                    }
                    const bsModal = bootstrap.Modal.getInstance(modal);
                    if (bsModal) bsModal.hide();
                }
            });
        });

        // Stop video when modal is hidden
        document.querySelectorAll('.modal').forEach(modal => {
            modal.addEventListener('hidden.bs.modal', function() {
                const iframe = modal.querySelector('iframe');
                if (iframe) {
                    iframe.src = ''; // Reset video
                }
            });
        });
    });