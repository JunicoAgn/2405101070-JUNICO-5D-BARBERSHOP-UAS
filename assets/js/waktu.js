// tanggal hari ini format YYYY-MM-DD
function tanggalHariIni() {
  return new Date().toLocaleDateString('en-CA', { timeZone: 'Asia/Jakarta' });
}

// jam sekarang format HH:MM
function jamSekarang() {
  return new Date().toLocaleTimeString('en-GB', {
    timeZone: 'Asia/Jakarta',
    hour: '2-digit',
    minute: '2-digit'
  });
}

// "Selasa, 17 November 2026"
function tanggalPanjang() {
  return new Date().toLocaleDateString('id-ID', {
    timeZone: 'Asia/Jakarta',
    weekday: 'long',
    day: 'numeric',
    month: 'long',
    year: 'numeric'
  });
}

// "06:06:12"
function jamLengkap() {
  return new Date().toLocaleTimeString('id-ID', {
    timeZone: 'Asia/Jakarta',
    hour: '2-digit',
    minute: '2-digit',
    second: '2-digit',
    hour12: false
  }).replace(/\./g, ':');
}

// 50000 -> "Rp 50.000"
function rupiah(angka) {
  return 'Rp ' + Number(angka || 0).toLocaleString('id-ID');
}
