(function () {
    'use strict';

    var JEDA_KETIK_MS = 400;
    var NAMA_SEMUA = 'semua';
    var URUTAN = { relevan: 'relevan', termurah: 'harga_asc', termahal: 'harga_desc', nama: 'nama_asc' };
    var GAMBAR_KOSONG = 'data:image/svg+xml;charset=utf-8,' + encodeURIComponent(
        '<svg xmlns="http://www.w3.org/2000/svg" width="240" height="88" viewBox="0 0 240 88">' +
        '<rect width="240" height="88" fill="#eef1f5"/>' +
        '<text x="120" y="49" font-family="sans-serif" font-size="13" fill="#7b8794" text-anchor="middle">Foto belum tersedia</text></svg>'
    );

    var daftar = document.getElementById('daftar-produk');
    var form = document.querySelector('#katalog .filter form');
    var kolomCari = document.getElementById('cari');
    if (!daftar || !form || !kolomCari) {
        return;
    }

    var konfigurasi = window.PADI_CONFIG || {};
    var urlApi = (konfigurasi.api || 'api/').replace(/\/?$/, '/');
    var wadahPaginasi = document.getElementById('pagination');
    var kotakSemua = document.getElementById('kategori-semua');
    var kotakKategori = Array.prototype.slice.call(form.querySelectorAll('input[name="kategori"]'))
        .filter(function (kotak) { return kotak !== kotakSemua; });
    var hargaMin = document.getElementById('harga-min');
    var hargaMaks = document.getElementById('harga-max');
    var kotakStok = document.getElementById('stok-tersedia');
    var pilihUrut = document.getElementById('urutan');
    var tombolTerapkan = form.querySelector('.filter-tombol button[type="button"]');

    var pesan = buatElemen('div', 'pesan-status');
    pesan.setAttribute('role', 'alert');
    pesan.hidden = true;

    var halaman = 1;
    var permintaanAktif = null;
    var petaKategori = null;

    function buatElemen(tag, kelas, teks) {
        var el = document.createElement(tag);
        if (kelas) {
            el.className = kelas;
        }
        if (teks !== undefined) {
            el.textContent = teks;
        }
        return el;
    }

    function debounce(fn, jeda) {
        var timer = null;
        return function () {
            clearTimeout(timer);
            timer = setTimeout(fn, jeda);
        };
    }

    function normalisasi(teks) {
        return String(teks).trim().toLowerCase();
    }

    function tampilkanPesan(jenis, teks) {
        if (!pesan.parentNode) {
            daftar.prepend(pesan);
        }
        pesan.replaceChildren();
        if (!teks || teks.length === 0) {
            pesan.hidden = true;
            return;
        }
        pesan.className = 'pesan-status pesan-' + jenis;
        teks.forEach(function (baris) {
            pesan.appendChild(buatElemen('div', '', baris));
        });
        pesan.hidden = false;
    }

    function muatPetaKategori() {
        return fetch(urlApi + 'kategori-list.php', { headers: { 'Accept': 'application/json' } })
            .then(function (respons) { return respons.json(); })
            .then(function (json) {
                var peta = {};
                if (json && json.sukses) {
                    json.data.kategori.forEach(function (kategori) {
                        peta[normalisasi(kategori.nama_kategori)] = kategori.id_kategori;
                    });
                }
                return peta;
            })
            .catch(function () { return {}; });
    }

    function kategoriTerpilih() {
        return kotakKategori.filter(function (kotak) { return kotak.checked; });
    }

    function buatParameter() {
        var params = new URLSearchParams();
        var q = kolomCari.value.trim();
        if (q !== '') {
            params.set('q', q);
        }

        var terpilih = kategoriTerpilih();
        terpilih.forEach(function (kotak) {
            var id = petaKategori[normalisasi(kotak.value)];
            if (id !== undefined) {
                params.append('kategori[]', String(id));
            }
        });
        if (terpilih.length > 0 && !params.has('kategori[]')) {
            return null;
        }

        if (hargaMin && hargaMin.value.trim() !== '') {
            params.set('harga_min', hargaMin.value.trim());
        }
        if (hargaMaks && hargaMaks.value.trim() !== '') {
            params.set('harga_max', hargaMaks.value.trim());
        }
        if (kotakStok && kotakStok.checked) {
            params.set('stok', '1');
        }
        if (pilihUrut && URUTAN[pilihUrut.value]) {
            params.set('urut', URUTAN[pilihUrut.value]);
        }
        if (halaman > 1) {
            params.set('halaman', String(halaman));
        }
        if (konfigurasi.perHalaman) {
            params.set('per_halaman', String(konfigurasi.perHalaman));
        }
        return params;
    }

    function muat() {
        if (permintaanAktif) {
            permintaanAktif.abort();
            permintaanAktif = null;
        }

        var tahap = petaKategori === null
            ? muatPetaKategori().then(function (peta) { petaKategori = peta; })
            : Promise.resolve();

        var pengendali = new AbortController();
        permintaanAktif = pengendali;
        daftar.setAttribute('aria-busy', 'true');
        daftar.style.opacity = '0.5';

        tahap
            .then(function () {
                if (pengendali.signal.aborted) {
                    return null;
                }
                var params = buatParameter();
                if (params === null) {
                    gambarHasil({ produk: [], paginasi: { halaman: 1, per_halaman: 1, total: 0, total_halaman: 0 } });
                    return null;
                }
                return fetch(urlApi + 'produk-list.php?' + params.toString(), {
                    signal: pengendali.signal,
                    headers: { 'Accept': 'application/json' }
                }).then(function (respons) {
                    return respons.json().then(function (json) {
                        return { status: respons.status, json: json };
                    }, function () {
                        throw new Error('bukan json');
                    });
                });
            })
            .then(function (hasil) {
                if (hasil === null) {
                    return;
                }
                if (hasil.status === 400 && hasil.json && hasil.json.errors) {
                    tampilkanPesan('peringatan', Object.keys(hasil.json.errors).map(function (kunci) {
                        return hasil.json.errors[kunci];
                    }));
                    return;
                }
                if (hasil.status !== 200 || !hasil.json.sukses) {
                    throw new Error('server');
                }
                tampilkanPesan('peringatan', []);
                gambarHasil(hasil.json.data);
            })
            .catch(function (error) {
                if (error.name === 'AbortError') {
                    return;
                }
                tampilkanPesan('bahaya', ['Produk gagal dimuat. Periksa koneksi internet lalu coba lagi.']);
            })
            .then(function () {
                if (permintaanAktif === pengendali) {
                    permintaanAktif = null;
                    daftar.removeAttribute('aria-busy');
                    daftar.style.opacity = '';
                }
            });
    }

    function gambarKartu(produk) {
        var kartu = buatElemen('div', 'card');

        var foto = document.createElement('img');
        foto.src = produk.gambar_url || GAMBAR_KOSONG;
        foto.alt = produk.nama_produk;
        foto.loading = 'lazy';
        kartu.appendChild(foto);

        kartu.appendChild(buatElemen('h3', '', produk.nama_produk));
        kartu.appendChild(buatElemen('p', 'harga', produk.harga_format));
        kartu.appendChild(buatElemen('p', 'stok' + (produk.tersedia ? '' : ' stok-habis'),
            produk.tersedia ? 'Stok: ' + produk.stok : 'Stok habis'));

        var tombol = buatElemen('button', '', 'Lihat Detail');
        tombol.type = 'button';
        tombol.addEventListener('click', function () {
            document.dispatchEvent(new CustomEvent('padi:lihat-detail', { detail: { id: produk.id_produk } }));
            if (typeof window.lihatDetail === 'function') {
                window.lihatDetail(produk.id_produk);
            }
        });
        kartu.appendChild(tombol);
        return kartu;
    }

    function gambarPaginasi(info) {
        if (info.total_halaman <= 1) {
            return null;
        }
        var nav = buatElemen('div', 'pagination');
        nav.setAttribute('role', 'navigation');
        nav.setAttribute('aria-label', 'Halaman produk');

        function tombol(isi, nomor, nonaktif, aktif, label) {
            var el = buatElemen('button', aktif ? 'aktif' : '');
            if (typeof isi === 'string' && isi.indexOf('assets/') === 0) {
                var ikon = document.createElement('img');
                ikon.src = isi;
                ikon.alt = label;
                el.appendChild(ikon);
            } else {
                el.textContent = isi;
            }
            el.type = 'button';
            el.disabled = nonaktif;
            el.dataset.halaman = String(nomor);
            nav.appendChild(el);
        }

        tombol('assets/icon/previous.png', info.halaman - 1, info.halaman <= 1, false, 'Sebelumnya');
        var awal = Math.max(1, info.halaman - 2);
        var akhir = Math.min(info.total_halaman, awal + 4);
        awal = Math.max(1, akhir - 4);
        for (var n = awal; n <= akhir; n++) {
            tombol(String(n), n, false, n === info.halaman, '');
        }
        tombol('assets/icon/next.png', info.halaman + 1, info.halaman >= info.total_halaman, false, 'Berikutnya');
        return nav;
    }

    function gambarHasil(data) {
        var info = data.paginasi;
        halaman = info.halaman;

        var isi = [pesan];
        var ringkasan = buatElemen('p', 'info-hasil');
        if (info.total === 0) {
            ringkasan.textContent = 'Tidak ada produk yang cocok. Coba ubah kata kunci atau longgarkan filter.';
            ringkasan.className = 'info-hasil kosong';
            isi.push(ringkasan);
        } else {
            var dari = (info.halaman - 1) * info.per_halaman + 1;
            ringkasan.textContent = 'Menampilkan ' + dari + ' sampai ' + (dari + data.produk.length - 1) + ' dari ' + info.total + ' produk';
            isi.push(ringkasan);
            data.produk.forEach(function (produk) {
                isi.push(gambarKartu(produk));
            });
        }
        var nav = gambarPaginasi(info);
        if (wadahPaginasi) {
            wadahPaginasi.replaceChildren();
            if (nav) {
                wadahPaginasi.appendChild(nav);
            }
        } else if (nav) {
            isi.push(nav);
        }
        daftar.replaceChildren.apply(daftar, isi);
    }

    var muatTertunda = debounce(function () {
        halaman = 1;
        muat();
    }, JEDA_KETIK_MS);

    function muatSegera() {
        halaman = 1;
        muat();
    }

    kolomCari.removeAttribute('oninput');
    kolomCari.addEventListener('input', muatTertunda);
    kolomCari.addEventListener('keydown', function (event) {
        if (event.key === 'Enter') {
            event.preventDefault();
            muatSegera();
        }
    });

    [hargaMin, hargaMaks].forEach(function (kolom) {
        if (kolom) {
            kolom.addEventListener('input', muatTertunda);
        }
    });

    [kotakStok, pilihUrut].forEach(function (kontrol) {
        if (kontrol) {
            kontrol.addEventListener('change', muatSegera);
        }
    });

    kotakKategori.forEach(function (kotak) {
        kotak.addEventListener('change', function () {
            if (kotakSemua) {
                kotakSemua.checked = kategoriTerpilih().length === 0;
            }
            muatSegera();
        });
    });

    if (kotakSemua) {
        kotakSemua.addEventListener('change', function () {
            kotakKategori.forEach(function (kotak) { kotak.checked = false; });
            kotakSemua.checked = true;
            muatSegera();
        });
    }

    if (tombolTerapkan) {
        tombolTerapkan.removeAttribute('onclick');
        tombolTerapkan.addEventListener('click', muatSegera);
    }

    form.addEventListener('submit', function (event) {
        event.preventDefault();
        muatSegera();
    });

    form.addEventListener('reset', function () {
        setTimeout(function () {
            tampilkanPesan('peringatan', []);
            muatSegera();
        }, 0);
    });

    function klikPaginasi(event) {
        var tombol = event.target.closest('.pagination button[data-halaman]');
        if (!tombol || tombol.disabled) {
            return;
        }
        halaman = parseInt(tombol.dataset.halaman, 10);
        muat();
        daftar.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    daftar.addEventListener('click', klikPaginasi);
    if (wadahPaginasi) {
        wadahPaginasi.addEventListener('click', klikPaginasi);
    }

    function muatUnggulan() {
        var wadah = document.getElementById('produk-unggulan');
        if (!wadah) {
            return;
        }
        wadah.replaceChildren();
        fetch(urlApi + 'produk-list.php?urut=terbaru&per_halaman=5', { headers: { 'Accept': 'application/json' } })
            .then(function (respons) { return respons.json(); })
            .then(function (json) {
                if (json && json.sukses) {
                    wadah.replaceChildren.apply(wadah, json.data.produk.map(gambarKartu));
                }
            })
            .catch(function () {});
    }

    function muatDetail(id) {
        return fetch(urlApi + 'produk-detail.php?id=' + encodeURIComponent(id), { headers: { 'Accept': 'application/json' } })
            .then(function (respons) { return respons.json(); })
            .then(function (json) {
                if (!json || !json.sukses) {
                    return null;
                }
                var produk = json.data.produk;
                return {
                    id: produk.id_produk,
                    nama: produk.nama_produk,
                    kategori: produk.nama_kategori,
                    harga: produk.harga_jual,
                    stok: produk.stok,
                    deskripsi: produk.deskripsi,
                    gambar: [produk.gambar_url || GAMBAR_KOSONG],
                    spesifikasi: []
                };
            })
            .catch(function () { return null; });
    }

    var lihatDetailAsli = window.lihatDetail;
    if (typeof lihatDetailAsli === 'function' && typeof dataProduk !== 'undefined') {
        window.lihatDetail = function (id) {
            muatDetail(id).then(function (produk) {
                dataProduk.length = 0;
                if (produk) {
                    dataProduk.push(produk);
                }
                lihatDetailAsli(id);
            });
        };
    }

    if (typeof window.cariProduk === 'function') {
        window.cariProduk = function () {};
    }

    var halamanAsli = window.halaman;
    if (typeof halamanAsli === 'function') {
        window.halaman = function (id, kategori, tanpaRiwayat) {
            halamanAsli(id, null, tanpaRiwayat);
            if (id === 'katalog' && kategori) {
                var nama = normalisasi(kategori);
                kotakKategori.forEach(function (kotak) {
                    kotak.checked = normalisasi(kotak.value) === nama;
                });
                if (kotakSemua) {
                    kotakSemua.checked = kategoriTerpilih().length === 0;
                }
                muatSegera();
            }
        };
    }

    daftar.replaceChildren(pesan);
    muat();
    muatUnggulan();

    if (/^#detail-\d+$/.test(location.hash) && typeof window.lihatDetail === 'function') {
        window.lihatDetail(Number(location.hash.slice(8)));
    }
})();
