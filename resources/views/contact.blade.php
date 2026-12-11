<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>

        <section class="rounded-2xl bg-gradient-to-br from-indigo-600 to-indigo-800 text-white p-8 md:p-10">
        <h2 class="text-3xl md:text-4xl font-bold">Hubungi Kami</h2>
        <p class="mt-2 text-indigo-100 max-w-3xl">
            <i>Penya pertanyaan atau mau melakukan service? Kami siap membantu.</i>
        </p>
    </section>

      <section class=" mt-10 rounded-2xl bg-gradient-to-br from-indigo-600 to-indigo-800 p-8 md:p-10">
        <div class="grid items-stretch gap-8 lg:grid-cols-2">
            <div class="text-white">
                <div class="mt-8 bg-white text-white rounded-xl shadow-sm p-6">
                    <h5 class="text-2xl font-bold text-gray-900">📍 Alamat</h5>
                    <p class="mt-1 text-sm text-gray-600">Jln. Raya Ababi, Desa Ababi, Kec. Abang, Kab. Karangasem, Bali 80811</p>
                </div>
                <div class="mt-8 bg-white text-white rounded-xl shadow-sm p-6">
                    <h5 class="text-2xl font-bold text-gray-900">📞 Telepon/WA</h5>
                    <p class="mt-5 text-sm text-gray-600">082145198749</p>
                </div>
                <div class="mt-8 bg-white text-white rounded-xl shadow-sm p-6">
                    <h5 class="text-2xl font-bold text-gray-900">✉️ Email</h5>
                    <p class="mt-5 text-sm text-gray-600">bengkelku27@gmail.com</p>
                </div>
                <div class="mt-8 bg-white text-white rounded-xl shadow-sm p-6">
                    <h5 class="text-2xl font-bold text-gray-900">🕛 Jam Operasional</h5>
                <ul class="mt-3 space-y-1 text-sm text-gray-600">
                    <li>Senin - Jumat: 08.00 - 17.00</li>
                    <li>Sabtu: 08.00 - 15.00</li>
                    <li>Minggu: Tutup</li>
                </ul>
                </div>
            </div>
            <div class="flex w-full flex-col">
                <iframe
                    title="Lokasi toko di Google Maps"
                    class="h-full min-h-[400px] w-full rounded-xl border-0"
                    loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3946.870771810717!2d115.60099877436875!3d-8.41435059162439!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd20716a596c9c5%3A0x5dda7789231f5752!2sWidana%20Motor!5e0!3m2!1sid!2sid!4v1796964965203!5m2!1sid!2sid ">
                </iframe>
                <div class="text-center" style="margin-top: 20px;">
                    <a href="https://maps.app.goo.gl/hufxHJEv3P9ZuH7A9" target="_blank" rel="noopener noreferrer"
                        class="inline-block rounded-md bg-white px-6 py-3 font-semibold text-indigo-700 shadow hover:bg-indigo-50">
                        Buka Rute di Google Maps
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="mt-12 rounded-2xl bg-gray-900 text-white p-8 md:p-12 text-center">
        <h3 class="text-2xl md:text-3xl font-bold">Butuh bantuan cepat?</h3>
        <p class="mt-2 text-gray-300">Chat kami sekarang!!</p>
            <a href="https://wa.me/6282145198749" target="_blank"
                class="mt-6 inline-block rounded-md bg-indigo-600 px-6 py-3 font-semibold hover:bg-indigo-700">
                Chat via WhatsApp
            </a>
    </section>
</x-layout>