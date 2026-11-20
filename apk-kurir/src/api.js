const ALAMAT_BAWAAN = 'http://192.168.1.10:8000/api';

export function ambilAlamat() {
    return localStorage.getItem('alamat') || ALAMAT_BAWAAN;
}

export function simpanAlamat(alamat) {
    alamat = alamat.trim().replace(/\/+$/, '');
    if (alamat === '') {
        localStorage.removeItem('alamat');
    } else {
        localStorage.setItem('alamat', alamat);
    }
}

export function ambilToken() {
    return localStorage.getItem('token');
}

export function simpanLogin(token, kurir, wajib) {
    localStorage.setItem('token', token);
    localStorage.setItem('kode', kurir.kode);
    localStorage.setItem('nama', kurir.nama);
    localStorage.setItem('wajib', wajib ? '1' : '0');
}

export function hapusLogin() {
    localStorage.removeItem('token');
    localStorage.removeItem('kode');
    localStorage.removeItem('nama');
    localStorage.removeItem('wajib');
}

export async function panggil(metode, url, data) {
    const opsi = {
        method: metode,
        headers: { Accept: 'application/json', 'Content-Type': 'application/json' },
    };

    const token = ambilToken();
    if (token) {
        opsi.headers.Authorization = 'Bearer ' + token;
    }

    if (data) {
        opsi.body = JSON.stringify(data);
    }

    let respon;
    try {
        respon = await fetch(ambilAlamat() + url, opsi);
    } catch (e) {
        return {
            ok: false,
            status: 0,
            data: { pesan: 'Tidak dapat terhubung ke server. Periksa Wi-Fi dan alamat server.' },
        };
    }

    let isi = {};
    try {
        isi = await respon.json();
    } catch (e) {
        isi = {};
    }

    return { ok: respon.ok, status: respon.status, data: isi };
}

// Mengambil teks pesan dari jawaban server
export function pesanDari(hasil) {
    return hasil.data.pesan || hasil.data.message || 'Terjadi kesalahan.';
}

export function rupiah(angka) {
    return 'Rp' + Number(angka).toLocaleString('id-ID');
}

export function tanganiAkses(hasil, router) {
    if (hasil.status === 401) {
        hapusLogin();
        router.replace('/login');
        return true;
    }
    if (hasil.status === 403 && hasil.data.wajib_ganti_password) {
        localStorage.setItem('wajib', '1');
        router.replace('/ganti-password');
        return true;
    }
    return false;
}

// Logout: beri tahu server, hapus data login, lalu ke halaman login
export async function keluar(router) {
    await panggil('POST', '/kurir/logout');
    hapusLogin();
    router.replace('/login');
}