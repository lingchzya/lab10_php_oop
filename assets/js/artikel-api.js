const API_URL = '/lab10_php_oop/api/artikel.php';

async function loadArtikel() {
    const container = document.getElementById('daftar-artikel');
    if (!container) return;

    container.textContent = 'Memuat data...';

    try {
        const response = await fetch(API_URL);
        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }

        const result = await response.json();
        if (!result.success) {
            throw new Error(result.message || 'Gagal mengambil data');
        }

        container.replaceChildren();

        if (!result.data || result.data.length === 0) {
            container.textContent = 'Belum ada artikel.';
            return;
        }

        result.data.forEach((artikel) => {
            const item = document.createElement('article');
            item.style.border = '1px solid #ccc';
            item.style.padding = '10px';
            item.style.marginBottom = '10px';

            const judul = document.createElement('h3');
            judul.textContent = artikel.judul;

            const isi = document.createElement('p');
            isi.textContent = artikel.isi;

            const btnHapus = document.createElement('button');
            btnHapus.type = 'button';
            btnHapus.textContent = 'Hapus';
            btnHapus.addEventListener('click', () => hapusArtikel(artikel.id));

            item.append(judul, isi, btnHapus);
            container.appendChild(item);
        });
    } catch (error) {
        container.textContent = 'Gagal memuat data: ' + error.message;
        console.error(error);
    }
}

async function hapusArtikel(id) {
    const pesan = document.getElementById('pesan-api');
    if (!confirm('Yakin ingin menghapus artikel ini?')) return;

    try {
        const response = await fetch(`${API_URL}?id=${encodeURIComponent(id)}`, {
            method: 'DELETE'
        });
        const result = await response.json();

        if (!response.ok) {
            throw new Error(result.message || `HTTP ${response.status}`);
        }

        if (pesan) pesan.textContent = result.message;
        await loadArtikel();
    } catch (error) {
        if (pesan) pesan.textContent = 'Gagal: ' + error.message;
        console.error(error);
    }
}

document.addEventListener('DOMContentLoaded', () => {
    loadArtikel();

    const form = document.getElementById('form-artikel');
    if (!form) return;

    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        const payload = {
            judul: document.getElementById('judul').value.trim(),
            isi: document.getElementById('isi').value.trim()
        };

        const pesan = document.getElementById('pesan-api');
        pesan.textContent = 'Mengirim data...';

        try {
            const response = await fetch(API_URL, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });

            const result = await response.json();
            if (!response.ok) {
                throw new Error(result.message || `HTTP ${response.status}`);
            }

            pesan.textContent = result.message;
            form.reset();
            await loadArtikel();
        } catch (error) {
            pesan.textContent = 'Gagal: ' + error.message;
            console.error(error);
        }
    });
});