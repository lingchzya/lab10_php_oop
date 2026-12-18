<h2>Demo Integrasi REST API &amp; Fetch/AJAX</h2>

<form id="form-artikel">
    <p>
        <label for="judul">Judul</label><br>
        <input type="text" id="judul" required style="width: 100%; max-width: 400px;">
    </p>
    <p>
        <label for="isi">Isi Artikel</label><br>
        <textarea id="isi" rows="4" required style="width: 100%; max-width: 400px;"></textarea>
    </p>
    <button type="submit">Simpan Artikel (POST)</button>
</form>

<p id="pesan-api" aria-live="polite" style="font-weight: bold;"></p>

<hr>

<h3>Daftar Artikel dari API (GET)</h3>
<div id="daftar-artikel" aria-live="polite">
    Data akan dimuat...
</div>

<script src="/lab10_php_oop/assets/js/artikel-api.js" defer></script>