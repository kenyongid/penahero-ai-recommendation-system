import Swal from 'sweetalert2';

// START Konfirmasi ulasan tersimpan
export function showReviewFeedback() {
    const feedback = document.querySelector('[data-review-success]');

    return Swal.fire({
        icon: 'success',
        titleText: feedback.querySelector('[data-review-title]').textContent.trim(),
        text: feedback.querySelector('[data-review-message]').textContent.trim(),
        confirmButtonText: 'Selesai',
        buttonsStyling: false,
        heightAuto: false,
        color: '#292137',
        background: '#fbf9f5',
        customClass: { popup: 'review-dialog', confirmButton: 'shop-button' },
    });
}
// END Konfirmasi ulasan tersimpan
