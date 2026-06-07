<x-kasir-layout>
    <div class="max-w-5xl mx-auto px-4 py-6 md:mb-20">
        <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="mt-1 text-gray-500 font-bold text-center">Atur poin reward dan pilihan metode pembayaran</p>
            </div>

            {{-- <a href="{{ route('kasir.pengaturan') }}" class="inline-flex items-center justify-center rounded-md border border-orange-200 bg-white px-4 py-2.5 text-sm font-semibold text-orange-600 transition hover:bg-orange-50">
                Kembali ke Pengaturan
            </a> --}}
        </div>

        @if (session('status'))
            <div class="mb-5 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-700">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-5 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                <p class="font-semibold">Konfigurasi belum bisa disimpan.</p>
                <ul class="mt-2 list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('pos-config.update') }}" class="space-y-6">
            @csrf
            @method('PUT')

            <details class="group rounded-md bg-white shadow-sm" open>
                <summary class="flex cursor-pointer list-none items-center justify-between gap-3 p-5">
                    <h2 class="text-lg font-semibold text-gray-800">Pengaturan Poin</h2>
                    <span class="text-xl text-gray-400 transition group-open:rotate-180">v</span>
                </summary>
                <div class="grid gap-4 px-5 pb-5 sm:grid-cols-2">
                    <div>
                        <label for="point_reward_percent" class="mb-1.5 block text-sm font-medium text-gray-700">Reward poin dari total belanja (%)</label>
                        <input id="point_reward_percent" name="point_reward_percent" type="number" min="0" max="100" step="0.01"
                               value="{{ old('point_reward_percent', $settings['point_reward_percent'] ?? 10) }}"
                               class="w-full rounded-md border-gray-300 px-4 py-2.5 focus:border-orange-500 focus:ring-orange-500">
                    </div>

                    <div>
                        <label for="point_value" class="mb-1.5 block text-sm font-medium text-gray-700">Nilai 1 poin saat dipakai (Rp)</label>
                        <input id="point_value" name="point_value" type="number" min="1"
                               value="{{ old('point_value', $settings['point_value'] ?? 100) }}"
                               class="w-full rounded-md border-gray-300 px-4 py-2.5 focus:border-orange-500 focus:ring-orange-500">
                    </div>
                </div>
            </details>

            <section class="rounded-md bg-white shadow-sm">
                <div class="border-b border-gray-100 p-5">
                    <h2 class="text-lg font-semibold text-gray-800">Metode Pembayaran</h2>
                    <p class="mt-1 text-sm text-gray-500">Metode aktif akan muncul pada halaman pembayaran.</p>
                </div>

                <div class="space-y-4 bg-orange-50/50 p-4">
                    @foreach ($paymentMethods as $method)
                        <details class="group rounded-md border border-gray-100 bg-white p-5 shadow-sm" open>
                            <summary class="flex cursor-pointer list-none items-start justify-between gap-4">
                                <div class="min-w-0">
                                    <p class="truncate font-semibold text-gray-800">{{ $method->name }}</p>
                                    <p class="mt-1 text-sm text-gray-500">{{ $method->code }} - {{ $method->is_active ? 'Aktif' : 'Nonaktif' }}</p>
                                </div>
                                <span class="text-xl text-gray-400 transition group-open:rotate-180">v</span>
                            </summary>

                            <div class="mt-5 grid gap-4 lg:grid-cols-[1fr_180px_110px_auto] lg:items-end">
                                <div>
                                    <label for="method-name-{{ $method->id }}" class="mb-1.5 block text-sm font-medium text-gray-700">Nama</label>
                                    <input id="method-name-{{ $method->id }}" name="methods[{{ $method->id }}][name]" type="text" value="{{ old("methods.{$method->id}.name", $method->name) }}" required
                                           class="w-full rounded-md border-gray-300 px-4 py-2.5 focus:border-orange-500 focus:ring-orange-500">
                                </div>

                                <div>
                                    <label for="method-code-{{ $method->id }}" class="mb-1.5 block text-sm font-medium text-gray-700">Kode</label>
                                    <input id="method-code-{{ $method->id }}" name="methods[{{ $method->id }}][code]" type="text" value="{{ old("methods.{$method->id}.code", $method->code) }}" required
                                           class="w-full rounded-md border-gray-300 px-4 py-2.5 focus:border-orange-500 focus:ring-orange-500">
                                </div>

                                <div>
                                    <label for="method-sequence-{{ $method->id }}" class="mb-1.5 block text-sm font-medium text-gray-700">Urutan</label>
                                    <input id="method-sequence-{{ $method->id }}" name="methods[{{ $method->id }}][sequence]" type="number" min="0" value="{{ old("methods.{$method->id}.sequence", $method->sequence) }}"
                                           class="w-full rounded-md border-gray-300 px-4 py-2.5 focus:border-orange-500 focus:ring-orange-500">
                                </div>

                                <div class="flex flex-wrap gap-3">
                                    <label class="inline-flex items-center gap-2 rounded-md border border-gray-200 px-3 py-2 text-sm font-medium text-gray-700">
                                        <input name="methods[{{ $method->id }}][is_cash]" type="checkbox" value="1" @checked($method->is_cash) class="rounded border-gray-300 text-orange-500 focus:ring-orange-500">
                                        Tunai
                                    </label>
                                    <label class="inline-flex items-center gap-2 rounded-md border border-gray-200 px-3 py-2 text-sm font-medium text-gray-700">
                                        <input name="methods[{{ $method->id }}][is_active]" type="checkbox" value="1" @checked($method->is_active) class="rounded border-gray-300 text-orange-500 focus:ring-orange-500">
                                        Aktif
                                    </label>
                                </div>
                            </div>
                        </details>
                    @endforeach
                </div>
            </section>

            <details class="group rounded-md bg-white shadow-sm" open>
                <summary class="flex cursor-pointer list-none items-center justify-between gap-3 p-5">
                    <h2 class="text-lg font-semibold text-gray-800">Tambah Metode Baru</h2>
                    <span class="text-xl text-gray-400 transition group-open:rotate-180">v</span>
                </summary>
                <div class="grid gap-4 px-5 pb-5 lg:grid-cols-[1fr_180px_110px_auto] lg:items-end">
                    <div>
                        <label for="new-method-name" class="mb-1.5 block text-sm font-medium text-gray-700">Nama</label>
                        <input id="new-method-name" name="new_method[name]" type="text" value="{{ old('new_method.name') }}"
                               class="w-full rounded-md border-gray-300 px-4 py-2.5 focus:border-orange-500 focus:ring-orange-500"
                               placeholder="Contoh: Debit BCA">
                    </div>
                    <div>
                        <label for="new-method-code" class="mb-1.5 block text-sm font-medium text-gray-700">Kode</label>
                        <input id="new-method-code" name="new_method[code]" type="text" value="{{ old('new_method.code') }}"
                               class="w-full rounded-md border-gray-300 px-4 py-2.5 focus:border-orange-500 focus:ring-orange-500"
                               placeholder="debit_bca">
                    </div>
                    <div>
                        <label for="new-method-sequence" class="mb-1.5 block text-sm font-medium text-gray-700">Urutan</label>
                        <input id="new-method-sequence" name="new_method[sequence]" type="number" min="0" value="{{ old('new_method.sequence', 0) }}"
                               class="w-full rounded-md border-gray-300 px-4 py-2.5 focus:border-orange-500 focus:ring-orange-500">
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <label class="inline-flex items-center gap-2 rounded-md border border-gray-200 px-3 py-2 text-sm font-medium text-gray-700">
                            <input name="new_method[is_cash]" type="checkbox" value="1" class="rounded border-gray-300 text-orange-500 focus:ring-orange-500">
                            Tunai
                        </label>
                        <label class="inline-flex items-center gap-2 rounded-md border border-gray-200 px-3 py-2 text-sm font-medium text-gray-700">
                            <input name="new_method[is_active]" type="checkbox" value="1" checked class="rounded border-gray-300 text-orange-500 focus:ring-orange-500">
                            Aktif
                        </label>
                    </div>
                </div>
            </details>

            <button type="submit" class="w-full rounded-md bg-orange-500 px-4 py-4 font-semibold text-white transition hover:bg-orange-600">
                Simpan Konfigurasi
            </button>
        </form>
    </div>
</x-kasir-layout>
