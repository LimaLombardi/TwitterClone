<x-guest-layout>
    <div class="mb-4 text-sm text-[#657786]">
        {{ __('Obrigado por se cadastrar. Confirme seu e-mail para comecar a usar sua conta.') }}
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 text-sm font-medium text-green-600">
            {{ __('Enviamos um novo link de verificacao para seu e-mail.') }}
        </div>
    @endif

    <div class="mt-4 flex items-center justify-between">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <div>
                <x-primary-button>
                    {{ __('Reenviar e-mail de verificacao') }}
                </x-primary-button>
            </div>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="rounded-md text-sm text-[#657786] underline hover:text-[#14171a] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#1da1f2]">
                {{ __('Sair') }}
            </button>
        </form>
    </div>
</x-guest-layout>
