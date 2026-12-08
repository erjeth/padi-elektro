
const produk = [
    {
        id: 1,
        nama: "Resistor 1K Ohm",
        kategori: "Komponen Elektronika",
        harga: 500,
        stok: 150,
        unggulan: true,
        deskripsi: "Resistor 1K Ohm merupakan komponen elektronika pasif yang berfungsi untuk membatasi arus listrik dan mengatur tegangan dalam suatu rangkaian elektronik.",
        gambar: [
            "assets/image/resistor.jfif",
            "assets/image/resistor.jfif",
            "assets/image/resistor.jfif",
            "assets/image/resistor.jfif"
        ],
        spesifikasi: [
            { nama: "Resistansi", nilai: "1K Ohm" },
            { nama: "Toleransi", nilai: "±5%" },
            { nama: "Daya", nilai: "¼ Watt" },
            { nama: "Tipe", nilai: "Axial Through Hole" },
            { nama: "Jumlah Kaki", nilai: "2" }
        ]
    },
    {
        id: 2,
        nama: "Resistor 10K Ohm",
        kategori: "Komponen Elektronika",
        harga: 500,
        stok: 120,
        unggulan: true,
        deskripsi: "Resistor 10K Ohm digunakan untuk membatasi arus dan mengatur tegangan dalam rangkaian elektronik.",
        gambar: [
            "assets/image/resistor.jfif",
            "assets/image/resistor.jfif",
            "assets/image/resistor.jfif",
            "assets/image/resistor.jfif"
        ],
        spesifikasi: [
            { nama: "Resistansi", nilai: "10K Ohm" },
            { nama: "Toleransi", nilai: "±5%" },
            { nama: "Daya", nilai: "¼ Watt" },
            { nama: "Tipe", nilai: "Axial Through Hole" },
            { nama: "Jumlah Kaki", nilai: "2" }
        ]
    },
    {
        id: 3,
        nama: "Resistor 220 Ohm",
        kategori: "Komponen Elektronika",
        harga: 500,
        stok: 100,
        unggulan: false,
        deskripsi: "Resistor 220 Ohm digunakan untuk membatasi arus listrik, misalnya pada rangkaian LED.",
        gambar: [
            "assets/image/resistor.jfif",
            "assets/image/resistor.jfif",
            "assets/image/resistor.jfif",
            "assets/image/resistor.jfif"
        ],
        spesifikasi: [
            { nama: "Resistansi", nilai: "220 Ohm" },
            { nama: "Toleransi", nilai: "±5%" },
            { nama: "Daya", nilai: "¼ Watt" },
            { nama: "Tipe", nilai: "Axial Through Hole" },
            { nama: "Jumlah Kaki", nilai: "2" }
        ]
    },
    {
        id: 4,
        nama: "Resistor 470 Ohm",
        kategori: "Komponen Elektronika",
        harga: 500,
        stok: 90,
        unggulan: false,
        deskripsi: "Resistor 470 Ohm berfungsi menghambat aliran arus listrik dan membantu mengatur tegangan dalam rangkaian.",
        gambar: [
            "assets/image/resistor.jfif",
            "assets/image/resistor.jfif",
            "assets/image/resistor.jfif",
            "assets/image/resistor.jfif"
        ],
        spesifikasi: [
            { nama: "Resistansi", nilai: "470 Ohm" },
            { nama: "Toleransi", nilai: "±5%" },
            { nama: "Daya", nilai: "¼ Watt" },
            { nama: "Tipe", nilai: "Axial Through Hole" },
            { nama: "Jumlah Kaki", nilai: "2" }
        ]
    },
    {
        id: 5,
        nama: "Power Supply 12V",
        kategori: "Power Supply",
        harga: 25000,
        stok: 20,
        unggulan: true,
        deskripsi: "Power Supply 12V merupakan perangkat untuk menyediakan tegangan DC 12V bagi rangkaian elektronik.",
        gambar: [
            "assets/image/powersupply.jfif",
            "assets/image/powersupply.jfif",
            "assets/image/powersupply.jfif",
            "assets/image/powersupply.jfif"
        ],
        spesifikasi: [
            { nama: "Tegangan Output", nilai: "12V DC" },
            { nama: "Jenis Output", nilai: "DC" },
            { nama: "Fungsi", nilai: "Catu Daya Elektronik" },
            { nama: "Tipe", nilai: "Power Supply" }
        ]
    },
    {
        id: 6,
        nama: "Solder Listrik 40W",
        kategori: "Peralatan Servis",
        harga: 35000,
        stok: 15,
        unggulan: true,
        deskripsi: "Solder listrik 40W digunakan untuk menyambungkan komponen elektronik menggunakan timah solder dengan bantuan panas.",
        gambar: [
            "assets/image/solder.jfif",
            "assets/image/solder.jfif",
            "assets/image/solder.jfif",
            "assets/image/solder.jfif"
        ],
        spesifikasi: [
            { nama: "Daya", nilai: "40 Watt" },
            { nama: "Tegangan", nilai: "220V" },
            { nama: "Tipe", nilai: "Solder Listrik" },
            { nama: "Sumber Panas", nilai: "Elemen Pemanas" }
        ]
    },
    {
        id: 7,
        nama: "Solder Listrik 60W",
        kategori: "Peralatan Servis",
        harga: 65000,
        stok: 10,
        unggulan: false,
        deskripsi: "Solder listrik 60W digunakan untuk pekerjaan penyolderan komponen elektronik.",
        gambar: [
            "assets/image/solder.jfif",
            "assets/image/solder.jfif",
            "assets/image/solder.jfif",
            "assets/image/solder.jfif"
        ],
        spesifikasi: [
            { nama: "Daya", nilai: "60 Watt" },
            { nama: "Tegangan", nilai: "220V" },
            { nama: "Tipe", nilai: "Solder Listrik" }
        ]
    },
    {
        id: 8,
        nama: "Solder Adjustable 60W",
        kategori: "Peralatan Servis",
        harga: 85000,
        stok: 8,
        unggulan: true,
        deskripsi: "Solder adjustable 60W memiliki pengaturan suhu yang dapat disesuaikan dengan kebutuhan penyolderan.",
        gambar: [
            "assets/image/solder.jfif",
            "assets/image/solder.jfif",
            "assets/image/solder.jfif",
            "assets/image/solder.jfif"
        ],
        spesifikasi: [
            { nama: "Daya", nilai: "60 Watt" },
            { nama: "Pengaturan Suhu", nilai: "Adjustable" },
            { nama: "Tegangan", nilai: "220V" }
        ]
    },
    {
        id: 9,
        nama: "Solder Station 936",
        kategori: "Peralatan Servis",
        harga: 185000,
        stok: 5,
        unggulan: false,
        deskripsi: "Solder Station 936 merupakan perangkat penyolderan dengan pengaturan suhu untuk pekerjaan perbaikan komponen elektronik.",
        gambar: [
            "assets/image/solder.jfif",
            "assets/image/solder.jfif",
            "assets/image/solder.jfif",
            "assets/image/solder.jfif"
        ],
        spesifikasi: [
            { nama: "Model", nilai: "936" },
            { nama: "Pengaturan Suhu", nilai: "Adjustable" },
            { nama: "Tipe", nilai: "Solder Station" }
        ]
    },
];
