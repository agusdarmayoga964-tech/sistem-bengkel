<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>

    <section class="rounded-2xl bg-gradient-to-br from-indigo-600 to-indigo-800 text-white p-8 md:p-14">
        <h2 class="text-3xl md:text-4xl font-bold">Pantau Progres Kendaraan Mu Sekarang</h2>
        <p class="mt-2 text-indigo-100 max-w-3xl">
            Masukkan kode booking dan nomor HP untuk melihat status pengerjaan terkini.

        </p>
    </section>
    <section class=" mt-10 rounded-2xl bg-gradient-to-br from-indigo-600 to-indigo-800 p-8 md:p-10">
        <div class="grid items-center gap-8 lg:grid-cols-2">
            <div class="text-white">
                <h2 class="text-2xl md:text-3xl font-bold">Cek Sekarang</h2>
                <p class="mt-3 text-indigo-100">
                    Masukkan kode booking dan nomor HP yang kamu daftarkan untuk melihat progres terkini.
                    Tanpa perlu login.
                </p>
                <ul class="mt-5 space-y-2 text-sm text-indigo-100">
                    <li>• Tanpa login — cukup kode booking + No. HP</li>
                    <li>• Status diperbarui langsung oleh bengkel</li>
                    <li>• Tahu kapan kendaraan siap diambil</li>
                </ul>
                <div class="mt-8 bg-white text-white rounded-xl shadow-sm p-6">
                    <h3 class="text-2xl font-bold text-gray-900">Butuh bantuan?</h3>
                    <p class="mt-1 text-sm text-gray-600">Bingung cara Cek nya? Chat kami.</p>
                    <a href="https://wa.me/6282145198749" target="_blank"
                    class="mt-4 inline-block rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                        Chat via WhatsApp
                    </a>
                </div>
            </div>
            <div class="max-w-2xl mx-auto">
                @isset($booking)
                    @php
                        $labels = [
                            'baru'       => 'Pendaftaran Diterima',
                            'antri'      => 'Menunggu Antrian',
                            'dikerjakan' => 'Sedang Dikerjakan',
                            'selesai'    => 'Selesai',
                        ];
                        $order = array_keys($labels);
                        $currentIndex = array_search($booking->status, $order, true);
                        $isCancelled = $booking->status === 'batal';
                    @endphp

                    <div class="bg-white rounded-xl shadow-sm p-6 md:p-8">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <p class="text-sm text-gray-500">Kode Booking</p>
                                <p class="font-mono text-xl font-bold text-indigo-600">{{ $booking->code }}</p>
                            </div>
                            <span class="rounded-full px-3 py-1 text-xs font-semibold
                                {{ $isCancelled ? 'bg-red-100 text-red-700' : 'bg-indigo-100 text-indigo-700' }}">
                                {{ ucfirst($booking->status) }}
                            </span>
                        </div>

                        <dl class="mt-6 grid gap-3 sm:grid-cols-2 text-sm">
                            <div><dt class="text-gray-500">Nama</dt><dd class="font-medium text-gray-900">{{ $booking->customer_name }}</dd></div>
                            <div><dt class="text-gray-500">No. HP</dt><dd class="font-medium text-gray-900">{{ $booking->phone }}</dd></div>
                            <div><dt class="text-gray-500">Nomor Polisi</dt><dd class="font-medium text-gray-900">{{ $booking->plate_number }}</dd></div>
                            <div><dt class="text-gray-500">Kendaraan</dt><dd class="font-medium text-gray-900">{{ $booking->vehicle_brand }} {{ $booking->vehicle_model }}</dd></div>
                            <div class="sm:col-span-2"><dt class="text-gray-500">Keluhan</dt><dd class="text-gray-900">{{ $booking->complaint }}</dd></div>
                        </dl>

                        @unless ($isCancelled)
                            <div class="mt-8">
                                <p class="text-sm font-semibold text-gray-700">Progres Pengerjaan</p>
                                <ol class="mt-4 space-y-4">
                                    @foreach ($labels as $key => $label)
                                        @php
                                            $stepIndex = array_search($key, $order, true);
                                            $done = $currentIndex !== false && $stepIndex <= $currentIndex;
                                        @endphp
                                        <li class="flex items-center gap-3">
                                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full text-xs font-bold
                                                {{ $done ? 'bg-indigo-600 text-white' : 'bg-gray-200 text-gray-500' }}">
                                                {{ $done ? '✓' : $loop->iteration }}
                                            </span>
                                            <span class="{{ $done ? 'font-medium text-gray-900' : 'text-gray-500' }}">{{ $label }}</span>
                                        </li>
                                    @endforeach
                                </ol>
                            </div>
                        @else
                            <div class="mt-8 rounded-md bg-red-50 border border-red-200 p-4 text-sm text-red-700">
                                Booking ini telah dibatalkan.
                            </div>
                        @endunless

                        @if ($booking->notes)
                            <div class="mt-6 rounded-md bg-gray-50 p-4 text-sm">
                                <p class="font-semibold text-gray-700">Catatan Bengkel</p>
                                <p class="mt-1 text-gray-600">{{ $booking->notes }}</p>
                            </div>
                        @endif

                        <a href="{{ route('status') }}" class="mt-6 inline-block text-sm font-medium text-indigo-600 hover:text-indigo-800">
                            ← Cek kode lain
                        </a>
                    </div>
                @else
                    <div class="bg-white rounded-xl shadow-sm p-6 md:p-8">
                        <h2 class="text-2xl font-bold text-gray-900">Cek Status Service</h2>
                        <p class="mt-1 text-sm text-gray-600">Masukkan kode booking dan nomor HP yang kamu daftarkan.</p>

                        @if($errors->any())
                            <div class="mt-4 rounded-md bg-red-50 border border-red-200 p-4 text-sm text-red-700">
                                <ul class="list-disc list-inside space-y-1">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('status.check') }}" class="mt-6 space-y-4">
                            @csrf
                            <div>
                                <label for="code" class="block text-sm font-medium text-gray-700">Kode Booking</label>
                                <input type="text" name="code" id="code" value="{{ old('code') }}" required
                                    placeholder="SVC-251205-ABCD"
                                    class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 uppercase focus:border-indigo-500 focus:ring-indigo-500">
                            </div>
                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700">No. HP</label>
                                <input type="text" name="phone" id="phone" value="{{ old('phone') }}" required
                                    class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 focus:border-indigo-500 focus:ring-indigo-500">
                            </div>
                            <button type="submit"
                                class="w-full rounded-md bg-indigo-600 px-5 py-3 text-white font-medium hover:bg-indigo-700">
                                Cek Status
                            </button>
                        </form>
                    </div>
                @endisset
            </div>
        </div>
    </section>
</x-layout>