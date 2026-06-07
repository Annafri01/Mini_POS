<x-kasir-layout>
    <div class="max-w-7xl mx-auto px-4 py-6" x-data="posKategori" x-init="init">
        <div class="mb-5">
            <p class="mt-1 text-sm text-gray-500">Pilih kategori, lalu tambahkan produk ke keranjang.</p>
        </div>

        <div class="flex gap-2 overflow-x-auto pb-4 no-scrollbar">
            <button type="button" @click="selectCategory('all')"
                    class="rounded-md border px-5 py-2 text-sm font-semibold whitespace-nowrap transition"
                    :class="selectedCategory === 'all' ? 'border-orange-500 bg-orange-500 text-white' : 'border-gray-200 bg-white text-gray-700 hover:border-orange-500 hover:text-orange-600'">
                Semua
            </button>
            @foreach($categories as $category)
                <button type="button" @click="selectCategory(@js($category->slug))"
                        class="rounded-md border bg-white px-5 py-2 text-sm font-semibold whitespace-nowrap transition"
                        :class="selectedCategory === @js($category->slug) ? 'text-white' : 'text-gray-700'"
                        :style="selectedCategory === @js($category->slug)
                            ? 'border-color: {{ $category->color ?? '#f97316' }}; background-color: {{ $category->color ?? '#f97316' }};'
                            : 'border-color: #e5e7eb;'"
                        onmouseenter="this.style.borderColor='{{ $category->color ?? '#f97316' }}'"
                        onmouseleave="if (!this.classList.contains('text-white')) this.style.borderColor='#e5e7eb'">
                    {{ $category->name }}
                </button>
            @endforeach
        </div>

        <div class="mb-4">
            <input type="text" x-model="searchTerm"
                   class="w-full rounded-md border-gray-300 px-5 py-4 text-base focus:border-orange-500 focus:ring-orange-500"
                   placeholder="Cari produk di kategori ini...">
        </div>

        <div class="grid grid-cols-2 gap-4 pb-24 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6">
            <template x-for="product in filteredProducts()" :key="product.id">
                <button type="button" @click="addToCart(product)"
                        class="bg-white rounded-md overflow-hidden text-left shadow-sm transition hover:shadow-md active:scale-95">
                    <div class="aspect-[4/3] bg-gray-100 p-2">
                        <template x-if="product.image">
                            <img :src="`/storage/${product.image}`" class="h-full w-full rounded-md object-cover" :alt="product.name">
                        </template>
                        <template x-if="!product.image">
                            <div class="flex h-full w-full items-center justify-center rounded-md bg-orange-100 text-4xl">&#128230;</div>
                        </template>
                    </div>
                    <div class="p-3">
                        <p class="h-10 text-sm font-semibold leading-tight text-gray-800 line-clamp-2" x-text="product.name"></p>
                        <p class="mt-2 font-bold text-orange-600" x-text="rupiah(product.sell_price)"></p>
                        <p class="mt-1 text-xs text-gray-500">
                            Stok: <span x-text="product.stock"></span> <span x-text="product.unit"></span>
                        </p>
                    </div>
                </button>
            </template>
        </div>

        <div x-show="filteredProducts().length === 0" class="rounded-md bg-white p-10 text-center shadow-sm">
            <p class="font-semibold text-gray-800">Produk tidak ditemukan</p>
            <p class="mt-1 text-sm text-gray-500">Coba pilih kategori lain atau ubah pencarian.</p>
        </div>
    </div>

    <div class="fixed bottom-24 right-6 z-[60] md:bottom-8">
        <button type="button" onclick="showCategoryCartPreview()"
                class="relative flex h-16 w-16 items-center justify-center rounded-2xl bg-orange-500 text-white shadow-2xl transition hover:bg-orange-600 active:scale-95">
            <span class="text-3xl">&#128722;</span>
            <span id="floating-cart-count" class="absolute -right-1 -top-1 flex h-6 w-6 items-center justify-center rounded-full border-2 border-white bg-red-500 text-xs font-bold text-white">0</span>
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

    .cart-preview-actions {
        display: grid !important;
        grid-template-columns: 1fr;
        gap: 0.5rem;
        width: 100%;
        margin: 1rem 0 0 !important;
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

document.addEventListener('alpine:init', () => {
    Alpine.data('posKategori', () => ({
        products: @json($products),
        initialCart: @json($cart ?? []),
        hasOpenShift: @json((bool) $openShift),
        selectedCategory: 'all',
        searchTerm: '',
        cart: [],

        init() {
            this.loadCart();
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

        selectCategory(slug) {
            this.selectedCategory = slug;
        },

        filteredProducts() {
            const term = this.searchTerm.toLowerCase().trim();

            return this.products.filter(product => {
                const matchCategory = this.selectedCategory === 'all'
                    || product.categories?.some(category => category.slug === this.selectedCategory);
                const matchSearch = !term || product.name.toLowerCase().includes(term);

                return matchCategory && matchSearch;
            });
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

        clearCart() {
            this.cart = [];
            localStorage.removeItem('pos_cart');
            this.persistCart();
            this.updateCartCount();
        },

        updateCartCount() {
            const countEl = document.getElementById('floating-cart-count');
            if (countEl) {
                countEl.textContent = this.cart.reduce((total, item) => total + item.qty, 0);
            }
        },

        rupiah(value) {
            return `Rp ${Number(value).toLocaleString('id-ID')}`;
        }
    }));
});

function categoryInstance() {
    return Alpine.$data(document.querySelector('[x-data="posKategori"]'));
}

function renderCategoryCartPreviewHtml(instance) {
    let html = '<div class="max-h-[62vh] overflow-auto">';

    if (instance.cart.length === 0) {
        html += '<p class="py-12 text-center text-gray-400">Keranjang masih kosong</p>';
    } else {
        instance.cart.forEach((item, index) => {
            html += `
                <div class="flex items-center gap-3 border-b border-gray-100 p-3">
                    <div class="min-w-0 flex-1">
                        <p class="font-medium text-gray-800">${item.name}</p>
                        <p class="text-sm text-orange-600">Rp ${Number(item.sell_price).toLocaleString('id-ID')}</p>
                    </div>
                    <button onclick="changeCategoryQty(${index}, -1)" class="h-10 w-10 rounded-md border border-gray-200 font-semibold">-</button>
                    <span class="w-8 text-center font-semibold">${item.qty}</span>
                    <button onclick="changeCategoryQty(${index}, 1)" class="h-10 w-10 rounded-md border border-gray-200 font-semibold">+</button>
                </div>`;
        });
    }

    html += '</div>';

    return html;
}

function refreshCategoryCartPreview(instance) {
    const title = Swal.getTitle();
    const htmlContainer = Swal.getHtmlContainer();
    const denyButton = Swal.getDenyButton();

    if (title) {
        title.textContent = `Keranjang (${instance.cart.length} item)`;
    }

    if (htmlContainer) {
        htmlContainer.innerHTML = renderCategoryCartPreviewHtml(instance);
    }

    if (denyButton) {
        denyButton.style.display = instance.cart.length > 0 ? '' : 'none';
    }
}

function showCategoryCartPreview() {
    const instance = categoryInstance();

    if (!instance.hasOpenShift) {
        Swal.fire('Kasir Belum Dibuka', 'Input kas kasir terlebih dahulu sebelum membuka keranjang.', 'warning');
        return;
    }

    Swal.fire({
        title: `Keranjang (${instance.cart.length} item)`,
        html: renderCategoryCartPreviewHtml(instance),
        width: 'min(520px, calc(100vw - 24px))',
        showDenyButton: instance.cart.length > 0,
        showCancelButton: true,
        confirmButtonText: 'Lanjut ke Pembayaran',
        denyButtonText: 'Batalkan Transaksi',
        cancelButtonText: 'Tutup',
        confirmButtonColor: '#f97316',
        denyButtonColor: '#ef4444',
        customClass: {
            popup: 'cart-preview-popup',
            actions: 'cart-preview-actions',
            confirmButton: 'cart-preview-confirm',
            cancelButton: 'cart-preview-cancel',
            denyButton: 'cart-preview-deny'
        }
    }).then((result) => {
        if (result.isConfirmed && instance.cart.length > 0) {
            fetch(@json(route('kasir.cart.save')), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ cart: instance.cart })
            }).then(() => {
                window.location.href = @json(route('kasir.pembayaran'));
            }).catch(() => {
                Swal.fire('Error', 'Gagal menyimpan keranjang', 'error');
            });
        } else if (result.isDenied) {
            instance.clearCart();
            Swal.fire('Keranjang Dikosongkan', 'Transaksi sudah dibatalkan.', 'success');
        }
    });
}

function changeCategoryQty(index, delta) {
    const instance = categoryInstance();
    instance.cart[index].qty += delta;

    if (instance.cart[index].qty <= 0) {
        instance.cart.splice(index, 1);
    }

    instance.persistCart();
    instance.updateCartCount();
    refreshCategoryCartPreview(instance);
}
</script>
