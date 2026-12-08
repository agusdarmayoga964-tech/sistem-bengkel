<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    
    <div class="max-w-6xl mx-auto grid gap-6 lg:grid-cols-3">
        <aside class="lg:col-span-1 space-y-4">
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="font-semibold text-gray-900">Jam Operasional</h3>
                <ul class="mt-3 space-y-1 text-sm text-gray-600">
                    <li>Senin - Jumat: 08.00 - 17.00</li>
                    <li>Sabtu: 08.00 - 15.00</li>
                    <li>Minggu: Tutup</li>
                </ul>
            </div>

            <div class="bg-indigo-600 text-white rounded-xl shadow-sm p-6">
                <h3 class="font-semibold">Butuh bantuan?</h3>
                <p class="mt-1 text-sm text-indigo-100">Bingung cara daftar? Chat kami.</p>
                <a href="https://wa.me/6282145198749" target="_blank"
                class="mt-4 inline-block rounded-md bg-white px-4 py-2 text-sm font-semibold text-indigo-700 hover:bg-indigo-50">
                    Chat via WhatsApp
                </a>
            </div>

            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="font-semibold text-gray-900">Cara Daftar</h3>
                <ol class="mt-3 space-y-3 text-sm">
                    <li class="flex gap-3">
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-indigo-600 text-xs font-bold text-white">1</span>
                        <span class="text-gray-600">Isi data kendaraan & keluhan</span>
                    </li>
                    <li class="flex gap-3">
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-indigo-600 text-xs font-bold text-white">2</span>
                        <span class="text-gray-600">Simpan kode pendaftaran</span>
                    </li>
                    <li class="flex gap-3">
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-indigo-600 text-xs font-bold text-white">3</span>
                        <span class="text-gray-600">Pantau status lewat menu Cek Status</span>
                    </li>
                </ol>
            </div>
        </aside>

        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm p-6 md:p-8">
            <h2 class="text-2xl font-bold text-gray-900">Pendaftaran Service</h2>
            <p class="mt-1 text-sm text-gray-600">
                Isi data kendaraan dan keluhan Anda, lalu tunjukkan kode pendaftaran ke petugas.
            </p>

            @if ($errors->any())
                <div class="mt-4 rounded-md bg-red-50 border border-red-200 p-4 text-sm text-red-700">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('service.store') }}" class="mt-6 space-y-4">
                @csrf

                <div>
                    <label for="customer_name" class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                    <input type="text" name="customer_name" id="customer_name" value="{{ old('customer_name') }}" required
                        class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label for="phone" class="block text-sm font-medium text-gray-700">No. HP</label>
                    <input type="text" name="phone" id="phone" value="{{ old('phone') }}" required
                        class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="plate_number" class="block text-sm font-medium text-gray-700">Nomor Polisi</label>
                        <input type="text" name="plate_number" id="plate_number" value="{{ old('plate_number') }}" required
                            class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label for="vehicle_brand" class="block text-sm font-medium text-gray-700">Merek Kendaraan</label>
                        <input type="text" name="vehicle_brand" id="vehicle_brand" value="{{ old('vehicle_brand') }}" required
                            class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                </div>

                <div>
                    <label for="vehicle_model" class="block text-sm font-medium text-gray-700">Model (opsional)</label>
                    <input type="text" name="vehicle_model" id="vehicle_model" value="{{ old('vehicle_model') }}"
                        class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label for="complaint" class="block text-sm font-medium text-gray-700">Keluhan</label>
                    <textarea name="complaint" id="complaint" rows="4" required
                        class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 focus:border-indigo-500 focus:ring-indigo-500">{{ old('complaint') }}</textarea>
                </div>

                <button type="submit"
                    class="w-full rounded-md bg-indigo-600 px-5 py-3 text-white font-medium hover:bg-indigo-700">
                    Daftar Sekarang
                </button>
            </form>
        </div>
    </div>
</x-layout>