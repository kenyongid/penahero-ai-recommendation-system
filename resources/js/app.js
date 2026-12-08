import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

if (document.querySelector('[data-review-success]')) {
    import('./review-feedback').then(({ showReviewFeedback }) => showReviewFeedback());
}
