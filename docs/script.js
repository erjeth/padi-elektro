/* DATA */

function rapikan(p) {
    const gambar = Array.isArray(p.gambar)
        ? p.gambar
        : [p.gambar];

    return {
        ...p,
        kategori: p.kategori || "Lainnya",
        deskripsi: p.deskripsi || "Belum ada deskripsi untuk produk ini.",
        gambar: gambar.filter(Boolean),
        spesifikasi: p.spesifikasi || []
    };
}

const dataProduk = produk.map(rapikan);

let produkTerpilih = null;

/* NAVIGASI */

function halaman(id, kategori, tanpaRiwayat) {
    document.querySelectorAll(".halaman").forEach(function(item) {
        item.style.display = "none";
    });

    const halamanTujuan = document.getElementById(id);

    if (!halamanTujuan) return;

    halamanTujuan.style.display = "block";

    const menu = id === "detail" ? "katalog" : id;

    document.querySelectorAll("nav a").forEach(function(a) {
        a.classList.toggle(
            "aktif",
            a.getAttribute("href") === "#" + menu
        );
    });

    if (id === "katalog" && kategori) {
        pilihKategori(kategori);
    }

    if (!tanpaRiwayat && id !== "detail") {
        history.pushState(null, "", "#" + id);
    }

    window.scrollTo(0, 0);
}

window.halaman = halaman;

/* KARTU PRODUK */

function formatRupiah(angka) {
    return "Rp" + Number(angka).toLocaleString("id-ID");
}

function buatKartu(p) {
    const kartu = document.createElement("div");
    kartu.className = "card";

    const gambar = document.createElement("img");
    gambar.src = p.gambar[0] || "";
    gambar.alt = p.nama;

    const nama = document.createElement("h3");
    nama.textContent = p.nama;

    const harga = document.createElement("p");
    harga.className = "harga";
    harga.textContent = formatRupiah(p.harga);

    const stok = document.createElement("p");
    stok.className = "stok";
    stok.textContent = "Stok: " + p.stok;

    const tombol = document.createElement("button");
    tombol.type = "button";
    tombol.textContent = "Lihat Detail";
    tombol.addEventListener("click", function() {
        lihatDetail(p.id);
    });

    kartu.append(gambar, nama, harga, stok, tombol);
    return kartu;
}

function tampilkan(wadah, daftar, pesanFilter = "Produk tidak ditemukan") {
    wadah.replaceChildren();

    if (daftar.length === 0) {
        const pesan = document.createElement("p");
        pesan.className = "kosong";
        pesan.textContent = dataProduk.length === 0
            ? "Belum ada produk yang tersedia"
            : pesanFilter;
        wadah.appendChild(pesan);
        return;
    }

    daftar.forEach(function(p) {
        wadah.appendChild(buatKartu(p));
    });
}

function tampilUnggulan() {
    const unggulan = dataProduk.filter(function(p) { return p.unggulan; }).slice(0, 5);
    tampilkan(
        document.getElementById("produk-unggulan"),
        unggulan,
        "Belum ada produk unggulan"
    );
}

/* FILTER KATALOG */

const produkPerHalaman = 12;
let halamanAktif = 1;

function pilihKategori(nama) {
    const kotak = document.querySelectorAll('input[name="kategori"]');

    kotak.forEach(function(k) {
        k.checked = (k.value === nama);
    });

    if (![...kotak].some(function(k) { return k.checked; })) {
        document.getElementById("kategori-semua").checked = true;
    }

    cariProduk();
}

function tampilkanKatalog(daftar) {
    const totalHalaman = Math.ceil(daftar.length / produkPerHalaman);

    if (halamanAktif > totalHalaman) {
        halamanAktif = Math.max(1, totalHalaman);
    }

    const awal = (halamanAktif - 1) * produkPerHalaman;
    const akhir = awal + produkPerHalaman;

    const produkHalaman = daftar.slice(awal, akhir);

    tampilkan(
        document.getElementById("daftar-produk"),
        produkHalaman
    );

    const pagination = document.getElementById("pagination");
    pagination.replaceChildren();

    if (totalHalaman <= 1) return;

    const navigasi = document.createElement("div");
    navigasi.className = "pagination";

    // Tombol Previous
    const sebelumnya = document.createElement("button");
    sebelumnya.type = "button";
    sebelumnya.disabled = halamanAktif === 1;

    const gambarSebelumnya = document.createElement("img");
    gambarSebelumnya.src = "assets/icon/previous.png";
    gambarSebelumnya.alt = "Previous";

    sebelumnya.appendChild(gambarSebelumnya);
    sebelumnya.addEventListener("click", function() {
        gantiHalaman(halamanAktif - 1);
    });

    navigasi.appendChild(sebelumnya);

    // Nomor halaman
    for (let i = 1; i <= totalHalaman; i++) {
        const tombol = document.createElement("button");
        tombol.type = "button";
        tombol.textContent = i;

        tombol.classList.toggle("aktif", i === halamanAktif);

        tombol.addEventListener("click", function() {
            gantiHalaman(i);
        });

        navigasi.appendChild(tombol);
    }

    // Tombol Next
    const selanjutnya = document.createElement("button");
    selanjutnya.type = "button";
    selanjutnya.disabled = halamanAktif === totalHalaman;

    const gambarSelanjutnya = document.createElement("img");
    gambarSelanjutnya.src = "assets/icon/next.png";
    gambarSelanjutnya.alt = "Next";

    selanjutnya.appendChild(gambarSelanjutnya);
    selanjutnya.addEventListener("click", function() {
        gantiHalaman(halamanAktif + 1);
    });

    navigasi.appendChild(selanjutnya);

    pagination.appendChild(navigasi);

    // Informasi jumlah produk
    const informasi = document.createElement("p");
    informasi.className = "pagination-info";
    informasi.textContent =
        `Menampilkan ${awal + 1}–${Math.min(akhir, daftar.length)} dari ${daftar.length} produk`;

    pagination.appendChild(informasi);
}

function gantiHalaman(nomor) {
    halamanAktif = nomor;
    cariProduk(false);
}

function cariProduk(resetHalaman = true) {
    if (resetHalaman) {
        halamanAktif = 1;
    }

    const kata = document.getElementById("cari").value.toLowerCase().trim();
    const dipilih = [...document.querySelectorAll('input[name="kategori"]:checked')]
        .map(function(k) { return k.value; });
    const semuaKategori = dipilih.includes("Semua") || dipilih.length === 0;

    const min = parseInt(document.getElementById("harga-min").value);
    const max = parseInt(document.getElementById("harga-max").value);
    const hanyaTersedia = document.getElementById("stok-tersedia").checked;
    const urutan = document.getElementById("urutan").value;

    let hasil = dataProduk.filter(function(p) {
        if (kata && !p.nama.toLowerCase().includes(kata)) return false;
        if (!semuaKategori && !dipilih.includes(p.kategori)) return false;
        if (!isNaN(min) && p.harga < min) return false;
        if (!isNaN(max) && p.harga > max) return false;
        if (hanyaTersedia && p.stok <= 0) return false;
        return true;
    });

    if (urutan === "termurah") hasil.sort(function(a, b) { return a.harga - b.harga; });
    if (urutan === "termahal") hasil.sort(function(a, b) { return b.harga - a.harga; });
    if (urutan === "nama") hasil.sort(function(a, b) { return a.nama.localeCompare(b.nama); });

    tampilkanKatalog(hasil);
}

document.querySelectorAll('input[name="kategori"]').forEach(function(k) {
    k.addEventListener("change", function() {
        const semua = document.getElementById("kategori-semua");

        if (k === semua && semua.checked) {
            document.querySelectorAll(".kategori-grid input").forEach(function(x) {
                x.checked = false;
            });
        } else if (k !== semua && k.checked) {
            semua.checked = false;
        }

        const adaYangDipilih = document.querySelectorAll('input[name="kategori"]:checked').length > 0;
        if (!adaYangDipilih) semua.checked = true;

        cariProduk();
    });
});

/* DETAIL PRODUK */

function pindahSlide(nomor) {
    const slider = document.getElementById("slider");
    slider.scrollTo({ left: slider.clientWidth * nomor, behavior: "smooth" });
}

function slideSekarang() {
    const slider = document.getElementById("slider");
    return Math.round(slider.scrollLeft / slider.clientWidth);
}

function tandaiThumbnail(nomor) {
    document.querySelectorAll("#daftar-gambar img").forEach(function(thumb, i) {
        thumb.classList.toggle("aktif", i === nomor);
    });
}

function tampilGambarDetail(p) {
    const slider = document.getElementById("slider");
    const thumbs = document.getElementById("daftar-gambar");

    slider.replaceChildren();
    thumbs.replaceChildren();

    p.gambar.forEach(function(src, i) {
        const slide = document.createElement("img");
        slide.className = "slide";
        slide.src = src;
        slide.alt = p.nama;
        slider.appendChild(slide);

        const thumb = document.createElement("img");
        thumb.src = src;
        thumb.alt = p.nama;
        thumb.addEventListener("click", function() {
            pindahSlide(i);
        });
        thumbs.appendChild(thumb);
    });

    // panah disembunyikan kalau fotonya cuma satu
    const banyak = p.gambar.length > 1;
    document.getElementById("slider-kiri").style.display = banyak ? "block" : "none";
    document.getElementById("slider-kanan").style.display = banyak ? "block" : "none";

    slider.scrollLeft = 0;
    tandaiThumbnail(0);
}

document.getElementById("slider").addEventListener("scroll", function() {
    tandaiThumbnail(slideSekarang());
});

document.getElementById("slider-kiri").addEventListener("click", function() {
    pindahSlide(Math.max(slideSekarang() - 1, 0));
});

document.getElementById("slider-kanan").addEventListener("click", function() {
    const jumlah = document.querySelectorAll("#slider .slide").length;
    pindahSlide(Math.min(slideSekarang() + 1, jumlah - 1));
});

function lihatDetail(id) {
    const p = dataProduk.find(function(x) { return x.id === id; });

    if (!p) {
        halaman("katalog", null, true);
        history.replaceState(null, "", "#katalog");
        return;
    }

    produkTerpilih = p;

    document.getElementById("breadcrumb-produk").textContent = p.nama;
    document.getElementById("detail-nama").textContent = p.nama;
    document.getElementById("detail-harga").textContent = formatRupiah(p.harga);
    document.getElementById("detail-deskripsi").textContent = p.deskripsi;

    const stok = document.getElementById("detail-stok");
    stok.textContent = p.stok > 0 ? "Stok: " + p.stok : "Stok habis";
    stok.classList.toggle("habis", p.stok <= 0);

    tampilGambarDetail(p);

    // sembunyikan kotak spesifikasi kalau kosong
    document.querySelector(".spesifikasi").style.display =
        p.spesifikasi.length ? "block" : "none";

    tampilkanSpesifikasi(p);
    halaman("detail", null, true);
    history.pushState(null, "", "#detail-" + id);
}

function hubungiWA() {
    const nama = produkTerpilih ? produkTerpilih.nama : "produk";
    const teks = "Halo Padi Elektro, saya tertarik dengan produk " + nama + ".";
    window.open("https://wa.me/6281521676067?text=" + encodeURIComponent(teks), "_blank");
}

/* KONTAK */

function kirim(event) {
    event.preventDefault();

    const nama = document.getElementById("nama").value.trim();
    const pesan = document.getElementById("pesan").value.trim();

    const teks = "Halo Padi Elektro, saya " + nama + ".\n\n" + pesan;
    window.open("https://wa.me/6281521676067?text=" + encodeURIComponent(teks), "_blank");

    event.target.reset();
}

/* SPESIFIKASI */

function tampilkanSpesifikasi(produk) {
    const wadah = document.getElementById("daftar-spesifikasi");

    wadah.replaceChildren();

    produk.spesifikasi.forEach(item => {
        const baris = document.createElement("div");
        baris.classList.add("spesifikasi-item");

        const nama = document.createElement("span");
        nama.textContent = item.nama;

        const nilai = document.createElement("span");
        nilai.textContent = ": " + item.nilai;

        baris.appendChild(nama);
        baris.appendChild(nilai);

        wadah.appendChild(baris);
    });
}

/* ADMIN */

function tambah() {
    let nama = prompt("Nama produk:");
    if (!nama) return;

    let tabel = document.getElementById("tabel");
    let baris = tabel.insertRow();

    baris.insertCell().textContent = "Gambar";
    baris.insertCell().textContent = nama;
    baris.insertCell().textContent = "Elektronika";
    baris.insertCell().textContent = "Rp500";
    baris.insertCell().textContent = "0";

    const aksi = baris.insertCell();

    const tombolEdit = document.createElement("button");
    tombolEdit.type = "button";
    tombolEdit.textContent = "Edit";
    tombolEdit.addEventListener("click", edit);

    const tombolHapus = document.createElement("button");
    tombolHapus.type = "button";
    tombolHapus.textContent = "Hapus";
    tombolHapus.addEventListener("click", function() {
        hapus(tombolHapus);
    });

    aksi.append(tombolEdit, " ", tombolHapus);
}

function edit() {
    alert("Fitur edit produk masih berupa rancangan.");
}

function hapus(tombol) {
    if (confirm("Hapus produk ini?")) {
        tombol.parentElement.parentElement.remove();
    }
}

/* START */

function bukaDariUrl() {
    const hash = location.hash.replace("#", "") || "beranda";

    if (hash.startsWith("detail-")) {
        lihatDetail(Number(hash.replace("detail-", "")));
        history.replaceState(null, "", "#" + hash);
    } else if (document.getElementById(hash)) {
        halaman(hash, null, true);
    } else {
        halaman("beranda", null, true);
    }
}

tampilUnggulan();
cariProduk();
bukaDariUrl();

// tombol Back/Forward browser
window.addEventListener("popstate", bukaDariUrl);