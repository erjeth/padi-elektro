<form method="post" action="<?= e($formAction) ?>" enctype="multipart/form-data">
    <?= csrfField() ?>

    <?php if (isset($errors['form'])): ?>
        <div class="alert alert-danger" role="alert"><?= e($errors['form']) ?></div>
    <?php endif; ?>

    <div class="mb-3">
        <label for="nama_produk" class="form-label">Nama produk</label>
        <input type="text" class="form-control<?= isset($errors['nama_produk']) ? ' is-invalid' : '' ?>"
               id="nama_produk" name="nama_produk" value="<?= e($values['nama_produk']) ?>" maxlength="150" required>
        <?php if (isset($errors['nama_produk'])): ?>
            <div class="invalid-feedback"><?= e($errors['nama_produk']) ?></div>
        <?php endif; ?>
    </div>

    <div class="mb-3">
        <label for="id_kategori" class="form-label">Kategori</label>
        <select class="form-select<?= isset($errors['id_kategori']) ? ' is-invalid' : '' ?>"
                id="id_kategori" name="id_kategori" required>
            <option value="">Pilih kategori</option>
            <?php foreach ($kategoriList as $kategori): ?>
                <option value="<?= (int) $kategori['id_kategori'] ?>"
                    <?= (string) $kategori['id_kategori'] === $values['id_kategori'] ? 'selected' : '' ?>>
                    <?= e($kategori['nama_kategori']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?php if (isset($errors['id_kategori'])): ?>
            <div class="invalid-feedback"><?= e($errors['id_kategori']) ?></div>
        <?php endif; ?>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="harga_jual" class="form-label">Harga jual</label>
            <div class="input-group<?= isset($errors['harga_jual']) ? ' has-validation' : '' ?>">
                <span class="input-group-text">Rp</span>
                <input type="text" inputmode="numeric" pattern="[0-9]*"
                       class="form-control<?= isset($errors['harga_jual']) ? ' is-invalid' : '' ?>"
                       id="harga_jual" name="harga_jual" value="<?= e($values['harga_jual']) ?>" maxlength="9" required>
                <?php if (isset($errors['harga_jual'])): ?>
                    <div class="invalid-feedback"><?= e($errors['harga_jual']) ?></div>
                <?php endif; ?>
            </div>
            <div class="form-text">Angka saja, tanpa titik atau koma.</div>
        </div>
        <div class="col-md-6 mb-3">
            <label for="stok" class="form-label">Stok</label>
            <input type="number" min="0" max="100000"
                   class="form-control<?= isset($errors['stok']) ? ' is-invalid' : '' ?>"
                   id="stok" name="stok" value="<?= e($values['stok']) ?>" required>
            <?php if (isset($errors['stok'])): ?>
                <div class="invalid-feedback"><?= e($errors['stok']) ?></div>
            <?php endif; ?>
        </div>
    </div>

    <div class="mb-3">
        <label for="deskripsi" class="form-label">Deskripsi</label>
        <textarea class="form-control<?= isset($errors['deskripsi']) ? ' is-invalid' : '' ?>"
                  id="deskripsi" name="deskripsi" rows="5" maxlength="5000"><?= e($values['deskripsi']) ?></textarea>
        <?php if (isset($errors['deskripsi'])): ?>
            <div class="invalid-feedback"><?= e($errors['deskripsi']) ?></div>
        <?php endif; ?>
    </div>

    <div class="mb-3">
        <label for="gambar" class="form-label">Foto produk</label>
        <?php if (!empty($gambarSaatIni)): ?>
            <div class="mb-2">
                <img src="<?= e($gambarSaatIni) ?>" alt="Foto produk saat ini" class="img-thumbnail" style="max-height: 160px">
            </div>
        <?php endif; ?>
        <input type="file" class="form-control<?= isset($errors['gambar']) ? ' is-invalid' : '' ?>"
               id="gambar" name="gambar" accept="image/jpeg,image/png,image/webp">
        <?php if (isset($errors['gambar'])): ?>
            <div class="invalid-feedback"><?= e($errors['gambar']) ?></div>
        <?php endif; ?>
        <div class="form-text">
            JPG, PNG, atau WebP, maksimal 2 MB. <?= !empty($gambarSaatIni) ? 'Pilih berkas baru untuk mengganti foto.' : 'Boleh dikosongkan.' ?>
            Bila formulir gagal disimpan, pilih ulang berkasnya.
        </div>
        <?php if (!empty($gambarSaatIni)): ?>
            <div class="form-check mt-2">
                <input class="form-check-input" type="checkbox" id="hapus_gambar" name="hapus_gambar" value="1">
                <label class="form-check-label" for="hapus_gambar">Hapus foto saat ini</label>
            </div>
        <?php endif; ?>
    </div>


<?php if ($formAction === 'produk-tambah.php'): ?>
    <hr class="my-4">

    <div class="mb-3">
        <h6 class="fw-bold mb-1">Spesifikasi Produk</h6>
        <p class="text-muted small">
            Tambahkan informasi spesifik dari produk (opsional).
        </p>

        <div id="daftarSpesifikasi">
            <div class="row g-2 mb-2 spesifikasi-row">
                <div class="col-5">
                    <input type="text"
                           name="nama_spesifikasi[]"
                           class="form-control"
                           placeholder="Nama, contoh: Tegangan"
                           maxlength="100">
                </div>
                <div class="col">
                    <input type="text"
                           name="nilai_spesifikasi[]"
                           class="form-control"
                           placeholder="Nilai, contoh: 220V"
                           maxlength="255">
                </div>
                <div class="col-auto">
                    <button type="button"
                            class="btn btn-outline-danger hapus-spesifikasi">
                        Hapus
                    </button>
                </div>
            </div>
        </div>

        <button type="button" id="tambahSpesifikasi"
                class="btn btn-outline-primary btn-sm mt-2">
            + Tambah Spesifikasi
        </button>
    </div>

    <script>
        const daftarSpesifikasi = document.getElementById('daftarSpesifikasi');
        const tombolTambahSpesifikasi = document.getElementById('tambahSpesifikasi');

        tombolTambahSpesifikasi.addEventListener('click', function () {
            const row = document.createElement('div');
            row.className = 'row g-2 mb-2 spesifikasi-row';

            const kolomNama = document.createElement('div');
            kolomNama.className = 'col-5';

            const inputNama = document.createElement('input');
            inputNama.type = 'text';
            inputNama.name = 'nama_spesifikasi[]';
            inputNama.className = 'form-control';
            inputNama.placeholder = 'Nama spesifikasi';
            inputNama.maxLength = 100;

            kolomNama.appendChild(inputNama);

            const kolomNilai = document.createElement('div');
            kolomNilai.className = 'col';

            const inputNilai = document.createElement('input');
            inputNilai.type = 'text';
            inputNilai.name = 'nilai_spesifikasi[]';
            inputNilai.className = 'form-control';
            inputNilai.placeholder = 'Nilai spesifikasi';
            inputNilai.maxLength = 255;

            kolomNilai.appendChild(inputNilai);

            const kolomHapus = document.createElement('div');
            kolomHapus.className = 'col-auto';

            const tombolHapus = document.createElement('button');
            tombolHapus.type = 'button';
            tombolHapus.className = 'btn btn-outline-danger hapus-spesifikasi';
            tombolHapus.textContent = 'Hapus';

            kolomHapus.appendChild(tombolHapus);

            row.append(kolomNama, kolomNilai, kolomHapus);
            daftarSpesifikasi.appendChild(row);
        });

        daftarSpesifikasi.addEventListener('click', function (event) {
            if (event.target.classList.contains('hapus-spesifikasi')) {
                event.target.closest('.spesifikasi-row').remove();
            }
        });
    </script>
<?php endif; ?>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary"><?= e($submitLabel) ?></button>
        <a href="index.php" class="btn btn-outline-secondary">Batal</a>
    </div>
</form>
