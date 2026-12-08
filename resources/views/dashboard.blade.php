<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    
    <section class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-indigo-600 to-indigo-800 text-white p-8 md:p-14">
        <div class="max-w-2xl">
            <span class="inline-block rounded-full bg-white/15 px-10 py-5 text-2xl font-bold tracking-wide">
                BengkelKu
            </span>
            <h2 class="mt-4 text-3xl md:text-5xl font-bold leading-tight" >
                Pusat Pelayanan Service Kendaraan Bermotor Terpercaya Di Karngasem
            </h2>
            <p class="mt-4 text-indigo-100 max-w-xl">
                Datang, isi data & keluhan, lalu pantau status pengerjaan kendaraan anda kapan saja. Cepat, Mudah, dan Terpercaya.
            </p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('service') }}"
                    class="rounded-md bg-white px-6 py-3 font-semibold text-indigo-700 hover:bg-indigo-50">
                    Daftar Service
                </a>
                <a href="{{ route('status') }}"
                   class="rounded-md border border-white/40 px-6 py-3 font-semibold text-white hover:bg-white/10">
                    Cek Status
                </a>
            </div>
        </div>
    </section>

    <section class="mt-8 grid grid-cols-2 gap-4 md:grid-cols-4">
        <div class="bg-white rounded-lg shadow-sm p-5 text-center">
            <p class="text-sm font-semibold text-gray-900"> Jam Operasional </p>
            <p class="mt-1 text-xs text-gray-600"> Senin-Jumat, 08.00-17.00</p>
        </div>
        <div class="bg-white rounded-lg shadow-sm p-5 text-center">
            <p class="text-sm font-semibold text-gray-900"> Mekanik </p>
            <p class="mt-1 text-xs text-gray-600"> Berpengalamam & Kompeten</p>
        </div>
        <div class="bg-white rounded-lg shadow-sm p-5 text-center">
            <p class="text-sm font-semibold text-gray-900"> Garansi </p>
            <p class="mt-1 text-xs text-gray-600"> Pengerjaan Bergaransi</p>
        </div>
        <div class="bg-white rounded-lg shadow-sm p-5 text-center">
            <p class="text-sm font-semibold text-gray-900"> Harga</p>
            <p class="mt-1 text-xs text-gray-600"> Tentunya Terjangkau</p>
        </div>
    </section>

    <section class="mt-12  bg-white p-8 md:p-10">
        <div class="text-center">
            <h3 class="text-2xl md:text-3xl font-bold text-gray-900"> Layanan Kami</h3>
            <p class="mt-2" text-gray-600>Kami hadir sebagai solusi perawatan dan perbaikan untuk kendaraan anda</p>
        </div>
        <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h4 class="font-semibold text-gray-900"> Service Rutin</h4>
                <p class="mt-2 text-sm text-gray-600">Perawatan berkala agar kendaraan anda selalu dalam kondisi prima</p>
            </div>
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h4 class="font-semibold text-gray-900"> Ganti Oli</h4>
                <p class="mt-2 text-sm text-gray-600">Oli berkualitas dan pengerjaan yang cepat</p>
            </div>
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h4 class="font-semibold text-gray-900"> Tune Up</h4>
                <p class="mt-2 text-sm text-gray-600">Optimalkan performa mesin kendaraan Anda</p>
            </div>
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h4 class="font-semibold text-gray-900"> Perbaikan Mesin</h4>
                <p class="mt-2 text-sm text-gray-600">Diagnosa dan perbaikan oleh mekanik ahli</p>
            </div>
        </div>
    </section>

    <section class="mt-12">
        <h3 class="text-2xl font-bold text-center text-gray-900"> Cara Daftar Service</h3>
        <div class="mt-8 grid gap-6 md:grid-cols-3">
            <div class="text-center bg-white rounded-lg shadow-sm p-6">
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-indigo-600 text-lg font-bold text-white">
                    1
                </div>
                <h4 class="mt-4 font-semibold text-gray-900"> Selamat Datang & Isi Data</h4>
                <p class="mt-1 text-sm text-gray-600"> Bawa kendaraananda & isi form pendaftaran di bengkel</p>
            </div>
            <div class="text-center bg-white rounded-lg shadow-sm p-6">
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-indigo-600 text-lg font-bold text-white">
                    2
                </div>
                <h4 class="mt-4 font-semibold text-gray-900"> Dapat Kode</h4>
                <p class="mt-1 text-sm text-gray-600">Simpan kode pendaftaran dari petugas</p>
            </div>
            <div class="text-center bg-white rounded-lg shadow-sm p-6">
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-indigo-600 text-lg font-bold text-white">
                    3
                </div>
                <h4 class="mt-4 font-semibold text-gray-900">Cek Status</h4>
                <p class="mt-1 text-sm text-gray-600">Pantau progres lewat menu Cek Status</p>
            </div>
        </div>
    </section>

    <section class="mt-12 rounded-2xl bg-gray-900 text-white p-8 md:p-12 text-center">
        <h3 class="text-2xl md:text-3xl font-bold">Siap service kendaraan Anda?</h3>
        <p class="mt-2 text-gray-300">Daftar sekarang, tanpa perlu antre lama.</p>
        <a href="{{ route('service') }}"
           class="mt-6 inline-block rounded-md bg-indigo-600 px-6 py-3 font-semibold hover:bg-indigo-700">
            Daftar Service Sekarang
        </a>
    </section>
</x-layout>