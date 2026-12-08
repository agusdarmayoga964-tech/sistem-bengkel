<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>

    <section class="rounded-2xl bg-gradient-to-br from-indigo-600 to-indigo-800 text-white p-8 md:p-14">
        <h2 class="text-3xl md:text-4xl font-bold"> Tentang BengkelKu</h2>
        <p class="mt-3 text-indigo-100 max-w-3xl">
            Percayakan Perawatan Kendaraan mu pada kami
        </p>
        <p class="mt-10">
            BengkelKu adalah bengkel yang berkomitmen merawat kendaraanmu dengan sepenuh hati. Dengan mekanik berpengalaman, suku cadang andal, dan harga transparan, kami hadir agar setiap perjalananmu aman, nyaman, dan bebas khawatir.
        </p>
    </section>

    <section class="mt-12 grid gap-6 md:grid-cols-2">
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h3 class="text-2xl md:text-3xl font-bold text-gray-900">Visi</h3>
            <p class="mt-3 text-black max-w-3xl">Menjadi bengkel kepercayaan masyarakat yang mengutamakan kualitas, kejujuran, dan kenyamanan dalam merawat kendaraan</p>
        </div>
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h3 class="text-2xl md:text-3xl font-bold text-gray-900">Misi</h3>
            <ol class="mt-5 list-decimal ml-5">
                <li class="mt-3 text-black max-w-3xl">Memberikan layanan servis dan perbaikan yang cepat, tepat, dan berkualitas.</li>
                <li class="mt-3 text-black max-w-3xl">Menjaga kejujuran dengan harga transparan dan penjelasan yang jelas kepada pelanggan.</li>
                <li class="mt-3 text-black max-w-3xl">Menggunakan suku cadang dan peralatan yang andal serta bergaransi.</li>
                <li class="mt-3 text-black max-w-3xl">Mengembangkan keterampilan mekanik secara berkelanjutan agar mengikuti perkembangan teknologi kendaraan.</li>
                <li class="mt-3 text-black max-w-3xl">Membangun hubungan jangka panjang dengan pelanggan melalui pelayanan yang ramah dan responsif.</li>
            </ol>
        </div>
    </section>

    <h3 class="mt-20 text-2xl md:text-4xl font-bold text-center"> Kenapa Kami</h3>
    <section class="mt-8 grid grid-cols-2 gap-4 md:grid-cols-4">
        <div class="bg-indigo-500 rounded-lg shadow-sm p-5 text-center">
            <p class="text-xl font-semibold text-white"> Mekanik Berpengalaman </p>
            <p class="mt-3 text-gray-300 max-w-2xl"> Ditangani teknisi terlatih yang paham berbagai jenis kendaraan</p>
        </div>

        <div class="bg-indigo-500 rounded-lg shadow-sm p-5 text-center">
            <p class="text-xl font-semibold text-white"> Harga Terjangkau </p>
            <p class="mt-3 text-gray-300 max-w-2xl"> Rincian biaya yang jelas di awal, tanpa tersembunyi dan tentunya ramah di kantong</p>
        </div>

        <div class="bg-indigo-500 rounded-lg shadow-sm p-5 text-center">
            <p class="text-xl font-semibold text-white"> Bergaransi </p>
            <p class="mt-3 text-gray-300 max-w-2xl"> Suku cadang dan hasil servis dilindungi garansi</p>
        </div>

        <div class="bg-indigo-500 rounded-lg shadow-sm p-5 text-center">
            <p class="text-xl font-semibold text-white"> Pengerjaan Tepat Waktu </p>
            <p class="mt-3 text-gray-300 max-w-2xl"> Estimasi waktu pengerjaan jelas hingga kendaraan siap sesuai jadwal</p>
        </div>
    </section>

    <section class="mt-12 rounded-2xl bg-gray-900 text-white p-8 md:p-12 text-center">
        <h3 class="text-2xl md:text-3xl font-bold">Sudah kenal kami? Percayakan kendaraanmu pada kami</h3>
        <p class="mt-2 text-gray-300">Daftar sekarang, tanpa perlu antre lama.</p>
        <a href="{{ route('service') }}"
           class="mt-6 inline-block rounded-md bg-indigo-600 px-6 py-3 font-semibold hover:bg-indigo-700">
            Daftar Service Sekarang
        </a>
    </section>
</x-layout>