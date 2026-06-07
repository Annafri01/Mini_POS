<x-kasir-layout>
    <div class="max-w-7xl mx-auto px-4 py-6 md:mb-20">
        <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="mt-1 text-gray-500 font-bold text-center">Kelola jumlah stok, stok minimal, dan status produk</p>
            </div>

            {{-- <div class="flex flex-wrap gap-2">
                <a href="{{ route('kasir.pengaturan') }}"
                   class="inline-flex items-center justify-center rounded-md border border-orange-200 bg-white px-4 py-2.5 text-sm font-semibold text-orange-600 transition hover:bg-orange-50">
                    Kembali ke Pengaturan
                </a>
                <a href="{{ route('kasir.index') }}"
                   class="inline-flex items-center justify-center rounded-md border border-orange-200 bg-white px-4 py-2.5 text-sm font-semibold text-orange-600 transition hover:bg-orange-50">
                    Kembali ke Kasir
                </a>
            </div> --}}
        </div>

        @if (session('status'))
            <div class="mb-5 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-700">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-5 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                <p class="font-semibold">Data belum bisa disimpan.</p>
                <ul class="mt-2 list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid gap-6 lg:grid-cols-[360px_1fr]">
            <section class="h-fit space-y-5">
                <div class="rounded-md bg-white p-5 shadow-sm">
                    <h2 class="text-lg font-semibold text-gray-800">Ringkasan Stok</h2>

                    <div class="mt-5 grid grid-cols-2 gap-3">
                        <div class="rounded-md bg-orange-50 p-4">
                            <p class="text-sm text-orange-700">Total Produk</p>
                            <p class="mt-1 text-2xl font-bold text-gray-800">{{ $summary['products'] }}</p>
                        </div>
                        <div class="rounded-md bg-red-50 p-4">
                            <p class="text-sm text-red-700">Stok Tipis</p>
                            <p class="mt-1 text-2xl font-bold text-gray-800">{{ $summary['low_stock'] }}</p>
                        </div>
                        <div class="rounded-md bg-blue-50 p-4">
                            <p class="text-sm text-blue-700">Dikelola</p>
                            <p class="mt-1 text-2xl font-bold text-gray-800">{{ $summary['managed'] }}</p>
                        </div>
                        <div class="rounded-md bg-gray-50 p-4">
                            <p class="text-sm text-gray-600">Nonaktif</p>
                            <p class="mt-1 text-2xl font-bold text-gray-800">{{ $summary['inactive'] }}</p>
                        </div>
                    </div>
                </div>

                <details class="group rounded-md bg-white shadow-sm" open>
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-3 p-5">
                        <h2 class="text-lg font-semibold text-gray-800">Tambah Produk</h2>
                        <span class="text-xl text-gray-400 transition group-open:rotate-180">v</span>
                    </summary>

                    <form method="POST" action="{{ route('stok.store') }}" enctype="multipart/form-data" class="space-y-4 px-5 pb-5">
                        @csrf

                        <div>
                            <label for="name" class="mb-1.5 block text-sm font-medium text-gray-700">Nama Produk</label>
                            <input id="name" name="name" type="text" value="{{ old('name') }}" required
                                   class="w-full rounded-md border-gray-300 px-4 py-2.5 focus:border-orange-500 focus:ring-orange-500"
                                   placeholder="Contoh: Whiskas Adult">
                        </div>

                        <div>
                            <label for="code" class="mb-1.5 block text-sm font-medium text-gray-700">Kode Produk</label>
                            <input id="code" name="code" type="text" value="{{ old('code') }}" required
                                   class="w-full rounded-md border-gray-300 px-4 py-2.5 focus:border-orange-500 focus:ring-orange-500"
                                   placeholder="Contoh: WK-001">
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label for="buy_price" class="mb-1.5 block text-sm font-medium text-gray-700">Harga Beli</label>
                                <input id="buy_price" name="buy_price" type="number" min="0" value="{{ old('buy_price', 0) }}"
                                       class="w-full rounded-md border-gray-300 px-4 py-2.5 focus:border-orange-500 focus:ring-orange-500">
                            </div>

                            <div>
                                <label for="sell_price" class="mb-1.5 block text-sm font-medium text-gray-700">Harga Jual</label>
                                <input id="sell_price" name="sell_price" type="number" min="0" value="{{ old('sell_price') }}" required
                                       class="w-full rounded-md border-gray-300 px-4 py-2.5 focus:border-orange-500 focus:ring-orange-500">
                            </div>
                        </div>

                        <div class="grid grid-cols-3 gap-3">
                            <div>
                                <label for="stock" class="mb-1.5 block text-sm font-medium text-gray-700">Stok</label>
                                <input id="stock" name="stock" type="number" min="0" value="{{ old('stock', 0) }}" required
                                       class="w-full rounded-md border-gray-300 px-4 py-2.5 focus:border-orange-500 focus:ring-orange-500">
                            </div>

                            <div>
                                <label for="minimum_stock" class="mb-1.5 block text-sm font-medium text-gray-700">Minimal</label>
                                <input id="minimum_stock" name="minimum_stock" type="number" min="0" value="{{ old('minimum_stock', 5) }}" required
                                       class="w-full rounded-md border-gray-300 px-4 py-2.5 focus:border-orange-500 focus:ring-orange-500">
                            </div>

                            <div>
                                <label for="unit" class="mb-1.5 block text-sm font-medium text-gray-700">Satuan</label>
                                <input id="unit" name="unit" type="text" value="{{ old('unit', 'pcs') }}" required
                                       class="w-full rounded-md border-gray-300 px-4 py-2.5 focus:border-orange-500 focus:ring-orange-500">
                            </div>
                        </div>

                        <div>
                            <label for="description" class="mb-1.5 block text-sm font-medium text-gray-700">Deskripsi</label>
                            <textarea id="description" name="description" rows="2"
                                      class="w-full rounded-md border-gray-300 px-4 py-2.5 focus:border-orange-500 focus:ring-orange-500"
                                      placeholder="Catatan produk">{{ old('description') }}</textarea>
                        </div>

                        <div>
                            <label for="image" class="mb-1.5 block text-sm font-medium text-gray-700">Foto Produk</label>
                            <input id="image" name="image" type="file" accept="image/*"
                                   class="w-full rounded-md border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-700 file:mr-4 file:rounded-md file:border-0 file:bg-orange-50 file:px-3 file:py-2 file:text-sm file:font-semibold file:text-orange-600 hover:file:bg-orange-100">
                            <p class="mt-1 text-xs text-gray-500">Maksimal 2 MB. Format gambar umum seperti JPG, PNG, atau WebP.</p>
                        </div>

                        <div>
                            <p class="mb-2 text-sm font-medium text-gray-700">Kategori</p>
                            <div class="grid max-h-40 gap-2 overflow-auto rounded-md border border-gray-200 p-3">
                                @foreach ($categories as $category)
                                    <label class="flex items-center gap-2 text-sm text-gray-700">
                                        <input name="categories[]" type="checkbox" value="{{ $category->id }}"
                                               class="rounded border-gray-300 text-orange-500 focus:ring-orange-500">
                                        <span class="h-2.5 w-2.5 rounded-full" style="background-color: {{ $category->color }}"></span>
                                        {{ $category->name }}
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="grid gap-3">
                            <label class="flex items-center gap-3 rounded-md border border-gray-200 px-4 py-3">
                                <input name="is_management" type="checkbox" value="1" checked
                                       class="rounded border-gray-300 text-orange-500 focus:ring-orange-500">
                                <span class="text-sm font-medium text-gray-700">Kelola stok</span>
                            </label>

                            <label class="flex items-center gap-3 rounded-md border border-gray-200 px-4 py-3">
                                <input name="is_active" type="checkbox" value="1" checked
                                       class="rounded border-gray-300 text-orange-500 focus:ring-orange-500">
                                <span class="text-sm font-medium text-gray-700">Produk aktif</span>
                            </label>
                        </div>

                        <button type="submit"
                                class="w-full rounded-md bg-orange-500 px-4 py-3 font-semibold text-white transition hover:bg-orange-600">
                            Tambah Produk
                        </button>
                    </form>
                </details>

                <details class="group rounded-md bg-white shadow-sm" open>
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-3 p-5">
                        <h2 class="text-lg font-semibold text-gray-800">Filter Produk</h2>
                        <span class="text-xl text-gray-400 transition group-open:rotate-180">v</span>
                    </summary>

                    <form method="GET" action="{{ route('stok.index') }}" class="space-y-4 px-5 pb-5">
                        <div>
                            <label for="search" class="mb-1.5 block text-sm font-medium text-gray-700">Cari Produk</label>
                            <input id="search" name="search" type="text" value="{{ $search }}"
                                   class="w-full rounded-md border-gray-300 px-4 py-2.5 focus:border-orange-500 focus:ring-orange-500"
                                   placeholder="Nama atau kode produk">
                        </div>

                        <div>
                            <label for="status" class="mb-1.5 block text-sm font-medium text-gray-700">Status</label>
                            <select id="status" name="status"
                                    class="w-full rounded-md border-gray-300 px-4 py-2.5 focus:border-orange-500 focus:ring-orange-500">
                                <option value="">Semua produk</option>
                                <option value="low" @selected($status === 'low')>Stok tipis</option>
                                <option value="inactive" @selected($status === 'inactive')>Produk nonaktif</option>
                            </select>
                        </div>

                        <div class="flex gap-2">
                            <button type="submit"
                                    class="flex-1 rounded-md bg-orange-500 px-4 py-3 font-semibold text-white transition hover:bg-orange-600">
                                Terapkan
                            </button>
                            <a href="{{ route('stok.index') }}"
                               class="inline-flex items-center justify-center rounded-md border border-gray-200 px-4 py-3 text-sm font-semibold text-gray-600 transition hover:bg-gray-50">
                                Reset
                            </a>
                        </div>
                    </form>
                </details>
            </section>

            <section class="overflow-hidden rounded-md bg-white shadow-sm">
                <div class="border-b border-gray-100 p-5">
                    <h2 class="text-lg font-semibold text-gray-800">Daftar Stok Produk</h2>
                    <p class="mt-1 text-sm text-gray-500">{{ $products->count() }} produk ditampilkan</p>
                </div>

                <div class="space-y-4 bg-orange-50/50 p-4">
                    @forelse ($products as $product)
                        @php
                            $isLowStock = $product->is_management && $product->stock <= $product->minimum_stock;
                        @endphp

                        <form method="POST" action="{{ route('stok.update', $product) }}" enctype="multipart/form-data" class="rounded-md border border-gray-100 bg-white p-5 shadow-sm">
                            <details class="group" open>
                                <summary class="flex cursor-pointer list-none items-start justify-between gap-4">
                                    <div class="min-w-0">
                                        <p class="truncate font-semibold text-gray-800">{{ $product->name }}</p>
                                        <p class="mt-1 text-sm text-gray-500">{{ $product->code }} - Stok {{ $product->stock }} {{ $product->unit }}</p>
                                    </div>
                                    <span class="text-xl text-gray-400 transition group-open:rotate-180">v</span>
                                </summary>
                                <div class="mt-5">
                            @csrf
                            @method('PUT')

                            <div class="mb-4 grid gap-4 xl:grid-cols-[96px_1.4fr_160px_140px_140px]">
                                <div>
                                    <label class="mb-1.5 block text-sm font-medium text-gray-700">Foto</label>
                                    <div class="flex h-24 w-24 items-center justify-center overflow-hidden rounded-md bg-orange-50 text-orange-600">
                                        @if ($product->image)
                                            <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}" class="h-full w-full object-cover">
                                        @else
                                            <span class="text-3xl icon-[solar--box-bold]"></span>
                                        @endif
                                    </div>
                                </div>

                                <div>
                                    <label for="name-{{ $product->id }}" class="mb-1.5 block text-sm font-medium text-gray-700">Nama Produk</label>
                                    <input id="name-{{ $product->id }}" name="name" type="text" value="{{ old("products.{$product->id}.name", $product->name) }}" required
                                           class="w-full rounded-md border-gray-300 px-4 py-2.5 focus:border-orange-500 focus:ring-orange-500">
                                </div>

                                <div>
                                    <label for="code-{{ $product->id }}" class="mb-1.5 block text-sm font-medium text-gray-700">Kode</label>
                                    <input id="code-{{ $product->id }}" name="code" type="text" value="{{ old("products.{$product->id}.code", $product->code) }}" required
                                           class="w-full rounded-md border-gray-300 px-4 py-2.5 focus:border-orange-500 focus:ring-orange-500">
                                </div>

                                <div>
                                    <label for="buy-price-{{ $product->id }}" class="mb-1.5 block text-sm font-medium text-gray-700">Harga Beli</label>
                                    <input id="buy-price-{{ $product->id }}" name="buy_price" type="number" min="0" value="{{ old("products.{$product->id}.buy_price", (int) $product->buy_price) }}"
                                           class="w-full rounded-md border-gray-300 px-4 py-2.5 focus:border-orange-500 focus:ring-orange-500">
                                </div>

                                <div>
                                    <label for="sell-price-{{ $product->id }}" class="mb-1.5 block text-sm font-medium text-gray-700">Harga Jual</label>
                                    <input id="sell-price-{{ $product->id }}" name="sell_price" type="number" min="0" value="{{ old("products.{$product->id}.sell_price", (int) $product->sell_price) }}" required
                                           class="w-full rounded-md border-gray-300 px-4 py-2.5 focus:border-orange-500 focus:ring-orange-500">
                                </div>
                            </div>

                            <div class="grid gap-4 xl:grid-cols-[1.4fr_110px_130px_100px_auto] xl:items-end">
                                <div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h3 class="font-semibold text-gray-800">{{ $product->name }}</h3>
                                        @if ($isLowStock)
                                            <span class="rounded-md bg-red-100 px-2 py-1 text-xs font-semibold text-red-700">Stok Tipis</span>
                                        @endif
                                        @unless ($product->is_active)
                                            <span class="rounded-md bg-gray-100 px-2 py-1 text-xs font-semibold text-gray-600">Nonaktif</span>
                                        @endunless
                                        @if ($product->pending_stock_deduction > 0)
                                            <span class="rounded-md bg-amber-100 px-2 py-1 text-xs font-semibold text-amber-700">{{ $product->pending_stock_deduction }} terjual sebelum stok update</span>
                                        @endif
                                    </div>

                                    <div class="mt-2 flex flex-wrap items-center gap-2 text-sm text-gray-500">
                                        <span class="font-mono">{{ $product->code }}</span>
                                        @foreach ($product->categories as $category)
                                            <span class="inline-flex items-center gap-1 rounded-md bg-gray-50 px-2 py-1">
                                                <span class="h-2.5 w-2.5 rounded-full" style="background-color: {{ $category->color }}"></span>
                                                {{ $category->name }}
                                            </span>
                                        @endforeach
                                    </div>
                                </div>

                                <div>
                                    <label for="stock-{{ $product->id }}" class="mb-1.5 block text-sm font-medium text-gray-700">Stok</label>
                                    <input id="stock-{{ $product->id }}" name="stock" type="number" min="0" value="{{ old("products.{$product->id}.stock", $product->stock) }}" required
                                           class="w-full rounded-md border-gray-300 px-4 py-2.5 focus:border-orange-500 focus:ring-orange-500">
                                </div>

                                <div>
                                    <label for="minimum-stock-{{ $product->id }}" class="mb-1.5 block text-sm font-medium text-gray-700">Stok Minimal</label>
                                    <input id="minimum-stock-{{ $product->id }}" name="minimum_stock" type="number" min="0" value="{{ old("products.{$product->id}.minimum_stock", $product->minimum_stock) }}" required
                                           class="w-full rounded-md border-gray-300 px-4 py-2.5 focus:border-orange-500 focus:ring-orange-500">
                                </div>

                                <div>
                                    <label for="unit-{{ $product->id }}" class="mb-1.5 block text-sm font-medium text-gray-700">Satuan</label>
                                    <input id="unit-{{ $product->id }}" name="unit" type="text" value="{{ old("products.{$product->id}.unit", $product->unit) }}" required
                                           class="w-full rounded-md border-gray-300 px-4 py-2.5 focus:border-orange-500 focus:ring-orange-500">
                                </div>

                                <button type="submit"
                                        class="rounded-md bg-orange-500 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-orange-600">
                                    Simpan
                                </button>
                            </div>

                            <div class="mt-4">
                                <label for="description-{{ $product->id }}" class="mb-1.5 block text-sm font-medium text-gray-700">Deskripsi</label>
                                <textarea id="description-{{ $product->id }}" name="description" rows="2"
                                          class="w-full rounded-md border-gray-300 px-4 py-2.5 focus:border-orange-500 focus:ring-orange-500"
                                          placeholder="Catatan produk">{{ old("products.{$product->id}.description", $product->description) }}</textarea>
                            </div>

                            <div class="mt-4">
                                <label for="image-{{ $product->id }}" class="mb-1.5 block text-sm font-medium text-gray-700">Ganti Foto</label>
                                <input id="image-{{ $product->id }}" name="image" type="file" accept="image/*"
                                       class="w-full rounded-md border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-700 file:mr-4 file:rounded-md file:border-0 file:bg-orange-50 file:px-3 file:py-2 file:text-sm file:font-semibold file:text-orange-600 hover:file:bg-orange-100">
                                <p class="mt-1 text-xs text-gray-500">Kosongkan jika tidak ingin mengganti foto.</p>
                            </div>

                            <div class="mt-4">
                                <p class="mb-2 text-sm font-medium text-gray-700">Kategori</p>
                                <div class="flex flex-wrap gap-2">
                                    @foreach ($categories as $category)
                                        <label class="inline-flex items-center gap-2 rounded-md border border-gray-200 px-3 py-2 text-sm font-medium text-gray-700">
                                            <input name="categories[]" type="checkbox" value="{{ $category->id }}" @checked($product->categories->contains($category))
                                                   class="rounded border-gray-300 text-orange-500 focus:ring-orange-500">
                                            <span class="h-2.5 w-2.5 rounded-full" style="background-color: {{ $category->color }}"></span>
                                            {{ $category->name }}
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            <div class="mt-4 flex flex-wrap items-center gap-3">
                                <label class="inline-flex items-center gap-2 rounded-md border border-gray-200 px-3 py-2 text-sm font-medium text-gray-700">
                                    <input name="is_management" type="checkbox" value="1" @checked($product->is_management)
                                           class="rounded border-gray-300 text-orange-500 focus:ring-orange-500">
                                    Kelola stok
                                </label>

                                <label class="inline-flex items-center gap-2 rounded-md border border-gray-200 px-3 py-2 text-sm font-medium text-gray-700">
                                    <input name="is_active" type="checkbox" value="1" @checked($product->is_active)
                                           class="rounded border-gray-300 text-orange-500 focus:ring-orange-500">
                                    Produk aktif
                                </label>

                                @if ($product->pending_stock_deduction > 0)
                                    <label class="inline-flex items-center gap-2 rounded-md border border-amber-200 px-3 py-2 text-sm font-medium text-amber-700">
                                        <input name="apply_pending_stock_deduction" type="checkbox" value="1"
                                               class="rounded border-gray-300 text-orange-500 focus:ring-orange-500">
                                        Kurangi stok baru dengan pending
                                    </label>
                                @endif

                                <span class="text-sm text-gray-500">
                                    Harga jual Rp {{ number_format($product->sell_price, 0, ',', '.') }}
                                </span>

                                <button type="button"
                                        onclick="confirmDeleteProduct({{ $product->id }})"
                                        class="rounded-md border border-red-200 px-4 py-2.5 text-sm font-semibold text-red-600 transition hover:bg-red-50">
                                    Hapus
                                </button>
                            </div>
                                </div>
                            </details>
                        </form>

                        <form id="delete-product-{{ $product->id }}" method="POST" action="{{ route('stok.destroy', $product) }}" class="hidden">
                            @csrf
                            @method('DELETE')
                        </form>
                    @empty
                        <div class="p-12 text-center">
                            <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-md bg-blue-100 text-2xl text-blue-600">
                                <span class="icon-[solar--box-bold]"></span>
                            </div>
                            <p class="text-lg font-semibold text-gray-800">Produk tidak ditemukan</p>
                            <p class="mt-1 text-gray-500">Coba ubah kata kunci atau filter stok.</p>
                        </div>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
</x-kasir-layout>

<script>
function confirmDeleteProduct(productId) {
    Swal.fire({
        title: 'Hapus produk?',
        text: 'Produk tanpa riwayat transaksi akan dihapus. Produk yang sudah pernah terjual akan dinonaktifkan.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById(`delete-product-${productId}`).submit();
        }
    });
}
</script>
