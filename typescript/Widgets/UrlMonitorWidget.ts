import '../../sass/Widgets/url-monitor-widget.scss';

function initUrlMonitorWidget() {
    const containers = document.querySelectorAll<HTMLElement>('.widget-type-url-monitor');
    containers.forEach(container => {
        const rows = container.querySelectorAll<HTMLElement>('.widget-body__url-monitor-entry');
        rows.forEach(entry => {
            const statusNode = entry.querySelector<HTMLElement>('.widget-body__url-monitor-entry__status');
            const indicator = entry.querySelector<HTMLElement>('.status-indicator');

            if (!statusNode || !indicator) {
                return;
            }

            const state = statusNode.dataset.state ?? 'unknown';
            indicator.classList.remove('online', 'offline', 'unknown');
            indicator.classList.add(state);
        });
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initUrlMonitorWidget);
} else {
    initUrlMonitorWidget();
}

window.addEventListener('widget:inserted', (event: Event) => {
    try {
        const detail = (event as CustomEvent).detail;
        const card = detail?.card as HTMLElement | undefined;
        if (!card) return;
        const container = card.querySelector<HTMLElement>('.widget-type-url-monitor');
        if (container) {
            initUrlMonitorWidget();
        }
    } catch (error) {
        // ignore
    }
});
