@extends('layouts.auth')

@section('title', 'Sign In - Visa Master Panel')

@section('content')
<style>
    .branded-bg {
        background-image: url('{{ asset('assets/media/images/2600x1600/1.png') }}');
        background-size: cover;
        background-position: top center;
    }
    .dark .branded-bg {
        background-image: url('{{ asset('assets/media/images/2600x1600/1-dark.png') }}');
    }
</style>

<div class="grid lg:grid-cols-2 grow min-h-screen">

    {{-- Left: Login Form --}}
    <div class="flex justify-center items-center p-8 lg:p-10 order-2 lg:order-1">
        <div class="kt-card max-w-[370px] w-full">
            <form class="kt-card-content flex flex-col gap-5 p-10" method="POST" action="{{ route('login') }}">
                @csrf

                {{-- Title --}}
                <div class="text-center mb-2.5">
                    <h3 class="text-lg font-medium text-mono leading-none mb-2.5">Sign In</h3>
                    <p class="text-sm text-secondary-foreground">Visa Master Control Panel</p>
                </div>

                {{-- Session Errors --}}
                @if ($errors->any())
                    <div class="kt-alert kt-alert-danger flex items-center gap-2">
                        <i class="ki-filled ki-information-2"></i>
                        <span class="text-sm">{{ $errors->first() }}</span>
                    </div>
                @endif

                {{-- Email --}}
                <div class="flex flex-col gap-1">
                    <label class="kt-form-label font-normal text-mono" for="email">Email</label>
                    <input
                        class="kt-input @error('email') border-destructive @enderror"
                        id="email"
                        name="email"
                        placeholder="admin@example.com"
                        type="email"
                        value="{{ old('email') }}"
                        autofocus
                        required
                    />
                </div>

                {{-- Password --}}
                <div class="flex flex-col gap-1">
                    <div class="flex items-center justify-between gap-1">
                        <label class="kt-form-label font-normal text-mono" for="password">Password</label>
                        @if (Route::has('password.request'))
                            <a class="text-sm kt-link shrink-0" href="{{ route('password.request') }}">Forgot Password?</a>
                        @endif
                    </div>
                    <div class="kt-input" data-kt-toggle-password="true">
                        <input
                            id="password"
                            name="password"
                            placeholder="Enter Password"
                            type="password"
                            required
                        />
                        <button class="kt-btn kt-btn-sm kt-btn-ghost kt-btn-icon bg-transparent! -me-1.5" data-kt-toggle-password-trigger="true" type="button">
                            <span class="kt-toggle-password-active:hidden">
                                <i class="ki-filled ki-eye text-muted-foreground"></i>
                            </span>
                            <span class="hidden kt-toggle-password-active:block">
                                <i class="ki-filled ki-eye-slash text-muted-foreground"></i>
                            </span>
                        </button>
                    </div>
                </div>

                {{-- Remember Me --}}
                <label class="kt-label">
                    <input class="kt-checkbox kt-checkbox-sm" name="remember" type="checkbox" value="1"/>
                    <span class="kt-checkbox-label">Remember me</span>
                </label>

                {{-- Submit --}}
                <button class="kt-btn kt-btn-primary flex justify-center grow" type="submit">
                    Sign In
                </button>

            </form>
        </div>
    </div>

    {{-- Right: Branded Image --}}
    <div class="lg:rounded-xl lg:border lg:border-border lg:m-5 order-1 lg:order-2 bg-top xl:bg-cover bg-no-repeat branded-bg">
        <div class="flex flex-col p-8 lg:p-16 gap-4">
            <a href="{{ url('/') }}">
                <img class="h-[28px] max-w-none" src="{{ asset('assets/media/app/mini-logo.svg') }}"/>
            </a>
            <div class="flex flex-col gap-3">
                <h3 class="text-2xl font-semibold text-mono">Master Control Panel</h3>
                <div class="text-base font-medium text-secondary-foreground">
                    Manage your white-label visa application<br/>
                    partners from a single, secure
                    <span class="text-mono font-semibold">centralized hub</span>.
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
