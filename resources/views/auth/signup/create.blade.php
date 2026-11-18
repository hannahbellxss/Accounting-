<x-layouts.auth>
    <x-slot name="title">{{ trans('auth.create_account') }}</x-slot>

    <x-slot name="content">
        <div>
            <img src="{{ asset('public/img/app-logo-rect.svg') }}" class="h-16" alt="Libre Accounting" />
            <h1 class="text-lg my-3">{{ trans('auth.create_account') }}</h1>
            <p class="text-sm">{{ trans('auth.signup_approval') }}</p>
        </div>

        <form method="POST" action="{{ route('signup.store') }}" class="grid gap-4">
            @csrf

            @foreach ([
                'name' => ['text', 'general.name', 'name'],
                'email' => ['email', 'general.email', 'email'],
                'password' => ['password', 'auth.password.pass', 'new-password'],
                'password_confirmation' => ['password', 'auth.password.pass_confirm', 'new-password'],
            ] as $name => [$type, $label, $autocomplete])
                <div>
                    <label for="{{ $name }}" class="block text-sm mb-1">{{ trans($label) }}</label>
                    <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}"
                        autocomplete="{{ $autocomplete }}" required
                        @if ($type === 'password') minlength="8" maxlength="72"
                        @else maxlength="255" value="{{ old($name) }}" @endif
                        @error($name) aria-invalid="true" aria-describedby="{{ $name }}-error" @enderror
                        class="w-full rounded-lg border border-gray-300 px-3 py-2"
                    />
                    @error($name)
                        <p id="{{ $name }}-error" class="text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            @endforeach

            <button type="submit" class="bg-green hover:bg-green-700 text-white px-6 py-1.5 rounded-lg">
                {{ trans('auth.create_account') }}
            </button>
        </form>

        <a href="{{ route('login') }}" class="text-sm underline">{{ trans('auth.back_to_login') }}</a>
    </x-slot>
</x-layouts.auth>
