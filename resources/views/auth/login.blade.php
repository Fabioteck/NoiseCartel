@extends('layouts.public')

@section('content')
<div class="max-w-md mx-auto px-4 py-28">
    <div class="bg-zinc-950 border border-lime-400/30 rounded-none p-10 shadow-[0_0_30px_rgba(0,0,0,0.8)] space-y-8 relative overflow-hidden backdrop-blur">
        <div class="absolute top-0 right-0 w-32 h-32 bg-lime-400/5 blur-3xl pointer-events-none"></div>
        <div class="text-center space-y-3">
            <h1 class="text-3xl font-black text-white uppercase font-mono tracking-wider">Accesso Area Riservata</h1>
            <p class="text-xs font-mono text-lime-400 uppercase tracking-widest">// Credenziali di accesso al sistema NOISE CARTEL</p>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4 text-lime-400 font-mono text-sm" :status="session('status')" />

        @if ($errors->any())
            <div class="mb-4 p-3 bg-zinc-900 border border-lime-400/50 rounded-none text-lime-300 text-sm font-mono">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-6">
            @csrf

            <!-- Email Address -->
            <div>
                <label for="email" class="block font-mono text-xs text-zinc-300 uppercase tracking-wider mb-2">{{ __('Email') }}</label>
                <input id="email" class="block w-full bg-black border border-zinc-800 rounded-none text-white px-4 py-3 focus:border-lime-400 focus:ring-lime-400 font-mono text-sm shadow-sm" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block font-mono text-xs text-zinc-300 uppercase tracking-wider mb-2">{{ __('Password') }}</label>
                <input id="password" class="block w-full bg-black border border-zinc-800 rounded-none text-white px-4 py-3 focus:border-lime-400 focus:ring-lime-400 font-mono text-sm shadow-sm"
                                type="password"
                                name="password"
                                required autocomplete="current-password" />
            </div>

            <!-- Remember Me -->
            <div class="flex items-center justify-between pt-1">
                <label for="remember_me" class="inline-flex items-center">
                    <input id="remember_me" type="checkbox" class="rounded-none bg-black border-zinc-800 text-lime-500 shadow-sm focus:ring-lime-400" name="remember">
                    <span class="ms-2 font-mono text-xs text-zinc-400 uppercase tracking-wider">{{ __('Remember me') }}</span>
                </label>

                @if (Route::has('password.request'))
                    <a class="underline font-mono text-xs text-zinc-400 hover:text-lime-400 focus:outline-none uppercase tracking-wider" href="{{ route('password.request') }}">
                        {{ __('Forgot password?') }}
                    </a>
                @endif
            </div>

            <div class="pt-2">
                <button type="submit" class="w-full py-4 bg-lime-500 hover:bg-lime-400 text-black border border-lime-300 rounded-none font-mono text-xs uppercase tracking-widest transition ease-in-out duration-150 font-extrabold shadow-[0_0_20px_rgba(163,230,53,0.6)]">
                    {{ __('Log in') }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
