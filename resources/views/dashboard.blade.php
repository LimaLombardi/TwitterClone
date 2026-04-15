<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-[#14171a]">
            {{ __('Painel') }}
        </h2>
        
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-5xl sm:px-6 lg:px-8">
            <div class="tw-card overflow-hidden">
                <div class="p-6 text-[#14171a]">
                    {{ __("Você entrou com sucesso!") }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
