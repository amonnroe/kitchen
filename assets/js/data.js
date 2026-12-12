// KIT/CHEN Static Data & LocalStorage State
window.KITCHEN_DATA = {
    categories: [
        { slug: 'espresso', name: 'Mesin Kopi & Barista', short: 'Kopi & Bar', icon: 'coffee' },
        { slug: 'cooking', name: 'Kompor & Heavy Cooking', short: 'Heavy Cooking', icon: 'flame' },
        { slug: 'stainless', name: 'Stainless Prep & Table', short: 'Stainless Prep', icon: 'table' },
        { slug: 'chiller', name: 'Chiller & Freezer', short: 'Pendingin', icon: 'snowflake' },
        { slug: 'bakery', name: 'Mesin Bakery & Oven', short: 'Bakery', icon: 'microwave' },
        { slug: 'utensils', name: 'Pisau & Peralatan Dapur', short: 'Peralatan', icon: 'utensils' }
    ],
    products: [
        {
            id: 1,
            sku: 'ESP-PRO-2G',
            category: 'espresso',
            category_name: 'Mesin Kopi & Barista',
            name: 'Commercial 2-Group Espresso Machine Pro-Barista 3200W',
            desc: 'Dual boiler rotary pump independen dengan pre-infusion otomatis untuk kafe volume tinggi.',
            price: 48500000,
            wholesale_min: 2,
            wholesale_price: 42000000,
            stock: 8,
            badge: 'READY STOCK',
            engrave_ready: true,
            rating: '4.9',
            reviews: 24,
            warranty: '2 Tahun Servis & Sparepart',
            img: 'https://images.unsplash.com/photo-1587080413959-06b859fb107d?auto=format&fit=crop&w=800&q=80'
        },
        {
            id: 2,
            sku: 'HD-STV-4B',
            category: 'cooking',
            category_name: 'Kompor & Heavy Cooking',
            name: '4-Burner Heavy Duty Gas Range with Oven',
            desc: 'Stainless steel 304 anti karat dengan 4 tungku kuningan efisiensi api biru merata.',
            price: 29800000,
            wholesale_min: 3,
            wholesale_price: 25400000,
            stock: 5,
            badge: 'BEST SELLER',
            engrave_ready: false,
            rating: '4.9',
            reviews: 24,
            warranty: '2 Tahun Servis & Sparepart',
            img: 'https://images.unsplash.com/photo-1556911220-bff31c812dba?auto=format&fit=crop&w=800&q=80'
        },
        {
            id: 3,
            sku: 'SS-TBL-180',
            category: 'stainless',
            category_name: 'Stainless Prep & Table',
            name: 'Stainless Steel 304 Prep Table 180cm',
            desc: 'Meja kerja dapur food-grade dilengkapi undershelf kokoh, peredam getaran, dan kaki anti selip.',
            price: 4750000,
            wholesale_min: 5,
            wholesale_price: 3800000,
            stock: 20,
            badge: 'FOOD GRADE SS304',
            engrave_ready: true,
            rating: '4.9',
            reviews: 24,
            warranty: '1 Tahun Garansi Konstruksi',
            img: 'https://images.unsplash.com/photo-1584622650111-993a426fbf0a?auto=format&fit=crop&w=800&q=80'
        },
        {
            id: 4,
            sku: 'UC-CHL-300',
            category: 'chiller',
            category_name: 'Chiller & Freezer',
            name: 'Commercial Undercounter Chiller 2-Door 300L',
            desc: 'Suhu stabil +2°C hingga +8°C, gasket pintu anti-bakteri, dan sirkulasi kipas ganda.',
            price: 21500000,
            wholesale_min: 2,
            wholesale_price: 18200000,
            stock: 6,
            badge: 'HEMAT LISTRIK',
            engrave_ready: false,
            rating: '4.9',
            reviews: 24,
            warranty: '2 Tahun Kompresor',
            img: 'https://images.unsplash.com/photo-1571175443880-49e1d25b2bc5?auto=format&fit=crop&w=800&q=80'
        },
        {
            id: 5,
            sku: 'BKR-SPR-20L',
            category: 'bakery',
            category_name: 'Mesin Bakery & Oven',
            name: 'Spiral Dough Mixer 20L 1.5HP Commercial',
            desc: 'Dua kecepatan putar dengan mangkuk stainless berputar sinkron untuk adonan kalis cepat.',
            price: 16200000,
            wholesale_min: 3,
            wholesale_price: 13800000,
            stock: 7,
            badge: 'MOTOR TEMBAGA',
            engrave_ready: false,
            rating: '4.9',
            reviews: 24,
            warranty: '2 Tahun Motor & Gear',
            img: 'https://images.unsplash.com/photo-1590794056226-79ef3a8147e1?auto=format&fit=crop&w=800&q=80'
        },
        {
            id: 6,
            sku: 'KNF-GER-24',
            category: 'utensils',
            category_name: 'Pisau & Peralatan Dapur',
            name: 'German High-Carbon Steel Chef Knife 24cm',
            desc: 'Kekerasan 58 HRC dengan ketajaman presisi tahan lama, mendukung ukiran grafir nama atau logo resto.',
            price: 695000,
            wholesale_min: 12,
            wholesale_price: 520000,
            stock: 45,
            badge: 'GRATIS GRAFIR',
            engrave_ready: true,
            rating: '4.9',
            reviews: 24,
            warranty: '1 Tahun Garansi Produk',
            img: 'https://images.unsplash.com/photo-1593618998160-e34014e67546?auto=format&fit=crop&w=800&q=80'
        }
    ],
    defaultOrders: [
        {
            id: 'PO-20261201-8841',
            date: '01 Des 2026 14:20',
            recipient: 'Budi Santoso',
            address: 'Jl. Jenderal Sudirman No. 88, Jakarta Pusat',
            payment_method: 'Transfer Bank Virtual Account',
            payment_status: 'Tervalidasi',
            status: 'Diproses',
            catatan_admin: 'Sedang proses grafir logo di workshop',
            catatan_grafir: 'Logo Kopi Nusantara di sisi depan',
            total: 54085000,
            items: [
                { sku: 'ESP-PRO-2G', name: 'Commercial 2-Group Espresso Machine Pro-Barista 3200W', qty: 1, price: 48500000, engraving: 'KOPI NUSANTARA' }
            ]
        },
        {
            id: 'PO-20261125-4412',
            date: '25 Nov 2026 09:15',
            recipient: 'Siti Aminah',
            address: 'Jl. Asia Afrika No. 45, Bandung',
            payment_method: 'QRIS',
            payment_status: 'Tervalidasi',
            status: 'Selesai',
            catatan_admin: 'Diterima langsung oleh pihak restoran',
            catatan_grafir: '',
            total: 23945000,
            items: [
                { sku: 'SS-TBL-180', name: 'Stainless Steel 304 Prep Table 180cm', qty: 5, price: 3800000, engraving: '' }
            ]
        }
    ],
    defaultTickets: [
        {
            id: 'TKT-2026-019',
            product: 'Commercial 2-Group Espresso Machine Pro-Barista 3200W',
            customer: 'Budi Santoso',
            type: 'Jadwal Servis Berkala & Kalibrasi',
            notes: 'Mohon jadwal teknisi untuk kalibrasi tekanan boiler bulan ini.',
            status: 'Diproses',
            technician_notes: 'Teknisi dijadwalkan kunjungan Jumat pukul 10:00 WIB',
            date: '04 Des 2026'
        },
        {
            id: 'TKT-2026-012',
            product: 'Commercial Undercounter Chiller 2-Door 300L',
            customer: 'Siti Aminah',
            type: 'Permintaan Suku Cadang',
            notes: 'Gasket pintu kanan mulai renggang, butuh penggantian unit baru.',
            status: 'Selesai',
            technician_notes: 'Gasket baru telah terpasang dan diuji.',
            date: '28 Nov 2026'
        }
    ],
    defaultUsers: [
        {
            nama_lengkap: 'Administrator KIT/CHEN',
            username: 'admin',
            email: 'admin@kitchen.id',
            no_telepon: '081200000001',
            business: 'KIT/CHEN Official',
            address: 'Jl. Sutomo No. 142, Medan',
            role: 'admin',
            created_at: '27 Nov 2026'
        },
        {
            nama_lengkap: 'Budi Santoso',
            username: 'budikopi',
            email: 'budi@kopinusantara.id',
            no_telepon: '081234567890',
            business: 'Kopi Nusantara Roastery',
            address: 'Jl. Jenderal Sudirman No. 88, Jakarta Pusat',
            role: 'customer',
            created_at: '29 Nov 2026'
        },
        {
            nama_lengkap: 'Siti Aminah',
            username: 'sitibakery',
            email: 'siti@artisanbakery.id',
            no_telepon: '081398765432',
            business: 'Artisan Bakery Bandung',
            address: 'Jl. Asia Afrika No. 45, Bandung',
            role: 'customer',
            created_at: '30 Nov 2026'
        }
    ]
};
