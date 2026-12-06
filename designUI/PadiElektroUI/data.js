const produkAwal = [
    {
        id: 1,
        nama: "Resistor 1K Ohm",
        harga: 500,
        stok: 150,
        gambar: "assets/image/resistor.jfif",
        unggulan: true
    },
    {
        id: 2,
        nama: "Resistor 10K Ohm",
        harga: 500,
        stok: 120,
        gambar: "assets/image/resistor.jfif",
        unggulan: true
    },
    {
        id: 3,
        nama: "Resistor 220 Ohm",
        harga: 500,
        stok: 100,
        gambar: "assets/image/resistor.jfif",
        unggulan: true
    },
    {
        id: 4,
        nama: "Resistor 470 Ohm",
        harga: 500,
        stok: 90,
        gambar: "assets/image/resistor.jfif",
        unggulan: true
    },
    {
        id: 5,
        nama: "Power Supply 12V",
        harga: 25000,
        stok: 20,
        gambar: "assets/image/powersupply.jfif",
        unggulan: true
    }
];

function ambilProduk() {
    const data = localStorage.getItem("produk");

    if (data === null) {
        localStorage.setItem("produk", JSON.stringify(produkAwal));
        return produkAwal;
    }

    return JSON.parse(data);
}