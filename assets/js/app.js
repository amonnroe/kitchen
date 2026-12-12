// KIT/CHEN Static App Helpers
(function () {
    const STORAGE_KEYS = {
        CART: 'kitchen_cart_v1',
        ORDERS: 'kitchen_orders_v1',
        TICKETS: 'kitchen_tickets_v1',
        USER: 'kitchen_user_v1',
        SHIPPING: 'kitchen_shipping_v1',
        PRODUCTS: 'kitchen_products_v1'
    };

    window.KitchenApp = {
        formatRupiah(amount) {
            const num = Math.round(Number(amount) || 0);
            return 'Rp ' + num.toLocaleString('id-ID');
        },

        escapeHtml(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        },

        getProducts() {
            try {
                const saved = localStorage.getItem(STORAGE_KEYS.PRODUCTS);
                if (saved) {
                    const parsed = JSON.parse(saved);
                    if (Array.isArray(parsed) && parsed.length > 0) return parsed;
                }
            } catch (e) {}
            return window.KITCHEN_DATA.products;
        },

        saveProducts(products) {
            localStorage.setItem(STORAGE_KEYS.PRODUCTS, JSON.stringify(products));
        },

        findProduct(sku) {
            const target = String(sku || '').trim().toUpperCase();
            return this.getProducts().find(p => p.sku.toUpperCase() === target) || null;
        },

        unitPrice(product, qty) {
            if (qty >= (product.wholesale_min || Infinity)) {
                return Number(product.wholesale_price);
            }
            return Number(product.price);
        },

        getCart() {
            try {
                const raw = localStorage.getItem(STORAGE_KEYS.CART);
                return raw ? JSON.parse(raw) : [];
            } catch (e) {
                return [];
            }
        },

        saveCart(cart) {
            localStorage.setItem(STORAGE_KEYS.CART, JSON.stringify(cart));
            this.updateCartBadge();
        },

        getCartCount() {
            return this.getCart().reduce((sum, item) => sum + (Number(item.qty) || 0), 0);
        },

        updateCartBadge() {
            const count = this.getCartCount();
            const badge = document.getElementById('cartCountBadge');
            if (badge) {
                badge.textContent = count;
                if (count > 0) {
                    badge.classList.remove('hidden');
                } else {
                    badge.classList.add('hidden');
                }
            }
            const adminCartText = document.getElementById('adminCartCount');
            if (adminCartText) {
                adminCartText.textContent = `Keranjang (${count})`;
            }
        },

        addToCart(sku, qty = 1, engraving = '') {
            const product = this.findProduct(sku);
            if (!product) return false;
            const cart = this.getCart();
            const existing = cart.find(i => i.sku.toUpperCase() === product.sku.toUpperCase() && (i.engraving || '') === (engraving || ''));
            if (existing) {
                existing.qty += Math.max(1, Number(qty) || 1);
            } else {
                cart.push({
                    sku: product.sku,
                    qty: Math.max(1, Number(qty) || 1),
                    engraving: engraving || ''
                });
            }
            this.saveCart(cart);
            this.showToast(`"${product.name}" ditambahkan ke keranjang`);
            return true;
        },

        showToast(message) {
            const toast = document.getElementById('cartToast');
            const msg = document.getElementById('cartToastMsg');
            if (toast && msg) {
                msg.textContent = message;
                toast.classList.remove('hidden');
                clearTimeout(window.__toastTimer);
                window.__toastTimer = setTimeout(() => toast.classList.add('hidden'), 2600);
            }
        },

        getOrders() {
            try {
                const raw = localStorage.getItem(STORAGE_KEYS.ORDERS);
                if (raw) return JSON.parse(raw);
            } catch (e) {}
            return window.KITCHEN_DATA.defaultOrders;
        },

        saveOrders(orders) {
            localStorage.setItem(STORAGE_KEYS.ORDERS, JSON.stringify(orders));
        },

        getTickets() {
            try {
                const raw = localStorage.getItem(STORAGE_KEYS.TICKETS);
                if (raw) return JSON.parse(raw);
            } catch (e) {}
            return window.KITCHEN_DATA.defaultTickets;
        },

        saveTickets(tickets) {
            localStorage.setItem(STORAGE_KEYS.TICKETS, JSON.stringify(tickets));
        },

        getUser() {
            try {
                const raw = localStorage.getItem(STORAGE_KEYS.USER);
                if (raw) return JSON.parse(raw);
            } catch (e) {}
            return {
                name: 'Administrator KIT/CHEN',
                username: 'admin',
                email: 'admin@kitchen.id',
                phone: '081200000001',
                business: 'KIT/CHEN Official',
                address: 'Jl. Sutomo No. 142, Medan',
                role: 'admin'
            };
        },

        saveUser(user) {
            localStorage.setItem(STORAGE_KEYS.USER, JSON.stringify(user));
        },

        getShipping() {
            try {
                const raw = localStorage.getItem(STORAGE_KEYS.SHIPPING);
                if (raw) return JSON.parse(raw);
            } catch (e) {}
            const u = this.getUser();
            return {
                nama_penerima: u ? u.name : 'Budi Santoso',
                no_hp: u ? u.phone : '081234567890',
                alamat: u ? u.address : 'Jl. Jenderal Sudirman No. 88, Jakarta Pusat'
            };
        },

        saveShipping(info) {
            localStorage.setItem(STORAGE_KEYS.SHIPPING, JSON.stringify(info));
        },

        renderProductCard(p, basePrefix = '') {
            const skuSlug = encodeURIComponent(p.sku.toLowerCase());
            const engraveBadge = p.engrave_ready
                ? `<span class="bg-brand-gold text-white text-[10px] font-bold px-2.5 py-1 rounded uppercase">Siap Grafir</span>`
                : '';

            return `
            <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden flex flex-col justify-between hover:shadow-md transition" data-category="${this.escapeHtml(p.category)}">
                <div>
                    <a href="${basePrefix}detail-produk.html?sku=${skuSlug}" class="block relative h-52 bg-gray-100 overflow-hidden">
                        <img src="${this.escapeHtml(p.img)}" alt="${this.escapeHtml(p.name)}" class="w-full h-full object-cover hover:scale-105 transition duration-300">
                        <div class="absolute top-3 left-3 flex flex-wrap gap-1.5">
                            <span class="bg-brand-dark text-white text-[10px] font-bold px-2.5 py-1 rounded uppercase">${this.escapeHtml(p.badge)}</span>
                            ${engraveBadge}
                        </div>
                        <span class="absolute bottom-2.5 right-2.5 bg-white/95 text-gray-700 text-[10px] font-bold px-2 py-0.5 rounded border border-gray-200">
                            ${this.escapeHtml(p.sku)}
                        </span>
                    </a>

                    <div class="p-5">
                        <div class="flex items-center gap-1 text-amber-500 text-xs mb-1.5">
                            <span>★</span>
                            <span class="text-gray-700 font-bold text-[11px]">${this.escapeHtml(p.rating)}</span>
                            <span class="text-gray-400 text-[11px]">(${Number(p.reviews)} ulasan)</span>
                        </div>

                        <a href="${basePrefix}detail-produk.html?sku=${skuSlug}" class="text-sm font-extrabold text-gray-900 hover:text-brand-gold line-clamp-2 leading-snug">
                            ${this.escapeHtml(p.name)}
                        </a>
                        <p class="text-xs text-gray-500 mt-1.5 line-clamp-2 leading-relaxed">
                            ${this.escapeHtml(p.desc)}
                        </p>

                        <div class="mt-4 bg-gray-50 rounded-xl p-3 border border-gray-100 space-y-1">
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-gray-500">Harga Satuan</span>
                                <span class="font-bold text-gray-900">${this.formatRupiah(p.price)}</span>
                            </div>
                            <div class="flex items-center justify-between text-[11px]">
                                <span class="text-gray-500">Grosir (&ge; ${Number(p.wholesale_min)} unit)</span>
                                <span class="font-extrabold text-brand-gold">${this.formatRupiah(p.wholesale_price)}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="px-5 pb-5 flex gap-2">
                    <button type="button" onclick="KitchenApp.addToCart('${this.escapeHtml(p.sku)}')" class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-900 text-xs font-bold py-2.5 px-3 rounded-xl flex items-center justify-center gap-1.5 transition cursor-pointer">
                        <i data-lucide="shopping-cart" class="w-3.5 h-3.5"></i>
                        <span>+ Keranjang</span>
                    </button>
                    <button type="button" onclick="KitchenApp.buyNow('${this.escapeHtml(p.sku)}')" class="flex-1 bg-brand-dark hover:bg-gray-800 text-white text-xs font-bold py-2.5 px-3 rounded-xl flex items-center justify-center gap-1.5 transition cursor-pointer">
                        <span>Pesan Sekarang</span>
                    </button>
                </div>
            </div>`;
        },

        buyNow(sku, qty = 1, engraving = '') {
            this.addToCart(sku, qty, engraving);
            window.location.href = 'keranjang.html';
        },

        initHeader() {
            this.updateCartBadge();
            const user = this.getUser();
            const userEl = document.getElementById('headerUserSection');
            if (userEl) {
                if (user) {
                    const adminBtn = user.role === 'admin'
                        ? `<a href="admin/dashboard.html" class="inline-flex items-center gap-1.5 bg-brand-gold hover:bg-amber-800 text-white text-[11px] font-bold px-3 py-1.5 rounded-lg transition">
                               <i data-lucide="shield" class="w-3.5 h-3.5"></i>
                               <span class="hidden sm:inline">Panel Admin</span>
                           </a>`
                        : '';
                    userEl.innerHTML = `
                        ${adminBtn}
                        <a href="riwayat-pesanan.html" class="p-2 text-gray-600 hover:text-gray-900 rounded-lg hover:bg-gray-100 transition" title="Riwayat Pesanan">
                            <i data-lucide="file-text" class="w-5 h-5"></i>
                        </a>
                        <a href="keranjang.html" class="relative p-2 text-gray-600 hover:text-gray-900 rounded-lg hover:bg-gray-100 transition" title="Keranjang Belanja">
                            <i data-lucide="shopping-cart" class="w-5 h-5"></i>
                            <span id="cartCountBadge" class="hidden absolute -top-0.5 -right-0.5 bg-brand-gold text-white text-[10px] font-bold min-w-[16px] h-4 px-1 rounded-full flex items-center justify-center">0</span>
                        </a>
                        <div class="h-6 w-px bg-gray-200"></div>
                        <a href="profil-bisnis.html" class="flex items-center gap-2 pl-1 pr-2 py-1 rounded-full hover:bg-gray-100 transition">
                            <div class="w-8 h-8 rounded-full border border-gray-300 flex items-center justify-center bg-gray-50 text-gray-700">
                                <i data-lucide="user" class="w-4 h-4"></i>
                            </div>
                            <span class="text-xs font-bold text-gray-800 hidden sm:inline">${this.escapeHtml(user.name)}</span>
                        </a>`;
                } else {
                    userEl.innerHTML = `
                        <a href="riwayat-pesanan.html" class="p-2 text-gray-600 hover:text-gray-900 rounded-lg hover:bg-gray-100 transition" title="Riwayat Pesanan">
                            <i data-lucide="file-text" class="w-5 h-5"></i>
                        </a>
                        <a href="keranjang.html" class="relative p-2 text-gray-600 hover:text-gray-900 rounded-lg hover:bg-gray-100 transition" title="Keranjang Belanja">
                            <i data-lucide="shopping-cart" class="w-5 h-5"></i>
                            <span id="cartCountBadge" class="hidden absolute -top-0.5 -right-0.5 bg-brand-gold text-white text-[10px] font-bold min-w-[16px] h-4 px-1 rounded-full flex items-center justify-center">0</span>
                        </a>
                        <div class="h-6 w-px bg-gray-200"></div>
                        <a href="login.html" class="text-xs font-bold text-gray-700 hover:text-brand-gold px-2.5 py-2 rounded-lg hover:bg-gray-100 transition">Masuk</a>`;
                }
                this.updateCartBadge();
            }
            if (window.lucide) {
                lucide.createIcons();
            }
        }
    };
})();
