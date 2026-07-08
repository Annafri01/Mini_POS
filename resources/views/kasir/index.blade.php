<x-kasir-layout>

    <div class="max-w-7xl mx-auto px-4 py-6" x-data="posKasir" x-init="init">

        {{-- Search Bar --}}
        {{-- <div class="mb-4">
            <input type="text" id="search" 
                   class="w-full rounded-md border-gray-300 focus:border-orange-500 focus:ring-orange-500 px-5 py-4 text-base"
                   placeholder="Cari produk..." 
                   x-model="searchTerm"
                   @keyup="searchProducts()">
        </div> --}}

        

        {{-- Opsi Tampilan --}}
        <div class="mb-4 flex gap-2">
            <div class="w-full">
                <input type="text" id="search" 
                    class="w-full rounded-md border-gray-300 focus:border-orange-500 focus:ring-orange-500 px-4 py-3 text-base"
                    placeholder="Cari produk..." 
                    x-model="searchTerm"
                    @keyup="searchProducts()">
            </div>
        {{-- <p class="text-sm font-medium text-gray-500">Pilih produk untuk ditambahkan ke keranjang</p> --}}

            <div class="flex rounded-md border border-orange-200 bg-white p-1 shadow-sm">
                <button type="button"
                        @click="setViewMode('grid')"
                        class="inline-flex items-center gap-2 rounded-md px-3 py-2 text-sm font-semibold transition"
                        :class="viewMode === 'grid' ? 'bg-orange-500 text-white' : 'text-gray-600 hover:text-orange-600'">
                    <span class="icon-[solar--widget-2-bold]"></span>
                    Grid
                </button>
                <button type="button"
                        @click="setViewMode('list')"
                        class="inline-flex items-center gap-2 rounded-md px-3 py-2 text-sm font-semibold transition"
                        :class="viewMode === 'list' ? 'bg-orange-500 text-white' : 'text-gray-600 hover:text-orange-600'">
                    <span class="icon-[solar--list-bold]"></span>
                    List
                </button>
            </div>
        </div>

        {{-- Kategori Chips --}}
        <div class="flex gap-2 overflow-x-auto pb-4 no-scrollbar" id="category-chips">
            <!-- Alpine akan isi otomatis -->
        </div>

        {{-- Produk --}}
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-4 mb-8" id="product-grid">
            <!-- Alpine akan isi otomatis -->
        </div>

    </div>

    {{-- FLOATING CART BUTTON --}}
    <div class="fixed bottom-24 right-6 z-[60] md:bottom-8">
    <button onclick="showCartPreview()" 
            class="w-16 h-16 bg-orange-500 hover:bg-orange-600 text-white rounded-2xl shadow-2xl flex items-center justify-center relative transition-all active:scale-95">
        <span class="text-3xl">🛒</span>
        <span id="floating-cart-count" class="absolute -top-1 -right-1 bg-red-500 text-white text-xs font-bold w-6 h-6 flex items-center justify-center rounded-full border-2 border-white">0</span>
    </button>
</div>

</x-kasir-layout>

@unless($openShift)
    <div id="open-shift-modal" class="fixed inset-0 z-[200] flex items-center justify-center bg-black/60 px-4">
        <div class="w-full max-w-md rounded-md bg-white p-6 shadow-xl">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h2 class="text-xl font-bold text-gray-800">Buka Kasir</h2>
                    <p class="mt-1 text-sm text-gray-500">Input kas awal sebelum mulai transaksi.</p>
                </div>
                @if($isAdmin)
                    <button type="button" onclick="document.getElementById('open-shift-modal').classList.add('hidden')" class="rounded-md border border-gray-200 px-3 py-1 text-sm text-gray-600">
                        Tutup
                    </button>
                @endif
            </div>

            <form method="POST" action="{{ route('kasir.shift.open') }}" class="money-form mt-5 space-y-4">
                @csrf
                <div>
                    <label for="opening_balance" class="mb-1.5 block text-sm font-medium text-gray-700">Kas Kasir</label>
                    <input id="opening_balance" name="opening_balance" type="text" inputmode="numeric" required autofocus data-money-input
                           class="w-full rounded-md border-gray-300 px-4 py-3 text-xl font-semibold focus:border-orange-500 focus:ring-orange-500"
                           placeholder="0">
                </div>
                <div>
                    <label for="opening_note" class="mb-1.5 block text-sm font-medium text-gray-700">Catatan</label>
                    <textarea id="opening_note" name="note" rows="2" class="w-full rounded-md border-gray-300 px-4 py-2.5 focus:border-orange-500 focus:ring-orange-500"></textarea>
                </div>
                <button type="submit" class="w-full rounded-md bg-orange-500 px-4 py-3 font-semibold text-white hover:bg-orange-600">
                    Buka Kasir
                </button>
            </form>
        </div>
    </div>
@endunless

<style>
@media (max-width: 640px) {
    .cart-preview-popup {
        width: calc(100vw - 16px) !important;
        padding: 0.875rem !important;
        border-radius: 0.75rem !important;
    }

    .cart-preview-title {
        padding: 0.25rem 0 0 !important;
        font-size: 1.125rem !important;
        line-height: 1.4 !important;
    }

    .cart-preview-html {
        margin: 0.75rem 0 0 !important;
        padding: 0 !important;
    }

    .cart-preview-list {
        max-height: min(58vh, 430px);
    }

    .cart-preview-item {
        display: grid;
        grid-template-columns: 1fr auto;
        gap: 0.75rem;
        padding: 0.875rem 0.25rem;
        align-items: center;
    }

    .cart-preview-qty {
        justify-self: end;
    }

    .cart-preview-subtotal {
        width: auto;
        min-width: 0;
        grid-column: 1 / 2;
        grid-row: 2;
        justify-self: start;
        text-align: left;
    }

    .cart-preview-actions {
        display: grid !important;
        grid-template-columns: 1fr 1fr;
        gap: 0.5rem;
        width: 100%;
        margin: 1rem 0 0 !important;
    }

    .cart-preview-cancel {
        grid-column: 1 / -1;
        order: 3;
    }

    .cart-preview-confirm,
    .cart-preview-cancel,
    .cart-preview-deny {
        width: 100%;
        margin: 0 !important;
        border-radius: 0.5rem !important;
        padding: 0.75rem 1rem !important;
    }
}
</style>

{{-- ALPINE.JS + FIX KATEGORI + ADDTOCART --}}
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('posKasir', () => ({
        products: @json($products),
        categories: @json($categories ?? []),
        hasOpenShift: @json((bool) $openShift),
        initialCart: @json($cart ?? []),
        cart: [],
        searchTerm: '',
        selectedCategory: 'all',
        viewMode: 'grid',

        init() {
            this.loadCart();
            this.renderCategoryChips();
            this.renderProducts();
            this.updateCartCount();
        },

        loadCart() {
            const savedCart = localStorage.getItem('pos_cart');
            try {
                this.cart = savedCart ? JSON.parse(savedCart) : Object.values(this.initialCart ?? []);
            } catch (error) {
                localStorage.removeItem('pos_cart');
                this.cart = Object.values(this.initialCart ?? []);
            }
        },

        persistCart() {
            localStorage.setItem('pos_cart', JSON.stringify(this.cart));

            fetch(@json(route('kasir.cart.save')), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ cart: this.cart })
            });
        },

        clearCart() {
            this.cart = [];
            localStorage.removeItem('pos_cart');
            this.persistCart();
            this.updateCartCount();
        },

        searchProducts() {
            this.renderProducts();
        },

        setViewMode(mode) {
            this.viewMode = mode;
            this.renderProducts();
        },

        filterCategory(slug) {
            this.selectedCategory = slug;
            this.renderCategoryChips();
            this.renderProducts();
        },

        renderCategoryChips() {
            const container = document.getElementById('category-chips');
            const sortedCategories = [...this.categories].sort((first, second) => {
                const sequenceDiff = (first.sequence ?? 0) - (second.sequence ?? 0);

                if (sequenceDiff !== 0) {
                    return sequenceDiff;
                }

                return String(first.name).localeCompare(String(second.name));
            });
            const defaultColor = '#f97316';
            const allSelected = this.selectedCategory === 'all';
            let html = `
                <button @click="filterCategory('all')" 
                        class="category-chip px-5 py-2 rounded-md text-sm font-medium whitespace-nowrap transition border"
                        style="border-color: ${allSelected ? defaultColor : '#e5e7eb'}; background-color: ${allSelected ? defaultColor : '#ffffff'}; color: ${allSelected ? '#ffffff' : '#374151'};"
                        onmouseenter="this.style.borderColor='${defaultColor}'; if (!this.classList.contains('is-selected')) this.style.color='${defaultColor}'"
                        onmouseleave="this.style.borderColor='${allSelected ? defaultColor : '#e5e7eb'}'; this.style.color='${allSelected ? '#ffffff' : '#374151'}'"
                        :class="{ 'is-selected': selectedCategory === 'all' }">
                    Semua
                </button>`;

            sortedCategories.forEach(cat => {
                const color = /^#[0-9A-Fa-f]{6}$/.test(cat.color ?? '') ? cat.color : defaultColor;
                const isSelected = this.selectedCategory === cat.slug;

                html += `
                    <button @click="filterCategory('${cat.slug}')" 
                            class="category-chip px-5 py-2 rounded-md text-sm font-medium whitespace-nowrap transition border"
                            style="border-color: ${isSelected ? color : '#e5e7eb'}; background-color: ${isSelected ? color : '#ffffff'}; color: ${isSelected ? '#ffffff' : '#374151'};"
                            onmouseenter="this.style.borderColor='${color}'; if (!this.classList.contains('is-selected')) this.style.color='${color}'"
                            onmouseleave="this.style.borderColor='${isSelected ? color : '#e5e7eb'}'; this.style.color='${isSelected ? '#ffffff' : '#374151'}'"
                            :class="{ 'is-selected': selectedCategory === '${cat.slug}' }">
                        ${cat.name}
                    </button>`;
            });
            container.innerHTML = html;
            Alpine.initTree(container);
        },

        renderProducts() {
            const container = document.getElementById('product-grid');
            container.innerHTML = '';
            container.className = this.viewMode === 'grid'
                ? 'grid grid-cols-2 sm:grid-cols-2 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-4 mb-8'
                : 'space-y-3 mb-8';

            let filtered = this.products.filter(p => {
                const matchSearch = !this.searchTerm ||
                    p.name.toLowerCase().includes(this.searchTerm.toLowerCase());

                const matchCategory = this.selectedCategory === 'all' ||
                    (p.categories && p.categories.some(c => c.slug === this.selectedCategory));

                return matchSearch && matchCategory;
            });

            if (filtered.length === 0) {
                container.className = 'mb-8';
                container.innerHTML = `
                    <div class="bg-white rounded-md p-10 text-center shadow-sm">
                        <p class="font-semibold text-gray-800">Produk tidak ditemukan</p>
                        <p class="mt-1 text-sm text-gray-500">Coba ubah kata kunci atau kategori.</p>
                    </div>`;
                return;
            }

            filtered.forEach(product => {
                const html = this.viewMode === 'grid'
                    ? this.renderGridProduct(product)
                    : this.renderListProduct(product);

                container.insertAdjacentHTML('beforeend', html);
            });
        },

        renderGridProduct(product) {
            if (product.description != null) {
                if (product.description.length > 90) {
                    product.description = product.description.substring(0, 90) + '...';
                }
            }
            return `
                <div onclick="addToCart(${product.id})"
                     class="product-card bg-white rounded-md overflow-hidden shadow-sm hover:shadow-md transition-all cursor-pointer active:scale-95">
                    <div class="aspect-[4/3] bg-gray-100 relative p-2">
                        ${product.image ?
                            `<img src="/storage/${product.image}" class="w-full h-full object-cover rounded-md">` :
                            `<div class="w-full h-full bg-orange-100 rounded-md flex items-center justify-center text-4xl">&#128230;</div>`}
                        ${product.stock <= product.minimum_stock && product.is_management ?
                            `<div class="absolute top-2 right-2 bg-red-500 text-white text-[10px] px-2 py-1 rounded-md font-medium">Stok Tipis</div>` : ''}
                    </div>
                    <div class="p-3">
                        <h3 class="font-semibold text-gray-800 line-clamp-2 text-sm leading-tight ht-10 hb-5">${product.name}</h3>
                        <p class="text-gray-600 text-xs text-justify">${product.description ? product.description : ''}</p>
                        <p class="text-orange-600 font-bold mt-2 text-base">Rp ${Number(product.sell_price).toLocaleString('id-ID')}</p>
                        <p class="text-xs text-gray-500 mt-1">Stok: ${product.stock} ${product.unit}</p>
                    </div>
                </div>`;
        },

        renderListProduct(product) {
            return `
                <div onclick="addToCart(${product.id})"
                     class="product-card bg-white rounded-md p-3 shadow-sm hover:shadow-md transition-all cursor-pointer active:scale-[0.99] flex items-center gap-4">
                    <div class="w-20 h-20 shrink-0 bg-gray-100 rounded-md relative p-1.5">
                        ${product.image ?
                            `<img src="/storage/${product.image}" class="w-full h-full object-cover rounded-md">` :
                            `<div class="w-full h-full bg-orange-100 rounded-md flex items-center justify-center text-3xl">&#128230;</div>`}
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <h3 class="font-semibold text-gray-800 line-clamp-1">${product.name}</h3>
                            ${product.stock <= product.minimum_stock && product.is_management ?
                                `<span class="bg-red-100 text-red-700 text-xs px-2 py-1 rounded-md font-medium">Stok Tipis</span>` : ''}
                        </div>
                        <p class="text-orange-600 font-bold mt-1">Rp ${Number(product.sell_price).toLocaleString('id-ID')}</p>
                        <p class="text-sm text-gray-500 mt-1">Stok: ${product.stock} ${product.unit}</p>
                    </div>
                    <div class="hidden sm:flex w-10 h-10 rounded-md bg-orange-50 text-orange-600 items-center justify-center">
                        <span class="icon-[solar--cart-plus-bold] text-xl"></span>
                    </div>
                </div>`;
        },

        addToCart(product) {
            if (!this.hasOpenShift) {
                Swal.fire('Kasir Belum Dibuka', 'Input kas kasir terlebih dahulu sebelum transaksi.', 'warning');
                return;
            }

            const existing = this.cart.find(item => item.id === product.id);
            if (existing) {
                existing.qty++;
            } else {
                this.cart.push({ ...product, qty: 1 });
            }
            this.persistCart();
            this.updateCartCount();
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: `${product.name} ditambahkan`,
                timer: 1200,
                showConfirmButton: false
            });
        },

        updateCartCount() {
            const countEl = document.getElementById('floating-cart-count');
            if (countEl) {
                countEl.textContent = this.cart.reduce((total, item) => total + item.qty, 0);
            }
        }
    }));
});
</script>

<script>
function onlyDigits(value) {
    return String(value || '').replace(/\D/g, '');
}

function formatMoneyInput(input) {
    const digits = onlyDigits(input.value);
    input.value = digits ? Number(digits).toLocaleString('id-ID') : '';
}

document.querySelectorAll('[data-money-input]').forEach((input) => {
    input.addEventListener('input', () => formatMoneyInput(input));
});

document.querySelectorAll('.money-form').forEach((form) => {
    form.addEventListener('submit', () => {
        form.querySelectorAll('[data-money-input]').forEach((input) => {
            input.value = onlyDigits(input.value);
        });
    });
});
</script>

<script>
// Global Functions
function addToCart(id) {
    const instance = Alpine.$data(document.querySelector('[x-data="posKasir"]'));
    const product = instance.products.find(p => p.id === id);
    if (product) instance.addToCart(product);
}

function renderCartPreviewHtml(instance) {
    let html = `<div class="cart-preview-list max-h-[62vh] overflow-auto">`;

    if (instance.cart.length === 0) {
        html += `<p class="text-center py-12 text-gray-400">Keranjang masih kosong 🛒</p>`;
    } else {
        const total = instance.cart.reduce((sum, item) => sum + (item.sell_price * item.qty), 0);

        instance.cart.forEach((item, index) => {
            const subtotal = item.sell_price * item.qty;
            html += `
                <div class="cart-preview-item flex bg-white items-center gap-4 p-4 border-b border-gray-300">
                    <div class="cart-preview-info bg-orange-50 py-1 px-2 border border-orange-300 rounded-lg min-w-0 flex-1">
                        <p class="text-left text-sm font-medium text-gray-800 leading-snug">${item.name}</p>
                        <p class="text-left text-sm text-orange-600">Rp ${Number(item.sell_price).toLocaleString('id-ID')} / produk</p>
                    </div>
                    <div class="cart-preview-subtotal text-left w-32">
                        <p class="font-bold text-gray-800">Rp ${Number(subtotal).toLocaleString('id-ID')}</p>
                    </div>
                    <div class="cart-preview-qty flex items-center gap-3">
                        <button onclick="changeQty(${index}, -1)" class="w-10 h-10 border border-gray-200 rounded-md hover:bg-gray-100 font-semibold">-</button>
                        <span class="w-10 text-center font-semibold">${item.qty}</span>
                        <button onclick="changeQty(${index}, 1)" class="w-10 h-10 border border-gray-200 rounded-md hover:bg-gray-100 font-semibold">+</button>
                    </div>
                </div>`;
        });

        html += `
            <div class="mt-4 flex items-center justify-between rounded-md bg-orange-50 border border-orange-300 px-4 py-3 text-left">
                <span class="text-sm font-semibold text-gray-700">Total Belanja</span>
                <span class="text-lg font-bold text-orange-600">Rp ${Number(total).toLocaleString('id-ID')}</span>
            </div>`;
    }
    html += `</div>`;

    return html;
}

function refreshCartPreview(instance) {
    const title = Swal.getTitle();
    const htmlContainer = Swal.getHtmlContainer();
    const denyButton = Swal.getDenyButton();

    if (title) {
        title.textContent = `Keranjang (${instance.cart.length} item)`;
    }

    if (htmlContainer) {
        htmlContainer.innerHTML = renderCartPreviewHtml(instance);
    }

    if (denyButton) {
        denyButton.style.display = instance.cart.length > 0 ? '' : 'none';
    }
}

//1
function showCartPreview() {
    const instance = Alpine.$data(document.querySelector('[x-data="posKasir"]'));
    
    if (!instance) {
        console.error("Alpine instance tidak ditemukan");
        return;
    }

    if (!instance.hasOpenShift) {
        Swal.fire('Kasir Belum Dibuka', 'Input kas kasir terlebih dahulu sebelum membuka keranjang.', 'warning');
        return;
    }

    Swal.fire({
        title: `Keranjang (${instance.cart.length} item)`,
        html: renderCartPreviewHtml(instance),
        width: 'min(520px, calc(100vw - 24px))',
        showDenyButton: instance.cart.length > 0,
        showCancelButton: true,
        confirmButtonText: 'Pembayaran →',
        denyButtonText: 'Batalkan Transaksi',
        cancelButtonText: 'Tutup',
        confirmButtonColor: '#f97316',
        denyButtonColor: '#ef4444',
        customClass: {
            popup: 'cart-preview-popup',
            title: 'cart-preview-title',
            htmlContainer: 'cart-preview-html',
            actions: 'cart-preview-actions',
            confirmButton: 'cart-preview-confirm',
            cancelButton: 'cart-preview-cancel',
            denyButton: 'cart-preview-deny'
        },
        didOpen: () => {
            const actions = Swal.getActions();
            const confirmButton = Swal.getConfirmButton();
            const denyButton = Swal.getDenyButton();

            if (actions && denyButton && confirmButton) {
                actions.insertBefore(denyButton, confirmButton);
            }
        },
    }).then((result) => {
        if (result.isConfirmed && instance.cart.length > 0) {
            goToPayment();   // ← Pastikan ini dipanggil
        } else if (result.isDenied) {
            instance.clearCart();
            Swal.fire('Keranjang Dikosongkan', 'Transaksi sudah dibatalkan.', 'success');
        }
    });
}

function changeQty(index, delta) {
    const instance = Alpine.$data(document.querySelector('[x-data="posKasir"]'));
    
    instance.cart[index].qty += delta;

    if (instance.cart[index].qty <= 0) {
        instance.cart.splice(index, 1);
    }

    instance.persistCart();
    instance.updateCartCount();
    
    refreshCartPreview(instance);
}

</script>

<script>
    function goToPayment() {
        const instance = Alpine.$data(document.querySelector('[x-data="posKasir"]'));
        
        if (instance.cart.length === 0) {
            Swal.fire('Keranjang Kosong', 'Tambahkan produk terlebih dahulu', 'warning');
            return;
        }

        // Simpan cart ke session
        instance.persistCart();
        fetch(@json(route('kasir.cart.save')), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ cart: instance.cart })
        })
        .then(response => response.json())
        .then(() => {
            window.location.href = @json(route('kasir.pembayaran'));
        })
        .catch(() => {
            Swal.fire('Error', 'Gagal menyimpan keranjang', 'error');
        });
    }
</script>

