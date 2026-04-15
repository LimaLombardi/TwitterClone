<x-app-layout>
    <div class="mx-auto max-w-3xl p-4 sm:p-6 lg:p-8">
        <form method="POST" action="{{ route('chirps.store') }}" class="tw-feed p-4 sm:p-5">
            @csrf
            <textarea
                name="message"
                placeholder="{{ __('O que você está pensando?') }}"
                class="block w-full rounded-2xl border-[#ccd6dd] bg-white shadow-sm focus:border-[#1da1f2] focus:ring-[#1da1f2]"
            >{{ old('message') }}</textarea>
            <x-input-error :messages="$errors->get('message')" class="mt-2" />
            <x-primary-button class="mt-4">{{ __('Publicar') }}</x-primary-button>
        </form>

        <div class="tw-feed mt-6 divide-y divide-[#e1e8ed] overflow-hidden">
            @foreach ($chirps as $chirp)
                <div class="flex space-x-2 p-6">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-[#1da1f2]" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M23.95 4.57a10 10 0 0 1-2.83.77 4.93 4.93 0 0 0 2.16-2.72 9.85 9.85 0 0 1-3.13 1.2 4.92 4.92 0 0 0-8.5 3.36c0 .39.04.77.13 1.14A13.94 13.94 0 0 1 1.67 3.15a4.91 4.91 0 0 0 1.52 6.56 4.86 4.86 0 0 1-2.23-.62v.06a4.92 4.92 0 0 0 3.95 4.82 4.9 4.9 0 0 1-2.22.08 4.92 4.92 0 0 0 4.6 3.42 9.87 9.87 0 0 1-6.1 2.1c-.4 0-.79-.02-1.18-.07a13.93 13.93 0 0 0 7.55 2.21c9.05 0 14-7.5 14-14v-.64a9.94 9.94 0 0 0 2.44-2.54z" />
                    </svg>
                    <div class="flex-1">
                        <div class="flex justify-between items-center">
                            <div>
                                <span class="font-medium text-[#14171a]">{{ $chirp->user->name }}</span>
                                <small class="ml-2 text-sm text-[#657786]">{{ $chirp->created_at->format('d/m/Y H:i') }}</small>
                            </div>
                            @if ($chirp->user->is(auth()->user()))
    <x-dropdown>
        <x-slot name="trigger">
            <button>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-[#657786]" viewBox="0 0 20 20" fill="currentColor">
                    <path d="M6 10a2 2 0 11-4 0 2 2 0 014 0zM12 10a2 2 0 11-4 0 2 2 0 014 0zM16 12a2 2 0 100-4 2 2 0 000 4z" />
                </svg>
            </button>
        </x-slot>

        <x-slot name="content">
            <x-dropdown-link :href="route('chirps.edit', $chirp)">
                {{ __('Editar') }}
            </x-dropdown-link>
            
            <form method="POST" action="{{ route('chirps.destroy', $chirp) }}">
                @csrf
                @method('delete')
                <x-dropdown-link :href="route('chirps.destroy', $chirp)" onclick="event.preventDefault(); this.closest('form').submit();">
                    {{ __('Excluir') }}
                </x-dropdown-link>
            </form>
        </x-slot>
    </x-dropdown>
@endif

                        </div>
                        <p class="mt-4 text-lg text-[#14171a]">{{ $chirp->message }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>