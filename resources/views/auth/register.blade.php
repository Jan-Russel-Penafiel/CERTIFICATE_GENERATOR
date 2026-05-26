<x-guest-layout>
    <div class="mb-5">
        <p class="eyebrow">Get started</p>
        <h1 class="mt-2 font-display text-2xl font-bold tracking-tight text-[#0B1F3A]">Create your account</h1>
        <p class="mt-1 text-sm text-[#1F2933]/65">Save, edit, and reprint beautiful certificates.</p>
    </div>

    <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
        @csrf

        <div>
            <x-form-label for="name" value="Full name" />
            <x-text-input id="name" name="name" value="{{ old('name') }}" placeholder="Jane Anderson" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" />
        </div>

        <div>
            <x-form-label for="email" value="Email address" />
            <x-text-input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="you@studio.com" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <x-form-label for="password" value="Password" />
                <x-text-input id="password" name="password" type="password" placeholder="••••••••" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password')" />
            </div>

            <div>
                <x-form-label for="password_confirmation" value="Confirm" />
                <x-text-input id="password_confirmation" name="password_confirmation" type="password" placeholder="••••••••" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password_confirmation')" />
            </div>
        </div>

        <button class="btn-primary w-full !py-3 !text-sm">
            Create account
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
        </button>
    </form>

    <p class="mt-5 text-center text-sm text-[#1F2933]/70">
        Already registered?
        <a href="{{ route('login') }}" class="font-semibold text-[#0B1F3A] underline decoration-[#D4AF37] decoration-2 underline-offset-4 hover:text-[#8A6A13]">Sign in</a>
    </p>
</x-guest-layout>
