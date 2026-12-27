
// Helper konfirmasi hapus global tanpa browser confirm()
window.siparConfirm = function (config) {
    window.dispatchEvent(new CustomEvent('sipar:confirm', { detail: config }));
};

// Audio beep singkat untuk feedback pemindaian barcode/QR
window.siparBeep = function (success = true) {
    try {
        const ctx = new (window.AudioContext || window.webkitAudioContext)();
        const osc = ctx.createOscillator();
        const gain = ctx.createGain();
        osc.type = 'sine';
        osc.frequency.value = success ? 880 : 320;
        gain.gain.value = 0.08;
        osc.connect(gain);
        gain.connect(ctx.destination);
        osc.start();
        setTimeout(() => {
            osc.stop();
            ctx.close();
        }, success ? 110 : 220);
    } catch (_) {
        // Audio opsional
    }
};

// Dimuat hanya di halaman yang membutuhkan
if (document.getElementById('scanner')) import('./scan.js');
if (document.querySelector('img[data-qr]')) import('./qr-cards.js');
