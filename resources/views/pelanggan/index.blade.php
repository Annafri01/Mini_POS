<x-kasir-layout>
    <div class="max-w-7xl mx-auto px-4 py-6 md:mb-20">
        <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="mt-1 text-gray-500 text-center font-bold">Kelola identitas member dan poin reward</p>
            </div>

            {{-- <div class="flex flex-wrap gap-2">
                <a href="{{ route('kasir.pengaturan') }}" class="inline-flex items-center justify-center rounded-md border border-orange-200 bg-white px-4 py-2.5 text-sm font-semibold text-orange-600 transition hover:bg-orange-50">
                    Kembali ke Pengaturan
                </a>
                <a href="{{ route('kasir.index') }}" class="inline-flex items-center justify-center rounded-md border border-orange-200 bg-white px-4 py-2.5 text-sm font-semibold text-orange-600 transition hover:bg-orange-50">
                    Kembali ke Kasir
                </a>
            </div> --}}
        </div>

        @if (session('status'))
            <div class="mb-5 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-700">
                {{ session('status') }}
            </div>
        @endif

        @if (session('accessDenied'))
            <div class="mb-5 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700">
                {{ session('accessDenied') }}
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
                    <h2 class="text-lg font-semibold text-gray-800">Ringkasan Pelanggan</h2>
                    <div class="mt-5 grid grid-cols-2 gap-3">
                        <div class="rounded-md bg-orange-50 p-4">
                            <p class="text-sm text-orange-700">Total</p>
                            <p class="mt-1 text-2xl font-bold text-gray-800">{{ $summary['customers'] }}</p>
                        </div>
                        <div class="rounded-md bg-green-50 p-4">
                            <p class="text-sm text-green-700">Aktif</p>
                            <p class="mt-1 text-2xl font-bold text-gray-800">{{ $summary['active'] }}</p>
                        </div>
                        <div class="rounded-md bg-gray-50 p-4">
                            <p class="text-sm text-gray-600">Nonaktif</p>
                            <p class="mt-1 text-2xl font-bold text-gray-800">{{ $summary['inactive'] }}</p>
                        </div>
                        <div class="rounded-md bg-purple-50 p-4">
                            <p class="text-sm text-purple-700">Total Poin</p>
                            <p class="mt-1 text-2xl font-bold text-gray-800">{{ number_format($summary['points']) }}</p>
                        </div>
                    </div>
                </div>

                <details class="group rounded-md bg-white shadow-sm" open>
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-3 p-5">
                        <h2 class="text-lg font-semibold text-gray-800">Tambah Pelanggan</h2>
                        <span class="text-xl text-gray-400 transition group-open:rotate-180">v</span>
                    </summary>
                    <form method="POST" action="{{ route('member.store') }}" class="space-y-4 px-5 pb-5">
                        @csrf

                        <div>
                            <label for="name" class="mb-1.5 block text-sm font-medium text-gray-700">Nama</label>
                            <input id="name" name="name" type="text" value="{{ old('name') }}" required class="w-full rounded-md border-gray-300 px-4 py-2.5 focus:border-orange-500 focus:ring-orange-500" placeholder="Nama member">
                        </div>

                        <div>
                            <label for="phone" class="mb-1.5 block text-sm font-medium text-gray-700">Nomor HP</label>
                            <input id="phone" name="phone" type="text" value="{{ old('phone') }}" class="w-full rounded-md border-gray-300 px-4 py-2.5 focus:border-orange-500 focus:ring-orange-500" placeholder="08xxxxxxxxxx">
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label for="point" class="mb-1.5 block text-sm font-medium text-gray-700">Poin</label>
                                <input id="point" name="point" type="number" min="0" value="{{ old('point', 0) }}" class="w-full rounded-md border-gray-300 px-4 py-2.5 focus:border-orange-500 focus:ring-orange-500">
                            </div>
                            <div>
                                <label for="birthday_date" class="mb-1.5 block text-sm font-medium text-gray-700">Tanggal Lahir</label>
                                <input id="birthday_date" name="birthday_date" type="date" value="{{ old('birthday_date') }}" class="w-full rounded-md border-gray-300 px-4 py-2.5 focus:border-orange-500 focus:ring-orange-500">
                            </div>
                        </div>

                        <div>
                            <label for="address" class="mb-1.5 block text-sm font-medium text-gray-700">Alamat</label>
                            <textarea id="address" name="address" rows="3" class="w-full rounded-md border-gray-300 px-4 py-2.5 focus:border-orange-500 focus:ring-orange-500" placeholder="Alamat member">{{ old('address') }}</textarea>
                        </div>

                        <label class="flex items-center gap-3 rounded-md border border-gray-200 px-4 py-3">
                            <input name="is_active" type="checkbox" value="1" checked class="rounded border-gray-300 text-orange-500 focus:ring-orange-500">
                            <span class="text-sm font-medium text-gray-700">Pelanggan aktif</span>
                        </label>

                        <button type="submit" class="w-full rounded-md bg-orange-500 px-4 py-3 font-semibold text-white transition hover:bg-orange-600">
                            Tambah Pelanggan
                        </button>
                    </form>
                </details>

                <details class="group rounded-md bg-white shadow-sm" open>
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-3 p-5">
                        <h2 class="text-lg font-semibold text-gray-800">Filter Pelanggan</h2>
                        <span class="text-xl text-gray-400 transition group-open:rotate-180">v</span>
                    </summary>
                    <form method="GET" action="{{ route('member.index') }}" class="space-y-4 px-5 pb-5">
                        <input name="search" type="text" value="{{ $search }}" class="w-full rounded-md border-gray-300 px-4 py-2.5 focus:border-orange-500 focus:ring-orange-500" placeholder="Cari nama atau nomor HP">
                        <select name="status" class="w-full rounded-md border-gray-300 px-4 py-2.5 focus:border-orange-500 focus:ring-orange-500">
                            <option value="">Semua status</option>
                            <option value="active" @selected($status === 'active')>Aktif</option>
                            <option value="inactive" @selected($status === 'inactive')>Nonaktif</option>
                        </select>
                        <div class="flex gap-2">
                            <button type="submit" class="flex-1 rounded-md bg-orange-500 px-4 py-3 font-semibold text-white transition hover:bg-orange-600">Terapkan</button>
                            <a href="{{ route('member.index') }}" class="inline-flex items-center justify-center rounded-md border border-gray-200 px-4 py-3 text-sm font-semibold text-gray-600 transition hover:bg-gray-50">Reset</a>
                        </div>
                    </form>
                </details>
            </section>

            <section class="overflow-hidden rounded-md bg-white shadow-sm">
                <div class="border-b border-gray-100 p-5">
                    <h2 class="text-lg font-semibold text-gray-800">Daftar Pelanggan</h2>
                    <p class="mt-1 text-sm text-gray-500">{{ $customers->count() }} member ditampilkan</p>
                </div>

                <div class="space-y-4 bg-orange-50/50 p-4">
                    @forelse ($customers as $customer)
                        <form method="POST" action="{{ route('member.update', $customer) }}" class="rounded-md border border-gray-100 bg-white p-5 shadow-sm">
                            <details class="group" open>
                                <summary class="flex cursor-pointer list-none items-start justify-between gap-4">
                                    <div class="min-w-0">
                                        <p class="truncate font-semibold text-gray-800">{{ $customer->name }}</p>
                                        <p class="mt-1 text-sm text-gray-500">{{ $customer->phone ?: 'Tanpa nomor HP' }} - {{ $customer->point }} poin</p>
                                    </div>
                                    <span class="text-xl text-gray-400 transition group-open:rotate-180">v</span>
                                </summary>
                                <div class="mt-5">
                            @csrf
                            @method('PUT')

                            <div class="grid gap-4 xl:grid-cols-[1.2fr_170px_110px_150px_auto] xl:items-end">
                                <div>
                                    <label for="customer-name-{{ $customer->id }}" class="mb-1.5 block text-sm font-medium text-gray-700">Nama</label>
                                    <input id="customer-name-{{ $customer->id }}" name="name" type="text" value="{{ old("customers.{$customer->id}.name", $customer->name) }}" required class="w-full rounded-md border-gray-300 px-4 py-2.5 focus:border-orange-500 focus:ring-orange-500">
                                </div>
                                <div>
                                    <label for="customer-phone-{{ $customer->id }}" class="mb-1.5 block text-sm font-medium text-gray-700">Nomor HP</label>
                                    <input id="customer-phone-{{ $customer->id }}" name="phone" type="text" value="{{ old("customers.{$customer->id}.phone", $customer->phone) }}" class="w-full rounded-md border-gray-300 px-4 py-2.5 focus:border-orange-500 focus:ring-orange-500">
                                </div>
                                <div>
                                    <label for="customer-point-{{ $customer->id }}" class="mb-1.5 block text-sm font-medium text-gray-700">Poin</label>
                                    <input id="customer-point-{{ $customer->id }}" name="point" type="number" min="0" value="{{ old("customers.{$customer->id}.point", $customer->point) }}" class="w-full rounded-md border-gray-300 px-4 py-2.5 focus:border-orange-500 focus:ring-orange-500">
                                </div>
                                <div>
                                    <label for="customer-birthday-{{ $customer->id }}" class="mb-1.5 block text-sm font-medium text-gray-700">Tanggal Lahir</label>
                                    <input id="customer-birthday-{{ $customer->id }}" name="birthday_date" type="date" value="{{ old("customers.{$customer->id}.birthday_date", $customer->birthday_date?->format('Y-m-d')) }}" class="w-full rounded-md border-gray-300 px-4 py-2.5 focus:border-orange-500 focus:ring-orange-500">
                                </div>
                                <button type="submit" class="rounded-md bg-orange-500 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-orange-600">Simpan</button>
                            </div>

                            <div class="mt-4 grid gap-4 xl:grid-cols-[1fr_auto] xl:items-center">
                                <textarea name="address" rows="2" class="w-full rounded-md border-gray-300 px-4 py-2.5 focus:border-orange-500 focus:ring-orange-500" placeholder="Alamat member">{{ old("customers.{$customer->id}.address", $customer->address) }}</textarea>
                                <div class="flex flex-wrap items-center gap-3">
                                    <span class="rounded-md bg-gray-50 px-3 py-2 text-sm text-gray-600">{{ $customer->invoices_count }} transaksi</span>
                                    <label class="inline-flex items-center gap-2 rounded-md border border-gray-200 px-3 py-2 text-sm font-medium text-gray-700">
                                        <input name="is_active" type="checkbox" value="1" @checked($customer->is_active) class="rounded border-gray-300 text-orange-500 focus:ring-orange-500">
                                        Aktif
                                    </label>
                                    <button type="button" onclick="confirmDeleteCustomer({{ $customer->id }})" class="rounded-md border border-red-200 px-4 py-2.5 text-sm font-semibold text-red-600 transition hover:bg-red-50">Hapus</button>
                                </div>
                            </div>
                                </div>
                            </details>
                        </form>

                        <form id="delete-customer-{{ $customer->id }}" method="POST" action="{{ route('member.destroy', $customer) }}" class="hidden">
                            @csrf
                            @method('DELETE')
                        </form>
                    @empty
                        <div class="p-12 text-center">
                            <p class="text-lg font-semibold text-gray-800">Pelanggan tidak ditemukan</p>
                            <p class="mt-1 text-gray-500">Coba ubah filter atau tambahkan member baru.</p>
                        </div>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
</x-kasir-layout>

<script>
function confirmDeleteCustomer(customerId) {
    Swal.fire({
        title: 'Hapus member?',
        text: 'Pelanggan dengan riwayat transaksi akan dinonaktifkan.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById(`delete-customer-${customerId}`).submit();
        }
    });
}
</script>
