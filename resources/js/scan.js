import { Html5Qrcode } from 'html5-qrcode';

const root = document.getElementById('scanner');
const form = document.getElementById('scan-form');
const input = form.elements.kode_kartu;
const tombol = document.getElementById('kamera-tombol');
const pilih = document.getElementById('kamera-pilih');
const info = document.getElementById('kamera-info');
const hasil = document.getElementById('hasil');

let kamera = null;
let aktif = false;
let sibuk = false;
const terakhir = new Map(); // kode -> waktu, agar kartu yang masih di depan kamera tidak dikirim berulang

const warna = {
    success: ['bg-emerald-50', 'border-emerald-500', 'text-emerald-900'],
    duplicate: ['bg-amber-50', 'border-amber-500', 'text-amber-900'],
    pulang: ['bg-amber-50', 'border-amber-500', 'text-amber-900'],
    error: ['bg-rose-50', 'border-rose-500', 'text-rose-900'],
};
const judul = {
    success: 'Hadir tercatat',
    duplicate: 'Sudah tercatat',
    pulang: 'Santri sedang pulang',
    wrong_gender: 'Kartu ditolak',
    not_found: 'Kartu tidak dikenal',
};

function tampilkan(outcome, pesan, nama = '') {
    hasil.classList.remove('hidden', ...Object.values(warna).flat());
    hasil.classList.add(...(warna[outcome] ?? warna.error));
    document.getElementById('hasil-judul').textContent = judul[outcome] ?? 'Gagal';
    document.getElementById('hasil-nama').textContent = nama;
    document.getElementById('hasil-pesan').textContent = pesan;
    window.siparBeep?.(outcome === 'success');
    navigator.vibrate?.(outcome === 'success' ? 80 : [80, 60, 80]);
}

function ubahHitung(kunci, selisih) {
    const el = document.querySelector(`[data-hitung="${kunci}"]`);
    if (el) el.textContent = Math.max(0, Number(el.textContent) + selisih);
}

function tandaiHadir(id) {
    const baris = document.querySelector(`tr[data-santri="${id}"]`);
    if (baris) {
        const badge = baris.querySelector('[data-kolom="status"]');
        badge.textContent = 'Hadir';
        badge.classList.add('font-bold', 'text-emerald-700');
        baris.querySelector('[data-kolom="waktu"]').textContent =
            new Date().toLocaleTimeString('en-GB', { hour: '2-digit', minute: '2-digit', timeZone: 'Asia/Jakarta' });
    }
    ubahHitung('hadir', 1);
    ubahHitung('belum', -1);
}

async function kirim(kode) {
    kode = kode.trim().toUpperCase();
    if (!kode || sibuk || Date.now() - (terakhir.get(kode) ?? 0) < 5000) return false;
    sibuk = true;

    const data = new FormData(form);
    data.set('kode_kartu', kode);

    try {
        const res = await fetch(root.dataset.url, {
            method: 'POST',
            body: data,
            headers: { Accept: 'application/json' },
        });
        if (res.status === 419 || res.status === 401) {
            tampilkan('error', 'Sesi login habis. Muat ulang halaman lalu masuk lagi.');
            return false;
        }
        const json = await res.json();
        if (!json.outcome) {
            tampilkan('error', json.message ?? 'Server menolak permintaan.');
            return false;
        }
        terakhir.set(kode, Date.now());
        tampilkan(json.outcome, json.message, json.santri?.nama);
        if (json.outcome === 'success') tandaiHadir(json.santri.id);
        return true;
    } catch {
        tampilkan('error', 'Tidak tersambung ke server. Data BELUM tersimpan, pindai ulang.');
        return false;
    } finally {
        // Jeda singkat supaya pengurus sempat mencocokkan nama
        setTimeout(() => { sibuk = false; }, 800);
    }
}

form.addEventListener('submit', async (e) => {
    e.preventDefault();
    const kode = input.value;
    input.value = '';
    await kirim(kode);
    input.focus();
});

async function mulai(cameraId) {
    info.textContent = 'Membuka kamera…';
    info.classList.remove('hidden');
    kamera ??= new Html5Qrcode('kamera');
    await kamera.start(
        cameraId ?? { facingMode: 'environment' }, // HP: kamera belakang; laptop: webcam
        { fps: 10, qrbox: (w, h) => { const s = Math.floor(Math.min(w, h) * 0.7); return { width: s, height: s }; } },
        (teks) => kirim(teks),
    );
    aktif = true;
    info.classList.add('hidden');
    tombol.textContent = 'Matikan kamera';
}

async function berhenti() {
    if (aktif) await kamera.stop();
    aktif = false;
    info.textContent = 'Kamera belum aktif.';
    info.classList.remove('hidden');
    tombol.textContent = 'Nyalakan kamera';
}

// Daftar kamera tanpa meminta akses kedua kali (di sebagian HP permintaan kedua gagal).
// Daftar ini hanya pelengkap, jadi kegagalannya tidak boleh mengganggu kamera yang sudah jalan.
async function isiDaftarKamera() {
    try {
        const daftar = (await navigator.mediaDevices.enumerateDevices())
            .filter((d) => d.kind === 'videoinput' && d.deviceId);
        if (daftar.length < 2) return;
        pilih.replaceChildren(new Option('Ganti kamera', ''), ...daftar.map((k, i) => new Option(k.label || `Kamera ${i + 1}`, k.deviceId)));
        pilih.classList.remove('hidden');
    } catch (e) {
        console.warn(e);
    }
}

function gagal(e) {
    aktif = false;
    info.classList.remove('hidden');
    info.textContent = window.isSecureContext
        ? 'Kamera tidak bisa dibuka. Izinkan akses kamera dan tutup aplikasi lain yang memakainya.'
        : 'Kamera hanya bisa dipakai lewat HTTPS atau localhost.';
    info.textContent += ` (${e?.name ?? e})`;
    console.error(e);
}

tombol.addEventListener('click', async () => {
    tombol.disabled = true;
    try {
        if (aktif) await berhenti();
        else {
            await mulai();
            await isiDaftarKamera();
        }
    } catch (e) {
        gagal(e);
    } finally {
        tombol.disabled = false;
    }
});

pilih.addEventListener('change', async () => {
    if (!pilih.value) return;
    try {
        await berhenti();
        await mulai(pilih.value);
    } catch (e) {
        gagal(e);
    }
});
