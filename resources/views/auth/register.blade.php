<x-guest-layout>
    <h2 class="text-2xl font-bold text-gray-800 mb-1">Create Account</h2>
    <p class="text-sm text-gray-400 mb-6">Join the Virtual ICU platform</p>
    <form method="POST" action="{{ route('register') }}">
        @csrf
        <div class="mb-4">
            <x-input-label for="name" value="Full Name" class="!text-sm !font-medium !text-gray-600 mb-1.5" />
            <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus class="input-field" placeholder="John Doe">
            <x-input-error :messages="$errors->get('name')" class="mt-1" />
        </div>
        <div class="mb-4">
            <x-input-label for="email" value="Email Address" class="!text-sm !font-medium !text-gray-600 mb-1.5" />
            <input id="email" name="email" type="email" value="{{ old('email') }}" required class="input-field" placeholder="you@example.com">
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>
        <div class="mb-4">
            <x-input-label for="phone" value="Phone (Optional)" class="!text-sm !font-medium !text-gray-600 mb-1.5" />
            <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" class="input-field" placeholder="+1-555-0100">
        </div>
        <div class="mb-4">
            <x-input-label for="role" value="I am a" class="!text-sm !font-medium !text-gray-600 mb-1.5" />
            <select id="role" name="role" required class="input-field">
                <option value="family" {{ old('role')=='family'?'selected':'' }}>Family Member</option>
                <option value="doctor" {{ old('role')=='doctor'?'selected':'' }}>Doctor</option>
            </select>
            <x-input-error :messages="$errors->get('role')" class="mt-1" />
        </div>
        <div class="mb-4">
            <x-input-label for="password" value="Password" class="!text-sm !font-medium !text-gray-600 mb-1.5" />
            <input id="password" name="password" type="password" required class="input-field" placeholder="••••••••">
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>
        <div class="mb-6">
            <x-input-label for="password_confirmation" value="Confirm Password" class="!text-sm !font-medium !text-gray-600 mb-1.5" />
            <input id="password_confirmation" name="password_confirmation" type="password" required class="input-field" placeholder="••••••••">
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
        </div>
        <button type="submit" class="btn-primary w-full justify-center">Create Account</button>
    </form>
    <p class="text-center text-sm text-gray-400 mt-6">Already have an account? <a href="{{ route('login') }}" class="text-blue-600 font-semibold hover:text-blue-700">Sign In</a></p>
</x-guest-layout>
