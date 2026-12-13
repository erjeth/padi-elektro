
const tabel = document.getElementById("tabel");
const cari = document.getElementById("cari");
const kategori = document.getElementById("kategori");
const urutan = document.getElementById("urutan");

const loginPage = document.getElementById("loginPage");
const adminApp = document.getElementById("adminApp");
const formLogin = document.getElementById("formLogin");

const modalProduk = document.getElementById("modalProduk");
const modalHapus = document.getElementById("modalHapus");
const formProduk = document.getElementById("formProduk");

const inputGambar = document.getElementById("gambarProduk");
const previewGambar = document.getElementById("previewGambar");
const teksUpload = document.getElementById("teksUpload");

let daftarProduk = JSON.parse(localStorage.getItem("padiElektroProduk")) ||
    JSON.parse(JSON.stringify(produk));

let idEdit = null;
let idHapus = null;
let gambarBaru = "";
let halaman = 1;
const batasProduk = 6;

function simpanData() {
    try {
        localStorage.setItem("padiElektroProduk", JSON.stringify(daftarProduk));
        return true;
    } catch (error) {
        tampilkanToast("Penyimpanan penuh. Kurangi ukuran gambar.");
        return false;
    }
}

function rupiah(angka) {
    return "Rp" + Number(angka).toLocaleString("id-ID");
}

function aman(teks) {
    return String(teks ?? "").replace(/[&<>"']/g, karakter => ({
        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#039;"
    })[karakter]);
}

function gambar(item) {
    return item.gambar && item.gambar.length
        ? item.gambar[0]
        : "assets/image/komponen.JPG";
}

function tampilkan() {
    let data = [...daftarProduk];

    data = data.filter(item =>
        item.nama.toLowerCase().includes(cari.value.toLowerCase()) &&
        (kategori.value === "" || item.kategori === kategori.value)
    );

    if (urutan.value === "termurah") {
        data.sort((a, b) => a.harga - b.harga);
    }

    if (urutan.value === "termahal") {
        data.sort((a, b) => b.harga - a.harga);
    }

    const totalHalaman = Math.max(1, Math.ceil(data.length / batasProduk));

    halaman = Math.min(halaman, totalHalaman);

    const awal = (halaman - 1) * batasProduk;
    const dataHalaman = data.slice(awal, awal + batasProduk);

    tabel.innerHTML = "";

    if (dataHalaman.length === 0) {
        tabel.innerHTML = `
            <tr>
                <td colspan="6" class="kosong">Produk tidak ditemukan.</td>
            </tr>
        `;
    }

    dataHalaman.forEach(item => {
        tabel.innerHTML += `
            <tr>
                <td>
                    <img src="${aman(gambar(item))}"
                    alt="${aman(item.nama)}"
                    onerror="this.style.display='none'">
                </td>
                <td>${aman(item.nama)}</td>
                <td>${aman(item.kategori)}</td>
                <td>${rupiah(item.harga)}</td>
                <td>${item.stok}</td>
                <td>
                    <button class="edit" data-action="edit" data-id="${item.id}">✎</button>
                    <button class="hapus" data-action="hapus" data-id="${item.id}">♜</button>
                </td>
            </tr>
        `;
    });

    document.getElementById("jumlah").textContent =
        `Menampilkan ${data.length === 0 ? 0 : awal + 1}-${Math.min(awal + batasProduk, data.length)} dari ${data.length} produk`;

    tampilkanPagination(totalHalaman);
}

function tampilkanPagination(total) {
    const pagination = document.getElementById("pagination");

    pagination.innerHTML = "";

    const sebelumnya = document.createElement("button");
    sebelumnya.textContent = "‹";
    sebelumnya.disabled = halaman === 1;

    sebelumnya.onclick = () => {
        halaman--;
        tampilkan();
    };

    pagination.appendChild(sebelumnya);

    for (let i = 1; i <= total; i++) {
        const tombol = document.createElement("button");
        tombol.textContent = i;

        if (i === halaman) {
            tombol.classList.add("aktif");
        }

        tombol.onclick = () => {
            halaman = i;
            tampilkan();
        };

        pagination.appendChild(tombol);
    }

    const berikutnya = document.createElement("button");
    berikutnya.textContent = "›";
    berikutnya.disabled = halaman === total;

    berikutnya.onclick = () => {
        halaman++;
        tampilkan();
    };

    pagination.appendChild(berikutnya);
}

function tampilkanToast(pesan) {
    const toast = document.getElementById("toast");

    toast.textContent = pesan;
    toast.classList.add("aktif");

    setTimeout(() => {
        toast.classList.remove("aktif");
    }, 2500);
}

function bukaTambah() {
    idEdit = null;
    gambarBaru = "";

    formProduk.reset();
    previewGambar.src = "";
    previewGambar.classList.remove("ada");

    teksUpload.textContent = "＋ Pilih gambar produk";
    document.getElementById("judulModal").textContent = "Tambah Produk";

    modalProduk.classList.add("aktif");
}

function bukaEdit(id) {
    const item = daftarProduk.find(produk => produk.id === id);

    if (!item) return;

    idEdit = id;
    gambarBaru = "";

    document.getElementById("namaProduk").value = item.nama;
    document.getElementById("kategoriProduk").value = item.kategori;
    document.getElementById("hargaProduk").value = item.harga;
    document.getElementById("stokProduk").value = item.stok;

    previewGambar.src = gambar(item);
    previewGambar.classList.add("ada");

    teksUpload.textContent = "Ganti gambar produk";
    document.getElementById("judulModal").textContent = "Edit Produk";

    modalProduk.classList.add("aktif");
}

function bukaHapus(id) {
    idHapus = id;
    modalHapus.classList.add("aktif");
}

function tutupModal(id) {
    document.getElementById(id).classList.remove("aktif");
}

document.getElementById("tombolTambah").addEventListener("click", bukaTambah);

tabel.addEventListener("click", event => {
    const tombol = event.target.closest("button[data-action]");

    if (!tombol) return;

    const id = Number(tombol.dataset.id);

    if (tombol.dataset.action === "edit") {
        bukaEdit(id);
    }

    if (tombol.dataset.action === "hapus") {
        bukaHapus(id);
    }
});

document.querySelectorAll("[data-close]").forEach(tombol => {
    tombol.addEventListener("click", () => {
        tutupModal(tombol.dataset.close);
    });
});

[modalProduk, modalHapus].forEach(modal => {
    modal.addEventListener("click", event => {
        if (event.target === modal) {
            modal.classList.remove("aktif");
        }
    });
});

inputGambar.addEventListener("change", () => {
    const file = inputGambar.files[0];

    if (!file) return;

    if (!file.type.startsWith("image/")) {
        tampilkanToast("File harus berupa gambar.");
        inputGambar.value = "";
        return;
    }

    if (file.size > 1024 * 1024) {
        tampilkanToast("Ukuran gambar maksimal 1 MB.");
        inputGambar.value = "";
        return;
    }

    const reader = new FileReader();

    reader.onload = event => {
        gambarBaru = event.target.result;
        previewGambar.src = gambarBaru;
        previewGambar.classList.add("ada");
        teksUpload.textContent = file.name;
    };

    reader.readAsDataURL(file);
});

formProduk.addEventListener("submit", event => {
    event.preventDefault();

    const nama = document.getElementById("namaProduk").value.trim();
    const kategoriBaru = document.getElementById("kategoriProduk").value;
    const harga = Number(document.getElementById("hargaProduk").value);
    const stok = Number(document.getElementById("stokProduk").value);

    if (!nama || !kategoriBaru || harga < 0 || stok < 0) {
        tampilkanToast("Periksa kembali data produk.");
        return;
    }

    if (idEdit !== null) {
        const index = daftarProduk.findIndex(item => item.id === idEdit);

        daftarProduk[index] = {
            ...daftarProduk[index],
            nama,
            kategori: kategoriBaru,
            harga,
            stok,
            gambar: gambarBaru
                ? [gambarBaru]
                : daftarProduk[index].gambar
        };
    } else {
        daftarProduk.unshift({
            id: Date.now(),
            nama,
            kategori: kategoriBaru,
            harga,
            stok,
            unggulan: false,
            deskripsi: "",
            gambar: gambarBaru
                ? [gambarBaru]
                : ["assets/image/komponen.JPG"],
            spesifikasi: []
        });
    }

    if (!simpanData()) return;

    tutupModal("modalProduk");
    halaman = 1;
    tampilkan();

    tampilkanToast(idEdit === null
        ? "Produk berhasil ditambahkan."
        : "Produk berhasil diperbarui."
    );

    idEdit = null;
    gambarBaru = "";
});

document.getElementById("konfirmasiHapus").addEventListener("click", () => {
    daftarProduk = daftarProduk.filter(item => item.id !== idHapus);

    if (!simpanData()) return;

    tutupModal("modalHapus");
    tampilkan();
    tampilkanToast("Produk berhasil dihapus.");

    idHapus = null;
});

cari.addEventListener("input", () => {
    halaman = 1;
    tampilkan();
});

kategori.addEventListener("change", () => {
    halaman = 1;
    tampilkan();
});

urutan.addEventListener("change", () => {
    halaman = 1;
    tampilkan();
});

formLogin.addEventListener("submit", event => {
    event.preventDefault();

    loginPage.style.display = "none";
    adminApp.style.display = "block";

    tampilkan();
});

document.getElementById("logout").addEventListener("click", () => {
    adminApp.style.display = "none";
    loginPage.style.display = "flex";
    formLogin.reset();
});

tampilkan();
