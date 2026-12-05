<footer class="bg-gray-900 text-gray-300">
    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="grid gap-8 md:grid-cols-4">

            {{-- 1. Brand --}}
            <div>
                <h3 class="text-lg font-bold text-white">BengkelKu</h3>
                <p class="mt-3 text-sm leading-relaxed text-gray-400">
                    BengkelKu adalah website operasional yang membantu proses bisnis di Bengkel antara customer dan juga pengelola bengkel
                </p>
            </div>

            <div>
                <h4 class="font-semibold text-white">Menu</h4>
                <ul class="mt-3 space-y-2 text-sm">
                    <li><a href="{{ route('home') }}" class="hover:text-white">Beranda</a></li>
                    <li><a href="{{ route('tentang') }}" class="hover:text-white">Tentang Kami</a></li>
                    <li><a href="{{ route('service') }}" class="hover:text-white">Service</a></li>
                    <li><a href="{{ route('status') }}" class="hover:text-white">Cek Status</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-white">Contact</a></li>
                </ul>
            </div>

            <div>
                <h4 class="font-semibold text-white">Kontak</h4>
                <ul class="mt-3 space-y-2 text-sm">
                    <li>Alamat: Jln. Raya Ababi, Desa Ababi, Kac. Abang, Kab.Karangasem, Bali 80811, Indonesia</li>
                    <li>No. HP / WhatsApp: 082145198749</li>
                    <li>Email: bengkelku27@gmail.com</li>
                </ul>
            </div>

            <div>
                <h4 class="font-semibold text-white">Jam Operasional</h4>
                <ul class="mt-3 space-y-2 text-sm">
                    <li>Senin - Jumat: 08.00 - 17.00</li>
                    <li>Sabtu: 08.00 - 15.00</li>
                    <li>Minggu: Tutup</li>
                </ul>
            </div>
        </div>

        <div class="mt-10 border-t border-gray-800 pt-6 text-center text-sm text-gray-500">
            &copy;  BengkelKu. Percayakan perawatan Kendaraan mu kepada Kami.
        </div>
    </div>
</footer>