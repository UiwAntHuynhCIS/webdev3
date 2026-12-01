const frame = window.frameElement;

if (frame?.classList.contains('original-builder')) {
    const stage = document.getElementById('stage');
    const observer = new ResizeObserver(() => {
        frame.height = Math.ceil(stage.getBoundingClientRect().height) + 16;
    });
    observer.observe(stage);
}
