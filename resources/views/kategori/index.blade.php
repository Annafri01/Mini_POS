<x-kasir-layout>
    <div class="max-w-7xl mx-auto px-4 py-6 md:mb-20">
        <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="mt-1 text-gray-500 text-center font-bold">Tambah, edit, dan atur urutan kategori produk</p>
            </div>

            {{-- <div>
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
            <details class="group h-fit rounded-md bg-white shadow-sm" open>
                <summary class="flex cursor-pointer list-none items-center justify-between gap-3 p-5">
                    <h2 class="text-lg font-semibold text-gray-800">Tambah Kategori</h2>
                    <span class="text-xl text-gray-400 transition group-open:rotate-180">v</span>
                </summary>

                <form method="POST" action="{{ route('kategori.store') }}" class="space-y-4 px-5 pb-5">
                    @csrf

                    <div>
                        <label for="name" class="mb-1.5 block text-sm font-medium text-gray-700">Nama</label>
                        <input id="name" name="name" type="text" value="{{ old('name') }}" required
                               class="w-full rounded-md border-gray-300 px-4 py-2.5 focus:border-orange-500 focus:ring-orange-500"
                               placeholder="Contoh: Makanan">
                    </div>

                    <div>
                        <label for="slug" class="mb-1.5 block text-sm font-medium text-gray-700">Slug</label>
                        <input id="slug" name="slug" type="text" value="{{ old('slug') }}"
                               class="w-full rounded-md border-gray-300 px-4 py-2.5 focus:border-orange-500 focus:ring-orange-500"
                               placeholder="Otomatis dari nama jika kosong">
                    </div>

                    <div>
                        <label for="description" class="mb-1.5 block text-sm font-medium text-gray-700">Deskripsi</label>
                        <textarea id="description" name="description" rows="3"
                                  class="w-full rounded-md border-gray-300 px-4 py-2.5 focus:border-orange-500 focus:ring-orange-500"
                                  placeholder="Catatan singkat kategori">{{ old('description') }}</textarea>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="color" class="mb-1.5 block text-sm font-medium text-gray-700">Warna</label>
                            <input id="color" name="color" type="color" value="{{ old('color', '#f97316') }}"
                                   class="h-11 w-full rounded-md border border-gray-300 bg-white px-2 py-1">
                        </div>

                        <div>
                            <label for="sequence" class="mb-1.5 block text-sm font-medium text-gray-700">Urutan</label>
                            <input id="sequence" name="sequence" type="number" min="0" value="{{ old('sequence', 0) }}"
                                   class="w-full rounded-md border-gray-300 px-4 py-2.5 focus:border-orange-500 focus:ring-orange-500">
                        </div>
                    </div>

                    <label class="flex items-center gap-3 rounded-md border border-gray-200 px-4 py-3">
                        <input name="is_active" type="checkbox" value="1" checked
                               class="rounded border-gray-300 text-orange-500 focus:ring-orange-500">
                        <span class="text-sm font-medium text-gray-700">Kategori aktif</span>
                    </label>

                    <button type="submit"
                            class="w-full rounded-md bg-orange-500 px-4 py-3 font-semibold text-white transition hover:bg-orange-600">
                        Simpan Kategori
                    </button>
                </form>
            </details>

            <section class="overflow-hidden rounded-md bg-white shadow-sm">
                <div class="border-b border-gray-100 p-5">
                    <h2 class="text-lg font-semibold text-gray-800">Daftar Kategori</h2>
                    <p class="mt-1 text-sm text-gray-500">{{ $categories->count() }} kategori tersimpan</p>
                </div>

                <div class="space-y-4 bg-orange-50/50 p-4">
                    @forelse ($categories as $category)
                        <form method="POST" action="{{ route('kategori.update', $category) }}" class="rounded-md border border-gray-100 bg-white p-5 shadow-sm">
                            <details class="group" open>
                                <summary class="flex cursor-pointer list-none items-start justify-between gap-4">
                                    <div class="min-w-0">
                                        <p class="truncate font-semibold text-gray-800">{{ $category->name }}</p>
                                        <p class="mt-1 text-sm text-gray-500">{{ $category->products_count }} produk</p>
                                    </div>
                                    <span class="text-xl text-gray-400 transition group-open:rotate-180">v</span>
                                </summary>
                                <div class="mt-5">
                            @csrf
                            @method('PUT')

                            <div class="grid gap-4 xl:grid-cols-[1.1fr_1fr_110px_120px_auto] xl:items-end">
                                <div>
                                    <label for="category-name-{{ $category->id }}" class="mb-1.5 block text-sm font-medium text-gray-700">Nama</label>
                                    <input id="category-name-{{ $category->id }}" name="name" type="text" value="{{ old("categories.{$category->id}.name", $category->name) }}" required
                                           class="w-full rounded-md border-gray-300 px-4 py-2.5 focus:border-orange-500 focus:ring-orange-500">
                                </div>

                                <div>
                                    <label for="category-slug-{{ $category->id }}" class="mb-1.5 block text-sm font-medium text-gray-700">Slug</label>
                                    <input id="category-slug-{{ $category->id }}" name="slug" type="text" value="{{ old("categories.{$category->id}.slug", $category->slug) }}"
                                           class="w-full rounded-md border-gray-300 px-4 py-2.5 focus:border-orange-500 focus:ring-orange-500">
                                </div>

                                <div>
                                    <label for="category-color-{{ $category->id }}" class="mb-1.5 block text-sm font-medium text-gray-700">Warna</label>
                                    <input id="category-color-{{ $category->id }}" name="color" type="color" value="{{ old("categories.{$category->id}.color", $category->color) }}"
                                           class="h-11 w-full rounded-md border border-gray-300 bg-white px-2 py-1">
                                </div>

                                <div>
                                    <label for="category-sequence-{{ $category->id }}" class="mb-1.5 block text-sm font-medium text-gray-700">Urutan</label>
                                    <input id="category-sequence-{{ $category->id }}" name="sequence" type="number" min="0" value="{{ old("categories.{$category->id}.sequence", $category->sequence) }}"
                                           class="w-full rounded-md border-gray-300 px-4 py-2.5 focus:border-orange-500 focus:ring-orange-500">
                                </div>

                                <div class="flex gap-2">
                                    <button type="submit"
                                            class="rounded-md bg-orange-500 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-orange-600">
                                        Simpan
                                    </button>
                                    <button type="button"
                                            onclick="confirmDeleteCategory({{ $category->id }})"
                                            class="rounded-md border border-red-200 px-4 py-2.5 text-sm font-semibold text-red-600 transition hover:bg-red-50">
                                        Hapus
                                    </button>
                                </div>
                            </div>

                            <div class="mt-4 grid gap-4 xl:grid-cols-[1fr_auto] xl:items-center">
                                <textarea name="description" rows="2"
                                          class="w-full rounded-md border-gray-300 px-4 py-2.5 focus:border-orange-500 focus:ring-orange-500"
                                          placeholder="Deskripsi kategori">{{ old("categories.{$category->id}.description", $category->description) }}</textarea>

                                <div class="flex flex-wrap items-center gap-3">
                                    <span class="inline-flex items-center gap-2 rounded-md bg-gray-50 px-3 py-2 text-sm text-gray-600">
                                        <span class="h-3 w-3 rounded-full" style="background-color: {{ $category->color }}"></span>
                                        {{ $category->products_count }} produk
                                    </span>

                                    <label class="inline-flex items-center gap-2 rounded-md border border-gray-200 px-3 py-2 text-sm font-medium text-gray-700">
                                        <input name="is_active" type="checkbox" value="1" @checked($category->is_active)
                                               class="rounded border-gray-300 text-orange-500 focus:ring-orange-500">
                                        Aktif
                                    </label>
                                </div>
                            </div>
                                </div>
                            </details>
                        </form>

                        <form id="delete-category-{{ $category->id }}" method="POST" action="{{ route('kategori.destroy', $category) }}" class="hidden">
                            @csrf
                            @method('DELETE')
                        </form>
                    @empty
                        <div class="p-12 text-center">
                            <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-md bg-orange-100 text-2xl text-orange-600">
                                <span class="icon-[nrk--category]"></span>
                            </div>
                            <p class="text-lg font-semibold text-gray-800">Belum ada kategori</p>
                            <p class="mt-1 text-gray-500">Tambahkan kategori pertama untuk mulai merapikan produk.</p>
                        </div>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
</x-kasir-layout>

<script>
function confirmDeleteCategory(categoryId) {
    Swal.fire({
        title: 'Hapus kategori?',
        text: 'Relasi produk pada kategori ini juga akan dilepas.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById(`delete-category-${categoryId}`).submit();
        }
    });
}
</script>
