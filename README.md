# Chirper

Projeto de microblog em Laravel inspirado na experiencia do Twitter/X, com autenticacao, perfil de usuario e publicacao de mensagens curtas ("chirps").

## O que foi feito no projeto

- Implementacao de autenticacao completa (cadastro, login, recuperacao de senha, verificacao de e-mail e logout).
- Implementacao de CRUD de mensagens (`chirps`) com regras de autorizacao para edicao/exclusao apenas do proprio autor.
- Implementacao de area de perfil para atualizar dados da conta, senha e excluir usuario.
- Internacionalizacao base em PT-BR para rotulos e mensagens de interface.
- Redesign da interface para identidade visual inspirada no Twitter antigo + X atual, mantendo as funcionalidades originais.
- Limpeza de textos para uma comunicacao mais natural e consistente em portugues.

## O que foi aprendido

- Como estruturar uma aplicacao Laravel moderna usando rotas, controllers, requests, policies e Blade components.
- Como separar regra de negocio da camada visual para permitir redesign sem quebrar funcionalidades.
- Como reutilizar componentes Blade (botao, input, dropdown, layout) para manter padrao visual e facilitar manutencao.
- Como ajustar experiencia do usuario com pequenas melhorias de copy e hierarquia visual.
- Como validar alteracoes de frontend com `vite build` apos mudancas de estilo e templates.

## Como o projeto funciona

### Fluxo principal

1. O usuario cria uma conta ou faz login.
2. Apos autenticado, acessa o painel e o feed de mensagens.
3. Pode publicar novas mensagens, editar e excluir apenas as proprias.
4. Pode atualizar informacoes de perfil, trocar senha e excluir a conta.

### Estrutura resumida

- `app/Http/Controllers/`: controladores de autenticacao, perfil e mensagens.
- `app/Models/`: modelos `User` e `Chirp`.
- `app/Policies/`: regras de autorizacao para recursos.
- `database/migrations/`: migracoes, incluindo a tabela `chirps`.
- `resources/views/`: telas Blade (auth, layout, feed, perfil).
- `resources/css/app.css`: estilo global e classes utilitarias de UI.
- `routes/web.php` e `routes/auth.php`: definicao de rotas da aplicacao.

## Requisitos

- PHP 8.2+
- Composer
- Node.js 18+ e npm
- Banco de dados SQLite/MySQL/PostgreSQL (conforme configuracao do `.env`)

## Como rodar localmente

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm run build
php artisan serve
```

Para desenvolvimento com recarga automatica de assets:

```bash
composer run dev
```

## Testes e validacao

- Rodar testes:

```bash
php artisan test
```

- Gerar build de producao dos assets:

```bash
npm run build
```

## Tecnologias usadas

- Laravel
- Blade
- Tailwind CSS
- Vite
- Pest (testes)

## Observacao

Este repositorio foi adaptado visualmente para parecer uma rede social no estilo Twitter/X sem alterar a logica principal da aplicacao.
