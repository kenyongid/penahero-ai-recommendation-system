// START Pembaruan status otomatis
const liveOrder = document.querySelector('[data-order-live]');

if (liveOrder) {
    const token = document.querySelector('meta[name="csrf-token"]').content;
    const refreshButton = liveOrder.querySelector('.order-live-refresh');
    let timer;
    let checking = false;
    let dirty = false;
    let stopped = false;

    document.addEventListener('input', (event) => {
        if (event.target.closest('main form')) dirty = true;
    });

    refreshButton.addEventListener('click', () => window.location.reload());

    async function checkOrder() {
        if (document.hidden || checking || stopped) return;
        clearTimeout(timer);
        checking = true;
        const request = new AbortController();
        const deadline = setTimeout(() => request.abort(), 8000);

        try {
            const response = await fetch(liveOrder.dataset.orderLive, {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': token },
                signal: request.signal,
            });
            if ([401, 403, 404, 419].includes(response.status) || response.redirected) stopped = true;
            if (!response.ok || stopped) return;

            const { revision } = await response.json();
            if (typeof revision !== 'string' || revision === liveOrder.dataset.revision) return;

            stopped = true;
            if (dirty || document.activeElement.closest('main form, [role="dialog"]')) {
                liveOrder.hidden = false;
                liveOrder.querySelector('.order-live-message').textContent = 'Ada pembaruan status pesanan.';
                refreshButton.hidden = false;
            } else {
                window.location.reload();
            }
        } catch {
            // A transient connection failure can be retried on the next check.
        } finally {
            clearTimeout(deadline);
            checking = false;
            if (!stopped) timer = setTimeout(checkOrder, 10000);
        }
    }

    document.addEventListener('visibilitychange', () => {
        if (document.hidden) clearTimeout(timer);
        else checkOrder();
    });

    checkOrder();
}
// END Pembaruan status otomatis
