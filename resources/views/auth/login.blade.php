<x-guest-layout>
    <h2 class="text-2xl font-bold text-gray-800 mb-1">Welcome back</h2>
    <p class="text-sm text-gray-400 mb-6">Sign in to your account</p>
    <x-auth-session-status class="mb-4" :status="session('status')" />
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="mb-4">
            <x-input-label for="email" value="Email Address" class="!text-sm !font-medium !text-gray-600 mb-1.5" />
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="input-field" placeholder="you@example.com">
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>
        <div class="mb-4">
            <x-input-label for="password" value="Password" class="!text-sm !font-medium !text-gray-600 mb-1.5" />
            <input id="password" name="password" type="password" required autocomplete="current-password" class="input-field" placeholder="••••••••">
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>
        <div class="flex items-center justify-between mb-6">
            <label class="flex items-center gap-2"><input type="checkbox" name="remember" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500"><span class="text-sm text-gray-500">Remember me</span></label>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-sm text-blue-600 hover:text-blue-700 font-medium">Forgot password?</a>
            @endif
        </div>
        <button type="submit" class="btn-primary w-full justify-center">Sign In</button>
    </form>
    <p class="text-center text-sm text-gray-400 mt-6">Don't have an account? <a href="{{ route('register') }}" class="text-blue-600 font-semibold hover:text-blue-700">Register</a></p>
</x-guest-layout>
