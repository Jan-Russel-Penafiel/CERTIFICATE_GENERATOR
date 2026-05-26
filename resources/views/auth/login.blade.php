<x-guest-layout>
    <div class="mb-5">
        <p class="eyebrow">Welcome back</p>
        <h1 class="mt-2 font-display text-2xl font-bold tracking-tight text-[#0B1F3A]">Sign in to Certify</h1>
        <p class="mt-1 text-sm text-[#1F2933]/65">Pick up where you left off.</p>
    </div>

    <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
        @csrf

        <div>
            <x-form-label for="email" value="Email address" />
            <x-text-input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="you@studio.com" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div>
            <div class="flex items-baseline justify-between">
                <x-form-label for="password" value="Password" />
                <a href="#" class="text-[11px] font-semibold text-[#8A6A13] hover:text-[#0B1F3A]">Forgot?</a>
            </div>
            <x-text-input id="password" name="password" type="password" placeholder="••••••••" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <label class="flex items-center gap-2.5 text-sm text-[#1F2933]/75">
            <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-[#E8E2D2] text-[#0B1F3A] focus:ring-[#D4AF37]">
            Keep me signed in
        </label>

        <button class="btn-primary w-full !py-3 !text-sm">
            Sign in
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
        </button>
    </form>

    <p class="mt-5 text-center text-sm text-[#1F2933]/70">
        New to Certify?
        <a href="{{ route('register') }}" class="font-semibold text-[#0B1F3A] underline decoration-[#D4AF37] decoration-2 underline-offset-4 hover:text-[#8A6A13]">Create an account</a>
    </p>
</x-guest-layout>
