@extends('layouts.app')

@section('title', 'Admin login')

@section('robots', 'noindex, nofollow, noarchive')

@section('content')
    <main class="flex min-h-screen flex-col items-center justify-center bg-stone-50 px-4 py-8 text-sm text-stone-900">
        <div class="w-full max-w-sm rounded-xl border border-stone-200 bg-white p-6 sm:p-8">
            <img src="{{ asset('assets/logo/logo.png') }}" alt="Hair by Sharon" class="mx-auto h-14 w-auto">

            <h1 class="mt-5 text-center text-2xl font-bold tracking-tight">Welcome back</h1>
            <p class="mt-1 text-center text-stone-500">Sign in to manage your store.</p>

            <div id="login-error" role="alert" aria-live="polite" hidden
                class="mt-5 flex items-start gap-3 rounded-lg bg-red-50 px-4 py-3 text-red-700">
                <x-lucide-circle-alert class="mt-0.5 size-5 shrink-0" aria-hidden="true" />
                <span id="error-message"></span>
            </div>

            <form id="login-form" method="POST" action="{{ route('admin.login.submit') }}" class="mt-6 space-y-4">
                @csrf

                <div>
                    <label for="email" class="mb-1.5 block font-medium">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="username"
                        required @if (!old('email')) autofocus @endif
                        class="block h-11 w-full rounded-lg border border-stone-200 bg-white px-4 text-base transition duration-200 hover:border-stone-300 focus:border-[#4a1834] focus:outline-none focus:ring-4 focus:ring-[#4a1834]/10">
                </div>

                <div>
                    <label for="password" class="mb-1.5 block font-medium">Password</label>
                    <div class="relative">
                        <input id="password" type="password" name="password" autocomplete="current-password" required
                            @if (old('email')) autofocus @endif
                            class="block h-11 w-full rounded-lg border border-stone-200 bg-white pl-4 pr-14 text-base transition duration-200 hover:border-stone-300 focus:border-[#4a1834] focus:outline-none focus:ring-4 focus:ring-[#4a1834]/10">

                        <button type="button" id="toggle-password" aria-label="Show password" aria-controls="password"
                            class="absolute inset-y-0 right-0 cursor-pointer rounded-r-lg px-4 text-stone-400 transition hover:text-[#4a1834] focus-visible:outline-2 focus-visible:outline-[#4a1834]">
                            <x-lucide-eye id="icon-show" class="size-5" aria-hidden="true" />
                            <x-lucide-eye-off id="icon-hide" class="hidden size-5" aria-hidden="true" />
                        </button>
                    </div>
                </div>

                <label class="flex w-fit cursor-pointer items-center gap-3 text-stone-600">
                    <input type="checkbox" name="remember" value="1" @checked(old('remember'))
                        class="size-4 accent-[#4a1834]">
                    Keep me signed in
                </label>

                <button type="submit" id="submit"
                    class="flex h-11 w-full cursor-pointer items-center justify-center gap-2 rounded-lg bg-[#4a1834] font-semibold text-white transition duration-200 hover:bg-[#35101f] disabled:cursor-wait disabled:opacity-60 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#4a1834] active:scale-[0.99]">

                    <svg id="loader" class="hidden size-5 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 24 24" aria-hidden="true">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                            stroke-width="4" />
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" />
                    </svg>

                    <span id="submit-text">Sign in</span>
                </button>
            </form>
        </div>
    </main>
@endsection

@push('scripts')
    <script>
        const form = document.getElementById('login-form');
        const submit = document.getElementById('submit');
        const submitText = document.getElementById('submit-text');
        const loader = document.getElementById('loader');
        const password = document.getElementById('password');
        const toggle = document.getElementById('toggle-password');
        const errorBox = document.getElementById('login-error');
        const errorMessage = document.getElementById('error-message');

        const setLoading = (loading) => {
            submit.disabled = loading;
            loader.classList.toggle('hidden', !loading);
            submitText.textContent = loading ? 'Signing in...' : 'Sign in';
        };

        const showError = (message) => {
            errorMessage.textContent = message;
            errorBox.hidden = false;
        };

        const hideError = () => {
            errorBox.hidden = true;
            errorMessage.textContent = '';
        };

        toggle.addEventListener('click', () => {
            const hidden = password.type === 'password';

            password.type = hidden ? 'text' : 'password';
            toggle.setAttribute('aria-label', hidden ? 'Hide password' : 'Show password');

            document.getElementById('icon-show').classList.toggle('hidden', hidden);
            document.getElementById('icon-hide').classList.toggle('hidden', !hidden);
        });

        form.addEventListener('submit', async (event) => {
            event.preventDefault();

            if (submit.disabled) return;

            hideError();
            setLoading(true);

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    credentials: 'same-origin',
                    body: new FormData(form)
                });

                const data = await response.json();

                if (!response.ok) {
                    const validationError = data.errors ?
                        Object.values(data.errors).flat()[0] :
                        null;

                    throw new Error(
                        validationError || data.message || 'Unable to sign in. Please try again.'
                    );
                }

                if (!data.redirect) {
                    throw new Error('Login succeeded, but no redirect URL was provided.');
                }

                window.location.assign(data.redirect);

            } catch (error) {
                showError(error.message || 'Something went wrong. Please try again.');
                setLoading(false);
            }
        });

        window.addEventListener('pageshow', () => {
            setLoading(false);
        });
    </script>
@endpush
