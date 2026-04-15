<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Chirper') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased">
        <div class="mx-auto flex min-h-screen w-full max-w-6xl flex-col justify-center px-6 py-10">
            <header class="mb-8 flex items-center justify-between">
                <h1 class="flex items-center gap-3 text-3xl font-bold text-[#14171a]">
                    <x-application-logo class="h-10 w-10 fill-current text-[#1da1f2]" />
                    {{ config('app.name', 'Chirper') }}
                </h1>
                @if (Route::has('login'))
                    <nav class="flex items-center gap-3">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="rounded-full border border-[#ccd6dd] bg-white px-4 py-2 text-sm font-semibold text-[#14171a] hover:bg-[#f5f8fa]">
                                {{ __('Painel') }}
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="rounded-full border border-[#ccd6dd] bg-white px-4 py-2 text-sm font-semibold text-[#14171a] hover:bg-[#f5f8fa]">
                                {{ __('Entrar') }}
                            </a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="rounded-full bg-[#1da1f2] px-4 py-2 text-sm font-semibold text-white hover:bg-[#0c85d0]">
                                    {{ __('Criar conta') }}
                                </a>
                            @endif
                        @endauth
                    </nav>
                @endif
            </header>

            <main class="grid gap-4 lg:grid-cols-5">
                <section class="tw-shell p-8 lg:col-span-3 sm:p-10">
                    <p class="text-sm font-semibold uppercase tracking-[0.2em] text-[#1d9bf0]">Rede social</p>
                    <h2 class="mt-4 text-4xl font-bold tracking-tight sm:text-5xl">
                        Poste, converse e acompanhe sua timeline.
                    </h2>
                    <p class="mt-4 max-w-xl text-base text-[#8b98a5] sm:text-lg">
                        Um espaco simples para compartilhar ideias e acompanhar as mensagens da comunidade.
                    </p>
                    <div class="mt-8 flex flex-wrap gap-3">
                        <a href="{{ route('chirps.index') }}" class="rounded-full bg-[#1d9bf0] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#188cd8]">
                            Ver mensagens
                        </a>
                        <a href="{{ route('login') }}" class="rounded-full border border-[#38444d] px-5 py-2.5 text-sm font-semibold text-[#e7e9ea] hover:bg-[#172029]">
                            Entrar agora
                        </a>
                    </div>
                </section>

                <section class="tw-feed p-6 lg:col-span-2">
                    <h3 class="text-lg font-bold text-[#14171a]">Como funciona</h3>
                    <div class="mt-5 space-y-4">
                        <article class="rounded-2xl border border-[#e1e8ed] p-4">
                            <p class="text-sm font-semibold text-[#14171a]">Timeline</p>
                            <p class="mt-1 text-sm text-[#657786]">Veja as mensagens mais recentes em um feed limpo e direto.</p>
                        </article>
                        <article class="rounded-2xl border border-[#e1e8ed] p-4">
                            <p class="text-sm font-semibold text-[#14171a]">Perfis</p>
                            <p class="mt-1 text-sm text-[#657786]">Atualize seus dados de conta e senha quando quiser.</p>
                        </article>
                        <article class="rounded-2xl border border-[#e1e8ed] p-4">
                            <p class="text-sm font-semibold text-[#14171a]">Publicar</p>
                            <p class="mt-1 text-sm text-[#657786]">Escreva e publique suas mensagens com poucos cliques.</p>
                        </article>
                    </div>
                </section>
            </main>
        </div>
    </body>
</html>
