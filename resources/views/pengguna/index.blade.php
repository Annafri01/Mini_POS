<x-kasir-layout>
    <div class="max-w-7xl mx-auto px-4 py-6 md:mb-20">
        <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="mt-1 text-gray-500 text-center font-bold">Kelola akun kasir, admin, PIN, dan status akses</p>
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
                    <h2 class="text-lg font-semibold text-gray-800">Ringkasan Pengguna</h2>
                    <div class="mt-5 grid grid-cols-2 gap-3">
                        <div class="rounded-md bg-orange-50 p-4">
                            <p class="text-sm text-orange-700">Total</p>
                            <p class="mt-1 text-2xl font-bold text-gray-800">{{ $summary['users'] }}</p>
                        </div>
                        <div class="rounded-md bg-purple-50 p-4">
                            <p class="text-sm text-purple-700">Admin</p>
                            <p class="mt-1 text-2xl font-bold text-gray-800">{{ $summary['admins'] }}</p>
                        </div>
                        <div class="rounded-md bg-blue-50 p-4">
                            <p class="text-sm text-blue-700">Kasir</p>
                            <p class="mt-1 text-2xl font-bold text-gray-800">{{ $summary['cashiers'] }}</p>
                        </div>
                        <div class="rounded-md bg-gray-50 p-4">
                            <p class="text-sm text-gray-600">Nonaktif</p>
                            <p class="mt-1 text-2xl font-bold text-gray-800">{{ $summary['inactive'] }}</p>
                        </div>
                    </div>
                </div>

                <details class="group rounded-md bg-white shadow-sm" open>
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-3 p-5">
                        <h2 class="text-lg font-semibold text-gray-800">Tambah Pengguna</h2>
                        <span class="text-xl text-gray-400 transition group-open:rotate-180">v</span>
                    </summary>
                    <form method="POST" action="{{ route('pengguna.store') }}" class="space-y-4 px-5 pb-5">
                        @csrf

                        <div>
                            <label for="name" class="mb-1.5 block text-sm font-medium text-gray-700">Nama</label>
                            <input id="name" name="name" type="text" value="{{ old('name') }}" required class="w-full rounded-md border-gray-300 px-4 py-2.5 focus:border-orange-500 focus:ring-orange-500" placeholder="Nama pengguna">
                        </div>

                        <div>
                            <label for="email" class="mb-1.5 block text-sm font-medium text-gray-700">Email</label>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" required class="w-full rounded-md border-gray-300 px-4 py-2.5 focus:border-orange-500 focus:ring-orange-500" placeholder="nama@email.com">
                        </div>

                        <div>
                            <label for="phone" class="mb-1.5 block text-sm font-medium text-gray-700">Nomor HP</label>
                            <input id="phone" name="phone" type="text" value="{{ old('phone') }}" class="w-full rounded-md border-gray-300 px-4 py-2.5 focus:border-orange-500 focus:ring-orange-500" placeholder="08xxxxxxxxxx">
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label for="pin" class="mb-1.5 block text-sm font-medium text-gray-700">PIN</label>
                                <input id="pin" name="pin" type="password" inputmode="numeric" required class="w-full rounded-md border-gray-300 px-4 py-2.5 focus:border-orange-500 focus:ring-orange-500" placeholder="4-6 digit">
                            </div>
                            <div>
                                <label for="role" class="mb-1.5 block text-sm font-medium text-gray-700">Role</label>
                                <select id="role" name="role" required class="w-full rounded-md border-gray-300 px-4 py-2.5 focus:border-orange-500 focus:ring-orange-500">
                                    <option value="user">Kasir</option>
                                    <option value="admin">Admin</option>
                                </select>
                            </div>
                        </div>

                        <label class="flex items-center gap-3 rounded-md border border-gray-200 px-4 py-3">
                            <input name="is_active" type="checkbox" value="1" checked class="rounded border-gray-300 text-orange-500 focus:ring-orange-500">
                            <span class="text-sm font-medium text-gray-700">Pengguna aktif</span>
                        </label>

                        <button type="submit" class="w-full rounded-md bg-orange-500 px-4 py-3 font-semibold text-white transition hover:bg-orange-600">
                            Tambah Pengguna
                        </button>
                    </form>
                </details>

                <details class="group rounded-md bg-white shadow-sm" open>
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-3 p-5">
                        <h2 class="text-lg font-semibold text-gray-800">Filter Pengguna</h2>
                        <span class="text-xl text-gray-400 transition group-open:rotate-180">v</span>
                    </summary>
                    <form method="GET" action="{{ route('pengguna.index') }}" class="space-y-4 px-5 pb-5">
                        <input name="search" type="text" value="{{ $search }}" class="w-full rounded-md border-gray-300 px-4 py-2.5 focus:border-orange-500 focus:ring-orange-500" placeholder="Cari nama, email, atau nomor HP">
                        <select name="role" class="w-full rounded-md border-gray-300 px-4 py-2.5 focus:border-orange-500 focus:ring-orange-500">
                            <option value="">Semua role</option>
                            <option value="admin" @selected($role === 'admin')>Admin</option>
                            <option value="user" @selected($role === 'user')>Kasir</option>
                        </select>
                        <select name="status" class="w-full rounded-md border-gray-300 px-4 py-2.5 focus:border-orange-500 focus:ring-orange-500">
                            <option value="">Semua status</option>
                            <option value="active" @selected($status === 'active')>Aktif</option>
                            <option value="inactive" @selected($status === 'inactive')>Nonaktif</option>
                        </select>
                        <div class="flex gap-2">
                            <button type="submit" class="flex-1 rounded-md bg-orange-500 px-4 py-3 font-semibold text-white transition hover:bg-orange-600">Terapkan</button>
                            <a href="{{ route('pengguna.index') }}" class="inline-flex items-center justify-center rounded-md border border-gray-200 px-4 py-3 text-sm font-semibold text-gray-600 transition hover:bg-gray-50">Reset</a>
                        </div>
                    </form>
                </details>
            </section>

            <section class="overflow-hidden rounded-md bg-white shadow-sm">
                <div class="border-b border-gray-100 p-5">
                    <h2 class="text-lg font-semibold text-gray-800">Daftar Pengguna</h2>
                    <p class="mt-1 text-sm text-gray-500">{{ $users->count() }} pengguna ditampilkan</p>
                </div>

                <div class="space-y-4 bg-orange-50/50 p-4">
                    @forelse ($users as $user)
                        <form method="POST" action="{{ route('pengguna.update', $user) }}" class="rounded-md border border-gray-100 bg-white p-5 shadow-sm">
                            <details class="group" open>
                                <summary class="flex cursor-pointer list-none items-start justify-between gap-4">
                                    <div class="min-w-0">
                                        <p class="truncate font-semibold text-gray-800">{{ $user->name }}</p>
                                        <p class="mt-1 text-sm text-gray-500">{{ $user->email }} - {{ $user->role === 'admin' ? 'Admin' : 'Kasir' }}</p>
                                    </div>
                                    <span class="text-xl text-gray-400 transition group-open:rotate-180">v</span>
                                </summary>
                                <div class="mt-5">
                            @csrf
                            @method('PUT')

                            <div class="grid gap-4 xl:grid-cols-[1fr_1fr_150px_140px_auto] xl:items-end">
                                <div>
                                    <label for="user-name-{{ $user->id }}" class="mb-1.5 block text-sm font-medium text-gray-700">Nama</label>
                                    <input id="user-name-{{ $user->id }}" name="name" type="text" value="{{ old("users.{$user->id}.name", $user->name) }}" required class="w-full rounded-md border-gray-300 px-4 py-2.5 focus:border-orange-500 focus:ring-orange-500">
                                </div>
                                <div>
                                    <label for="user-email-{{ $user->id }}" class="mb-1.5 block text-sm font-medium text-gray-700">Email</label>
                                    <input id="user-email-{{ $user->id }}" name="email" type="email" value="{{ old("users.{$user->id}.email", $user->email) }}" required class="w-full rounded-md border-gray-300 px-4 py-2.5 focus:border-orange-500 focus:ring-orange-500">
                                </div>
                                <div>
                                    <label for="user-phone-{{ $user->id }}" class="mb-1.5 block text-sm font-medium text-gray-700">Nomor HP</label>
                                    <input id="user-phone-{{ $user->id }}" name="phone" type="text" value="{{ old("users.{$user->id}.phone", $user->phone) }}" class="w-full rounded-md border-gray-300 px-4 py-2.5 focus:border-orange-500 focus:ring-orange-500">
                                </div>
                                <div>
                                    <label for="user-role-{{ $user->id }}" class="mb-1.5 block text-sm font-medium text-gray-700">Role</label>
                                    <select id="user-role-{{ $user->id }}" name="role" required class="w-full rounded-md border-gray-300 px-4 py-2.5 focus:border-orange-500 focus:ring-orange-500">
                                        <option value="user" @selected($user->role === 'user')>Kasir</option>
                                        <option value="admin" @selected($user->role === 'admin')>Admin</option>
                                    </select>
                                </div>
                                <button type="submit" class="rounded-md bg-orange-500 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-orange-600">Simpan</button>
                            </div>

                            <div class="mt-4 flex flex-wrap items-end gap-3">
                                <div class="w-full sm:w-48">
                                    <label for="user-pin-{{ $user->id }}" class="mb-1.5 block text-sm font-medium text-gray-700">PIN Baru</label>
                                    <input id="user-pin-{{ $user->id }}" name="pin" type="password" inputmode="numeric" class="w-full rounded-md border-gray-300 px-4 py-2.5 focus:border-orange-500 focus:ring-orange-500" placeholder="Kosongkan">
                                </div>

                                <span class="rounded-md bg-gray-50 px-3 py-2.5 text-sm text-gray-600">{{ $user->invoices_count }} transaksi</span>

                                <label class="inline-flex items-center gap-2 rounded-md border border-gray-200 px-3 py-2.5 text-sm font-medium text-gray-700">
                                    <input name="is_active" type="checkbox" value="1" @checked($user->is_active) @disabled($user->is(auth()->user())) class="rounded border-gray-300 text-orange-500 focus:ring-orange-500">
                                    Aktif
                                </label>

                                @if ($user->is(auth()->user()))
                                    <span class="rounded-md bg-orange-50 px-3 py-2.5 text-sm font-semibold text-orange-700">Akun sedang dipakai</span>
                                @endif

                                <button type="button" onclick="confirmDeleteUser({{ $user->id }})" class="rounded-md border border-red-200 px-4 py-2.5 text-sm font-semibold text-red-600 transition hover:bg-red-50">
                                    Hapus
                                </button>
                            </div>
                                </div>
                            </details>
                        </form>

                        <form id="delete-user-{{ $user->id }}" method="POST" action="{{ route('pengguna.destroy', $user) }}" class="hidden">
                            @csrf
                            @method('DELETE')
                        </form>
                    @empty
                        <div class="p-12 text-center">
                            <p class="text-lg font-semibold text-gray-800">Pengguna tidak ditemukan</p>
                            <p class="mt-1 text-gray-500">Coba ubah filter atau tambahkan pengguna baru.</p>
                        </div>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
</x-kasir-layout>

<script>
function confirmDeleteUser(userId) {
    Swal.fire({
        title: 'Hapus pengguna?',
        text: 'Pengguna dengan riwayat penting akan dinonaktifkan.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById(`delete-user-${userId}`).submit();
        }
    });
}
</script>
