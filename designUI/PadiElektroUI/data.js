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


const produk = [
    {
        id: 1,
        nama: "Resistor 1K Ohm",
        kategori: "Komponen Elektronika",
        harga: 500,
        stok: 150,
        deskripsi: "Resistor 1K Ohm merupakan komponen elektronika pasif yang berfungsi untuk membatasi arus listrik dan mengatur tegangan dalam suatu rangkaian elektronik.",

        gambar: [
            "assets/image/resistor1k.JPG",
            "assets/image/resistor1k-2.JPG",
            "assets/image/resistor1k-3.JPG",
            "assets/image/resistor1k-4.JPG"
        ],

        spesifikasi: [
            { nama: "Resistansi", nilai: "1K Ohm" },
            { nama: "Toleransi", nilai: "±5%" },
            { nama: "Daya", nilai: "¼ Watt" },
            { nama: "Tipe", nilai: "Axial Through Hole" },
            { nama: "Jumlah Kaki", nilai: "2" }
        ]
    }
];
