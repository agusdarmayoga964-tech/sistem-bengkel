<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>

    <div class="max-w-2xl mx-auto bg-white rounded-xl shadow-sm p-6 md:p-8 text-center">
        <h2 class="text-2xl font-bold text-gray-900">Pendaftaran Berhasil!</h2>
        <p class="mt-2 text-gray-600">Tunjukkan kode ini ke petugas dan simpan untuk cek status:</p>

        <div class="mt-4 text-3xl font-mono font-bold tracking-wider text-indigo-600">
            {{ $booking->code }}
        </div>

        <div class="mt-6 flex flex-wrap justify-center gap-3">
            <a href="{{ route('status') }}"
                class="rounded-md bg-indigo-600 px-5 py-3 text-white font-medium hover:bg-indigo-700">
                Cek Status
            </a>
            <a href="{{ route('home') }}"
                class="rounded-md border border-gray-300 px-5 py-3 text-gray-700 font-medium hover:bg-gray-50">
                Kembali ke Beranda
            </a>
        </div>
    </div>
</x-layout>