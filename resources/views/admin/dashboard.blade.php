<x-admin-layout>
    <x-slot:title>{{ $title }}</x-slot:title>

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Ringkasan Booking</h1>
        <p class="text-sm text-gray-500">Selamat datang, {{ auth()->user()?->name }}.</p>
    </div>

    @php
        $statuses = [
            'baru'       => ['Baru', 'bg-blue-100 text-blue-700'],
            'antri'      => ['Antri', 'bg-amber-100 text-amber-700'],
            'dikerjakan' => ['Dikerjakan', 'bg-indigo-100 text-indigo-700'],
            'selesai'    => ['Selesai', 'bg-green-100 text-green-700'],
            'batal'      => ['Batal', 'bg-red-100 text-red-700'],
        ];
    @endphp

    <div class="grid grid-cols-2 gap-4 md:grid-cols-5">
        @foreach ($statuses as $key => [$label, $badge])
            <div class="rounded-xl bg-white p-5 shadow-sm">
                <span class="inline-block rounded-full px-2 py-1 text-xs font-semibold {{ $badge }}">{{ $label }}</span>
                <p class="mt-3 text-3xl font-bold text-gray-900">{{ $stats[$key] ?? 0 }}</p>
            </div>
        @endforeach
    </div>
</x-admin-layout>