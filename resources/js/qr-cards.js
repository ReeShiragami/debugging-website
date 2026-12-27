import QRCode from 'qrcode';

// QR dibuat di browser, kode kartu tidak dikirim ke layanan luar.
const gambar = [...document.querySelectorAll('img[data-qr]')];
const tombol = document.querySelector('button[onclick="window.print()"]');
if (tombol) tombol.disabled = true;

Promise.all(gambar.map(async (img) => {
    img.src = await QRCode.toDataURL(img.dataset.qr, { width: 280, margin: 1, errorCorrectionLevel: 'M' });
})).finally(() => {
    if (tombol) tombol.disabled = false;
});
