
function halaman(id) {
    document.querySelectorAll(".halaman").forEach(function(item) {
        item.style.display = "none";
    });

    document.getElementById(id).style.display = "block";
    window.scrollTo(0, 0);
}

function detail() {
    halaman("detail");
}

function cariProduk() {
    let kata = document.getElementById("cari").value.toLowerCase();
    let produk = document.querySelectorAll("#daftar-produk .card");

    produk.forEach(function(item) {
        item.style.display = item.innerText.toLowerCase().includes(kata) ? "block" : "none";
    });
}

function kirim(event) {
    event.preventDefault();
    alert("Pesan berhasil dikirim!");
}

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

function tambah() {
    let nama = prompt("Nama produk:");
    if (!nama) return;

    let tabel = document.getElementById("tabel");
    let baris = tabel.insertRow();

    baris.innerHTML = `
        <td>Gambar</td>
        <td>${nama}</td>
        <td>Elektronika</td>
        <td>Rp500</td>
        <td>0</td>
        <td><button onclick="edit()">Edit</button> <button onclick="hapus(this)">Hapus</button></td>
    `
}

function edit() {
    alert("Fitur edit produk masih berupa rancangan.");
}

function hapus(tombol) {
    if (confirm("Hapus produk ini?")) {
        tombol.parentElement.parentElement.remove();
    }
}
