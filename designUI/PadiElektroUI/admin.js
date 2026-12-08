
const tabel = document.getElementById("tabel");
const cari = document.getElementById("cari");
const kategori = document.getElementById("kategori");
const urutan = document.getElementById("urutan");

let produk = [
    {nama: "Resistor 1K Ohm", kategori: "Komponen Elektronika", harga: 500, stok: 150},
    {nama: "Resistor 10K Ohm", kategori: "Komponen Elektronika", harga: 500, stok: 120},
    {nama: "Resistor 220 Ohm", kategori: "Komponen Elektronika", harga: 500, stok: 100},
    {nama: "Resistor 470 Ohm", kategori: "Komponen Elektronika", harga: 500, stok: 90},
    {nama: "Resistor 2K Ohm", kategori: "Komponen Elektronika", harga: 500, stok: 80},
    {nama: "Resistor 5K Ohm", kategori: "Komponen Elektronika", harga: 500, stok: 70}
];

function tampilkan() {
    let data = [...produk];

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

    tabel.innerHTML = "";

    data.forEach((item, index) => {
        tabel.innerHTML += `
            <tr>
                <td><img src="assets/resistor.png" alt="Resistor"></td>
                <td>${item.nama}</td>
                <td>${item.kategori}</td>
                <td>Rp${item.harga}</td>
                <td>${item.stok}</td>
                <td>
                    <button class="edit" onclick="edit(${index})">✎</button>
                    <button class="hapus" onclick="hapus(${index})">♜</button>
                </td>
            </tr>
        `;
    });

    document.getElementById("jumlah").textContent =
        `Menampilkan: ${data.length} produk`;
}

function tambah() {
    let nama = prompt("Nama produk:");
    if (!nama) return;

    let harga = Number(prompt("Harga produk:"));
    let stok = Number(prompt("Jumlah stok:"));

    produk.push({
        nama: nama,
        kategori: "Komponen Elektronika",
        harga: harga,
        stok: stok
    });

    tampilkan();
}

function edit(index) {
    let nama = prompt("Nama produk:", produk[index].nama);
    if (!nama) return;

    produk[index].nama = nama;
    tampilkan();
}

function hapus(index) {
    if (confirm("Hapus produk ini?")) {
        produk.splice(index, 1);
        tampilkan();
    }
}

cari.addEventListener("input", tampilkan);
kategori.addEventListener("change", tampilkan);
urutan.addEventListener("change", tampilkan);

tampilkan();
