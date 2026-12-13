
const API = {
    produk: "../../padielektro/api/produk-list.php",
    kategori: "../../padielektro/api/kategori-list.php"
};

const tabel = document.getElementById("tabel");
const cari = document.getElementById("cari");
const kategori = document.getElementById("kategori");
const urutan = document.getElementById("urutan");
const pagination = document.getElementById("pagination");
const jumlah = document.getElementById("jumlah");

const modalProduk = document.getElementById("modalProduk");
const modalHapus = document.getElementById("modalHapus");
const formProduk = document.getElementById("formProduk");

const inputGambar = document.getElementById("gambarProduk");
const previewGambar = document.getElementById("previewGambar");
const teksUpload = document.getElementById("teksUpload");

let daftarProduk = [];
let halaman = 1;
let totalHalaman = 1;
let idHapus = null;
let timerCari;


// FORMAT DAN NOTIFIKASI

function rupiah(angka) {
    return "Rp " + Number(angka || 0).toLocaleString("id-ID");
}

function notifikasi(pesan) {
    const toast = document.getElementById("toast");

    toast.textContent = pesan;
    toast.classList.add("aktif");

    setTimeout(() => toast.classList.remove("aktif"), 2500);
}

// AMBIL DATA API

async function ambilData(url) {
    const response = await fetch(url);
    const hasil = await response.json();

    if (!response.ok || !hasil.sukses) {
        throw new Error(hasil.pesan || "Gagal mengambil data.");
    }

    return hasil.data;
}

// KATEGORI

async function tampilkanKategori() {
    try {
        const data = await ambilData(API.kategori);

        [kategori, document.getElementById("kategoriProduk")]
            .forEach((select, index) => {
                const pilihanAwal = index === 0
                    ? "Semua Kategori"
                    : "Pilih Kategori";

                select.replaceChildren();

                const awal = document.createElement("option");
                awal.value = "";
                awal.textContent = pilihanAwal;
                select.appendChild(awal);

                data.kategori.forEach(item => {
                    const option = document.createElement("option");
                    option.value = item.id_kategori;
                    option.textContent = item.nama_kategori;
                    select.appendChild(option);
                });
            });

    } catch (error) {
        notifikasi(error.message);
    }
}

// PRODUK

async function tampilkanProduk() {
    const parameter = new URLSearchParams({
        halaman,
        per_halaman: 6,
        urut: {
            terbaru: "terbaru",
            termurah: "harga_asc",
            termahal: "harga_desc"
        }[urutan.value] || "terbaru"
    });

    if (cari.value.trim()) {
        parameter.set("q", cari.value.trim());
    }

    if (kategori.value) {
        parameter.append("kategori[]", kategori.value);
    }

    tabel.replaceChildren();

    try {
        const data = await ambilData(
            `${API.produk}?${parameter}`
        );

        daftarProduk = data.produk;
        halaman = data.paginasi.halaman;
        totalHalaman = data.paginasi.total_halaman;

        daftarProduk.forEach(item => {
            const baris = document.createElement("tr");

            const gambar = document.createElement("img");
            gambar.src = item.gambar_url || "assets/image/komponen.JPG";
            gambar.alt = item.nama_produk;

            const kolomGambar = document.createElement("td");
            kolomGambar.appendChild(gambar);

            const kolomNama = document.createElement("td");
            kolomNama.textContent = item.nama_produk;

            const kolomKategori = document.createElement("td");
            kolomKategori.textContent = item.nama_kategori;

            const kolomHarga = document.createElement("td");
            kolomHarga.textContent = rupiah(item.harga_jual);

            const kolomStok = document.createElement("td");
            kolomStok.textContent = item.stok;

            const kolomAksi = document.createElement("td");

            const edit = document.createElement("button");
            edit.textContent = "✎";
            edit.className = "edit";
            edit.addEventListener("click", () => editProduk(item));

            const hapus = document.createElement("button");
            hapus.textContent = "Hapus";
            hapus.className = "hapus";
            hapus.addEventListener("click", () => {
                idHapus = item.id_produk;
                modalHapus.classList.add("aktif");
            });

            kolomAksi.append(edit, hapus);

            baris.append(
                kolomGambar,
                kolomNama,
                kolomKategori,
                kolomHarga,
                kolomStok,
                kolomAksi
            );

            tabel.appendChild(baris);
        });

        if (daftarProduk.length === 0) {
            const baris = document.createElement("tr");
            const kolom = document.createElement("td");

            kolom.colSpan = 6;
            kolom.className = "kosong";
            kolom.textContent = "Produk tidak ditemukan.";

            baris.appendChild(kolom);
            tabel.appendChild(baris);
        }

        const total = data.paginasi.total;
        const awal = total ? (halaman - 1) * 6 + 1 : 0;
        const akhir = Math.min(halaman * 6, total);

        jumlah.textContent =
            `Menampilkan ${awal}-${akhir} dari ${total} produk`;

        tampilkanPagination();

    } catch (error) {
        const baris = document.createElement("tr");
        const kolom = document.createElement("td");

        kolom.colSpan = 6;
        kolom.className = "kosong";
        kolom.textContent = error.message;

        baris.appendChild(kolom);
        tabel.appendChild(baris);

        jumlah.textContent = "Gagal memuat produk.";
        pagination.replaceChildren();
    }
}

// PAGINATION

function tampilkanPagination() {
    pagination.replaceChildren();

    if (totalHalaman <= 1) return;

    for (let i = 1; i <= totalHalaman; i++) {
        const tombol = document.createElement("button");

        tombol.textContent = i;

        if (i === halaman) tombol.classList.add("aktif");

        tombol.addEventListener("click", () => {
            halaman = i;
            tampilkanProduk();
        });

        pagination.appendChild(tombol);
    }
}

// MODAL PRODUK

function editProduk(item) {
    document.getElementById("namaProduk").value = item.nama_produk;
    document.getElementById("kategoriProduk").value = item.id_kategori;
    document.getElementById("hargaProduk").value = item.harga_jual;
    document.getElementById("stokProduk").value = item.stok;

    previewGambar.src = item.gambar_url || "assets/image/komponen.JPG";
    previewGambar.classList.add("ada");

    teksUpload.textContent = "Ganti gambar produk";
    document.getElementById("judulModal").textContent = "Edit Produk";

    modalProduk.classList.add("aktif");

    notifikasi("Edit belum terhubung ke API.");
}

document.getElementById("tombolTambah").addEventListener("click", () => {
    formProduk.reset();

    previewGambar.src = "";
    previewGambar.classList.remove("ada");

    teksUpload.textContent = "＋ Pilih gambar produk";
    document.getElementById("judulModal").textContent = "Tambah Produk";

    modalProduk.classList.add("aktif");
});

// GAMBAR

inputGambar.addEventListener("change", () => {
    const file = inputGambar.files[0];

    if (!file) return;

    const pembaca = new FileReader();

    pembaca.onload = () => {
        previewGambar.src = pembaca.result;
        previewGambar.classList.add("ada");
        teksUpload.textContent = file.name;
    };

    pembaca.readAsDataURL(file);
});

// TOMBOL DAN FILTER

cari.addEventListener("input", () => {
    clearTimeout(timerCari);

    timerCari = setTimeout(() => {
        halaman = 1;
        tampilkanProduk();
    }, 350);
});

kategori.addEventListener("change", () => {
    halaman = 1;
    tampilkanProduk();
});

urutan.addEventListener("change", () => {
    halaman = 1;
    tampilkanProduk();
});

document.querySelectorAll("[data-close]").forEach(tombol => {
    tombol.addEventListener("click", () => {
        document.getElementById(tombol.dataset.close)
            .classList.remove("aktif");
    });
});

formProduk.addEventListener("submit", event => {
    event.preventDefault();
    notifikasi("Simpan produk belum terhubung ke API.");
});

document.getElementById("konfirmasiHapus").addEventListener("click", () => {
    if (idHapus === null) return;

    notifikasi("Hapus produk belum terhubung ke API.");
    modalHapus.classList.remove("aktif");
    idHapus = null;
});

document.getElementById("formLogin").addEventListener("submit", event => {
    event.preventDefault();
    notifikasi("Login belum terhubung ke backend.");
});

document.getElementById("logout").addEventListener("click", () => {
    notifikasi("Logout belum terhubung ke backend.");
});


// MULAI
async function mulai() {
    await tampilkanKategori();
    await tampilkanProduk();
}

mulai();
