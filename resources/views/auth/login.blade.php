<x-guest-layout>
    <x-slot:title>Login</x-slot:title>

    @if ($errors->any())
        <div>
            @foreach ($errors->all() as $error)
                <p>
                    {{ $error }}
                </p>
            @endforeach
        </div>  
    @endif

    <form method="POST" action="{{ route('login') }}" class="max-w-md mx-auto space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required
                class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            @error('email')<span class="text-sm text-red-600">{{ $message }}</span>@enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
            <input id="password" type="password" name="password" required
                class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            @error('password')<span class="text-sm text-red-600">{{ $message }}</span>@enderror
        </div>

        <label class="inline-flex items-center gap-2 text-sm text-gray-700">
            <input type="checkbox" name="remember" class="rounded border-gray-300">
            <span>Ingat saya</span>
        </label>

        <button type="submit"
            class="w-full rounded-md bg-indigo-600 px-4 py-2 text-white font-medium hover:bg-indigo-700">
            Login
        </button>
    </form>
</x-guest-layout>