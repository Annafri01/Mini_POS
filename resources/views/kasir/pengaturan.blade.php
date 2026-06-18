<x-kasir-layout>

    <div class="max-w-4xl mx-auto px-4 py-6 md:mb-20">

        {{-- <div class="mb-8">
            <p class="text-gray-500 mt-1">Kelola sistem POS UMKM Anda</p>
        </div> --}}

        <div class="bg-white rounded-md shadow-sm divide-y">

            {{-- Menu untuk Administrator --}}
            @if($isAdmin)
            <a href="{{ route('finance.index') }}" class="setting-item group">
                <div class="flex items-center gap-4 p-6">
                    <div class="w-12 h-12 bg-green-100 rounded-2xl flex items-center justify-center text-3xl">📊</div>
                    <div class="flex-1">
                        <h3 class="font-semibold text-lg text-gray-800">Pendapatan</h3>
                        <p class="text-gray-500 text-sm">Laporan pendapatan harian, bulanan, dan grafik</p>
                    </div>
                    <span class="text-gray-400 group-hover:text-orange-500 transition">→</span>
                </div>
            </a>

            <a href="{{ route('stok.index') }}" class="setting-item group">
                <div class="flex items-center gap-4 p-6">
                    <div class="w-12 h-12 bg-blue-100 rounded-2xl flex items-center justify-center text-3xl">📦</div>
                    <div class="flex-1">
                        <h3 class="font-semibold text-lg text-gray-800">Manajemen Stok</h3>
                        <p class="text-gray-500 text-sm">Kelola stok barang, stok minimal, dan alert</p>
                    </div>
                    <span class="text-gray-400 group-hover:text-orange-500 transition">→</span>
                </div>
            </a>

            <a href="{{ route('pos-config.index') }}" class="setting-item group">
                <div class="flex items-center gap-4 p-6">
                    <div class="w-12 h-12 bg-orange-100 rounded-2xl flex items-center justify-center text-3xl">⚙</div>
                    <div class="flex-1">
                        <h3 class="font-semibold text-lg text-gray-800">Konfigurasi POS</h3>
                        <p class="text-gray-500 text-sm">Atur poin reward dan metode pembayaran</p>
                    </div>
                    <span class="text-gray-400 group-hover:text-orange-500 transition">→</span>
                </div>
            </a>

            <a href="{{ route('kategori.index') }}" class="setting-item group">
                <div class="flex items-center gap-4 p-6">
                    <div class="w-12 h-12 bg-purple-100 rounded-2xl flex items-center justify-center text-3xl">📂</div>
                    <div class="flex-1">
                        <h3 class="font-semibold text-lg text-gray-800">Manajemen Kategori</h3>
                        <p class="text-gray-500 text-sm">Tambah, edit, dan urutkan kategori produk</p>
                    </div>
                    <span class="text-gray-400 group-hover:text-orange-500 transition">→</span>
                </div>
            </a>

            <a href="{{ route('pengguna.index') }}" class="setting-item group">
                <div class="flex items-center gap-4 p-6">
                    <div class="w-12 h-12 bg-red-100 rounded-2xl flex items-center justify-center text-3xl">👤</div>
                    <div class="flex-1">
                        <h3 class="font-semibold text-lg text-gray-800">Data Pengguna & Roles</h3>
                        <p class="text-gray-500 text-sm">Kelola akun kasir, admin, dan hak akses</p>
                    </div>
                    <span class="text-gray-400 group-hover:text-orange-500 transition">→</span>
                </div>
            </a>
            @endif

            <a href="{{ route('member.index') }}" class="setting-item group">
                <div class="flex items-center gap-4 p-6">
                    <div class="w-12 h-12 bg-amber-100 rounded-2xl flex items-center justify-center text-3xl">👥</div>
                    <div class="flex-1">
                        <h3 class="font-semibold text-lg text-gray-800">Data Pelanggan</h3>
                        <p class="text-gray-500 text-sm">Kelola data member dan poin reward</p>
                    </div>
                    <span class="text-gray-400 group-hover:text-orange-500 transition">→</span>
                </div>
            </a>
            
            {{-- Kas Masuk / Keluar --}}
            <a href="{{ route('kasir.cash-movement.index') }}" class="setting-item group">
                <div class="flex items-center gap-4 p-6">
                    <div class="w-12 h-12 bg-emerald-100 rounded-2xl flex items-center justify-center text-sm font-bold text-emerald-700">Rp</div>
                    <div class="flex-1">
                        <h3 class="font-semibold text-lg text-gray-800">Kas Masuk / Keluar</h3>
                        <p class="text-gray-500 text-sm">Catat pemasukan dan pengeluaran shift berjalan</p>
                    </div>
                    <span class="text-gray-400 group-hover:text-orange-500 transition">→</span>
                </div>
            </a>
            {{-- Tutup Kasir --}}
            <a href="{{ route('kasir.shift.close.form') }}" class="setting-item group">
                <div class="flex items-center gap-4 p-6">
                    <div class="w-12 h-12 bg-red-100 rounded-2xl flex items-center justify-center text-3xl">🔒</div>
                    <div class="flex-1">
                        <h3 class="font-semibold text-lg text-red-600">Tutup Kasir</h3>
                        <p class="text-gray-500 text-sm">Akhiri shift hari ini dan cetak laporan</p>
                    </div>
                    <span class="text-gray-400 group-hover:text-red-500 transition">→</span>
                </div>
            </a>

            {{-- LOGOUT BARU --}}
            <a href="#" onclick="logoutUser()" class="setting-item group">
                <div class="flex items-center gap-4 p-6">
                    <div class="w-12 h-12 bg-gray-100 rounded-2xl flex items-center justify-center text-3xl">🚪</div>
                    <div class="flex-1">
                        <h3 class="font-semibold text-lg text-gray-800">Keluar (Logout)</h3>
                        <p class="text-gray-500 text-sm">Akhiri sesi login saat ini</p>
                    </div>
                    <span class="text-gray-400 group-hover:text-red-500 transition">→</span>
                </div>
            </a>

        </div>
    </div>

</x-kasir-layout>

{{-- Script Logout --}}
<script>
function logoutUser() {
    Swal.fire({
        title: 'Yakin ingin keluar?',
        text: "Anda akan keluar dari sistem kasir",
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#f97316',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Ya, Keluar',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            // Buat form logout otomatis (Laravel default)
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '{{ route("logout") }}';
            
            const csrf = document.createElement('input');
            csrf.type = 'hidden';
            csrf.name = '_token';
            csrf.value = '{{ csrf_token() }}';
            
            form.appendChild(csrf);
            document.body.appendChild(form);
            form.submit();
        }
    });
}
</script>

