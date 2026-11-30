# Rota IFTO

Guia do participante para eventos do IFTO: centraliza hospedagem, alimentação, transporte, turismo e pontos de emergência da cidade em um só lugar.

[![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?logo=php&logoColor=white)](https://www.php.net/)
[![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?logo=laravel&logoColor=white)](https://laravel.com)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-4-38BDF8?logo=tailwindcss&logoColor=white)](https://tailwindcss.com)
[![Vite](https://img.shields.io/badge/Vite-7-646CFF?logo=vite&logoColor=white)](https://vitejs.dev)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](https://opensource.org/licenses/MIT)
[![Status](https://img.shields.io/badge/status-prot%C3%B3tipo%20funcional-0B6B3A)](https://github.com/terrariaViniboy/ROTA_ifto)

## Índice

- [Sobre o projeto](#sobre-o-projeto)
- [Funcionalidades](#funcionalidades)
- [Demonstração](#demonstração)
- [Tecnologias utilizadas](#tecnologias-utilizadas)
- [Estrutura de pastas](#estrutura-de-pastas)
- [Como rodar o projeto](#como-rodar-o-projeto)
- [Como usar](#como-usar)
- [Área administrativa](#área-administrativa)
- [Roadmap](#roadmap)
- [Como contribuir](#como-contribuir)
- [Licença](#licença)
- [Autores](#autores)

## Sobre o projeto

Em eventos do Instituto Federal do Tocantins (IFTO), participantes e equipes precisam achar rápido onde dormir, comer, se locomover e buscar ajuda na cidade. Hoje essa informação costuma ficar espalhada em mensagens, planilhas e links soltos.

O **Rota IFTO** concentra esses dados por evento: a pessoa abre o guia, filtra por categoria e chega ao WhatsApp ou ao mapa do lugar. Visitantes só visualizam. Quem organiza entra na área administrativa para cadastrar, editar e excluir.

Repositório: [https://github.com/terrariaViniboy/ROTA_ifto](https://github.com/terrariaViniboy/ROTA_ifto)

## Funcionalidades

O que já existe no código hoje (v2.4):

**Identidade visual (cores)**

- Verde IFTO principal: `#2f9e41` (hover/escuro: `#248032`)
- Vermelho de botões/ação: `#cd191e` (hover: `#a01418`)
- Fundo claro: `#f7faf6` · superfície: `#ffffff` · texto: `#1f2420`
- Categorias de locais: hospedagem `#587594`, alimentação `#c58a43`, transporte `#287d72`, emergência `#b5474b`, **turismo `#71864a`** (verde-oliva)

**Modo claro e modo escuro**

- Botão flutuante (sol/lua) no canto inferior direito alterna entre tema claro e tema escuro
- A preferência fica salva no navegador (`localStorage` com a chave `rota-theme`)
- No modo escuro, fundos e textos usam tons de cinza (`#17191d`, `#252b33`); o verde IFTO (`#2f9e41` / `#248032`) e o vermelho de ação permanecem iguais
- O tema é aplicado cedo no carregamento da página (`data-theme` no `<html>`) para evitar flash do tema errado

**Para qualquer visitante**

- **Início** — vitrine com cabeçalho oficial do IFTO e cards dos eventos ativos com foto/banner de capa, cidade, período e contagem de locais
- **Guia do evento com abas** — navegação por **Programação**, **Mapa do Campus** e **Locais**
- **Programação interativa (esportiva e acadêmica)** — filtros por dia, busca instantânea, categoria/modalidade, local/quadra/auditório, suporte opcional a palestrante (`speaker`) e sala (`room`), e favoritos salvos no navegador (`localStorage`)
- **Mapa dos blocos do campus** — vista aérea numerada (blocos 1 a 10 com legenda e rota no Google Maps), imagem personalizada enviada pelo admin ou oculto por evento
- **Mural de avisos** — comunicados informativos e alertas urgentes publicados pela coordenação no topo do guia
- **Locais do evento** — estabelecimentos vinculados ao evento e compartilhados pela cidade, com filtro por categoria (`hospedagem`, `alimentacao`, `transporte`, `emergencia`, **`turismo`**), subcategorias, minimapa gratuito do Google Maps (`output=embed`), links de WhatsApp (`wa.me`), Instagram, Google Maps e apps locais de mobilidade (POP Move, IUBY e TiFu com Google Play e App Store)
- **Categoria Turismo** — pontos turísticos e pontos de interesse da cidade (ex.: praças, mirantes, museus). No guia, o card de turismo usa visual próprio (faixa oliva `#71864a`), botão **Abrir Rota no Maps** e **não** exibe fotos nem mensagem de placeholder quando não há imagem
- **Busca instantânea** — funciona em tempo real tanto no guia do evento quanto na lista geral de estabelecimentos (`/establishments`)
- **Tema claro/escuro** — alternância pelo botão flutuante; a escolha persiste entre visitas no mesmo navegador

**Para o administrador (após login)**

- **CRUD de cidades e campi (`/admin/cities`)** — cadastro de cidades com endereço do campus, mapa padrão e gestão centralizada de estabelecimentos compartilhados entre eventos da mesma cidade
- **CRUD de eventos (`/admin/events`)** — seleção de cidade, upload de banner de capa, configuração do mapa do campus e cadastro de programações iniciais
- **CRUD de programações (`/admin/events/{event}/schedules`)** — criação, edição e exclusão de jogos, palestras, oficinas e apresentações
- **Mural de avisos (`/admin/events/{event}/notices`)** — publicação e remoção de avisos diretamente no topo do guia
- **CRUD de estabelecimentos (`/admin/establishments`)** — gestão completa direto na aba **Locais** do guia ou dentro da página da cidade
- Menu superior simplificado (**Início**, **Eventos**, **Cidades** e **Sair**) e proteção no servidor via middleware `EnsureAdmin`

**Outros**

- **Seeder multi-evento (`php artisan db:seed`)** — popula a cidade **Paraíso do Tocantins - TO**, os estabelecimentos de demonstração e dois eventos completos: **JIFTO 2026** (esportivo) e **JICE 2026** (acadêmico/científico)
- **Testes automatizados** — 46 testes e 273 asserções cobrindo guia público, CRUDs (eventos, estabelecimentos, cidades, programações e avisos), categoria turismo, validação e bloqueio de visitante
- **Login admin** — em caso de sessão/CSRF expirado (HTTP 419), o visitante é redirecionado de volta ao login com mensagem amigável em vez de página de erro genérica

## Demonstração

| Tela | Preview |
| --- | --- |
| Início (eventos ativos) | ![Início](docs/img/inicio.png) |
| Lista de eventos | ![Eventos](docs/img/eventos.png) |
| Formulário de evento | ![Novo evento](docs/img/evento-form.png) |
| Guia do participante | ![Guia](docs/img/guia.png) |
| Lista de estabelecimentos | ![Estabelecimentos](docs/img/estabelecimentos.png) |
| Ficha do estabelecimento | ![Detalhe](docs/img/estabelecimento-show.png) |

## Tecnologias utilizadas

| Tecnologia | Uso no projeto | Versão de referência |
| --- | --- | --- |
| PHP | Runtime | `^8.2` (`composer.json`) |
| Laravel | Framework e rotas web | 12.72.0 (`composer.lock`) |
| Blade | Templates das telas | incluso no Laravel |
| Tailwind CSS | Utilitários de estilo | 4.3.5 (`package-lock.json`) |
| Vite | Build do front-end | 7.3.8 (`package-lock.json`) |
| PostgreSQL ou SQLite | Banco de dados | conforme `.env` |
| PHPUnit | Testes | 11.5.58 (`composer.lock`) |
| Axios | Cliente HTTP no front (carregado via `resources/js`) | 1.21.1 (`package-lock.json`) |

Node.js: o Vite 7 exige `^20.19.0` ou `>=22.12.0` (conforme `engines` do pacote Vite instalado).

## Estrutura de pastas

```text
ROTA_ifto/
├── app/
│   ├── Http/Controllers/   # Site público, Admin, Cities, Events, Schedules, Notices e Establishments
│   ├── Http/Middleware/    # EnsureAdmin (verificação de sessão administrativa)
│   └── Models/             # City, Event, EventSchedule, EventNotice, Establishment e User
├── config/admin.php        # Lê ADMIN_USER e ADMIN_PASSWORD do .env
├── database/
│   ├── migrations/         # Tabelas do app (cities, events, event_schedules, event_notices, establishments)
│   └── seeders/            # DatabaseSeeder + ParaisoDemoSeeder (JIFTO 2026, JICE 2026 e locais)
├── public/                 # Entrada HTTP, imagens de banners e mapa do campus
├── resources/
│   ├── css/                # Estilos (Tailwind + CSS do guia)
│   ├── js/                 # Entrada Vite, abas do guia, filtro de programação, buscas e toggle de tema claro/escuro
│   └── views/              # Telas Blade (home, events, cities, schedules, establishments e admin)
├── routes/web.php          # Rotas públicas e /admin
└── tests/Feature/          # Testes do guia, CRUDs, cidades, programações, avisos e proteção admin
```

## Como rodar o projeto

### Pré-requisitos

- PHP 8.2 ou superior, com extensões comuns do Laravel (entre elas `pdo`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `fileinfo` e, se for SQLite, `pdo_sqlite` / `sqlite3`)
- Composer
- Node.js compatível com Vite 7 (`^20.19.0` ou `>=22.12.0`) e npm
- Banco: **PostgreSQL** (padrão do `.env.example`) **ou** **SQLite**

### 1. Clonar e instalar

```bash
git clone https://github.com/terrariaViniboy/ROTA_ifto.git
cd ROTA_ifto
composer install
npm install
```

### 2. Ambiente

```bash
cp .env.example .env
php artisan key:generate
```

No Windows (PowerShell), se `cp` não existir:

```powershell
Copy-Item .env.example .env
php artisan key:generate
```

### 3. Configurar o banco

Escolha **um** dos caminhos abaixo. Sessão, cache e fila usam o banco (`SESSION_DRIVER`, `CACHE_STORE` e `QUEUE_CONNECTION` = `database` no `.env.example`), então as migrations precisam rodar antes de usar o site.

<details>
<summary>Opção A — PostgreSQL (padrão do <code>.env.example</code>)</summary>

No `.env`, mantenha (ou ajuste) algo nesta linha:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=rota_ifto
DB_USERNAME=postgres
DB_PASSWORD=
```

Crie o banco `rota_ifto` no PostgreSQL e, se precisar, preencha usuário e senha. Depois:

```bash
php artisan migrate
```

</details>

<details>
<summary>Opção B — SQLite</summary>

1. Crie o arquivo do banco:

```bash
touch database/database.sqlite
```

No Windows (PowerShell):

```powershell
New-Item -ItemType File -Force database/database.sqlite
```

2. No `.env`, use SQLite e comente (ou remova) as linhas `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` e `DB_PASSWORD` do PostgreSQL. Exemplo mínimo:

```env
DB_CONNECTION=sqlite
# DB_HOST=127.0.0.1
# DB_PORT=5432
# DB_DATABASE=rota_ifto
# DB_USERNAME=postgres
# DB_PASSWORD=
```

3. Rode as migrations:

```bash
php artisan migrate
```

</details>

### 4. Assets e servidor

**Desenvolvimento (dois terminais — recomendado no Windows)**

O script `composer run dev` sobe servidor, fila, Pail e Vite juntos. Em alguns ambientes Windows o Pail exige a extensão `pcntl` e o comando pode encerrar tudo. Nesse caso, use:

```bash
php artisan serve
```

```bash
npm run dev
```

Abra `http://127.0.0.1:8000` (ou a URL que o `artisan serve` mostrar).

**Atalho (Linux/macOS ou ambiente com `pcntl`)**

```bash
composer run dev
```

**Build de assets (produção / sem Vite em modo watch)**

```bash
npm run build
php artisan serve
```

### 5. Testes (opcional)

```bash
composer test
```

Os testes usam SQLite em memória (`phpunit.xml`).

### Observações

- `composer run setup` instala dependências, copia `.env` se faltar, gera a chave, roda `migrate --force`, instala o npm e faz `npm run build`. Ainda assim é preciso configurar o banco no `.env` **antes** do migrate, se não for o padrão esperado na sua máquina.
- O seeder padrão (`php artisan db:seed`) executa o `ParaisoDemoSeeder`, populando a cidade **Paraíso do Tocantins - TO**, os estabelecimentos de demonstração e os eventos **JIFTO 2026** e **JICE 2026** (é idempotente e pode ser reexecutado sem duplicar registros). Ele **não** cria o login do admin — as credenciais de admin vêm exclusivamente do `.env`.
- Não versionamos `.env` nem arquivos `*.sqlite*`.

## Como usar

**Visitante**

1. No **Início**, escolha um evento ativo (com banner de capa) — ou acesse **Eventos** no topo.
2. No guia do evento, navegue entre as abas **Programação**, **Mapa do Campus** e **Locais**, filtre por dia/categoria, salve favoritos e use os atalhos de WhatsApp, Instagram, Maps e apps de mobilidade.

**Administrador**

1. Acesse `/admin` (não há link no menu público; digite a URL).
2. Entre com o usuário e a senha definidos no seu `.env`.
3. Gerencie **Cidades** (e os estabelecimentos compartilhados da cidade), **Eventos** (com banner e mapa do campus), **Programação** e **Mural de Avisos**; use **Sair** quando terminar.

## Área administrativa

- Login em **`/admin`**. Depois do login, o painel fica em `/admin/painel`.
- Criar, editar e excluir ficam sob rotas `/admin/cities/...`, `/admin/events/...`, `/admin/events/{event}/schedules`, `/admin/schedules/{schedule}`, `/admin/events/{event}/notices`, `/admin/notices/{notice}` e `/admin/establishments/...`, todas protegidas no servidor.
- Credenciais **somente** no `.env` (nunca no código nem no GitHub):

```env
ADMIN_USER=admin
ADMIN_PASSWORD=troque-esta-senha
```

Use valores próprios no `.env` local. O `.env.example` traz apenas exemplos genéricos.
- A sessão de admin usa o cookie de sessão do Laravel (HttpOnly) e expira conforme `SESSION_LIFETIME` (padrão 120 minutos).
- Há limite de tentativas no login e CSRF nos formulários. A página de login tem `noindex`.

## Roadmap

Evolução planejada e entregas concluídas:

- [x] Área administrativa com login e proteção das rotas de escrita
- [x] Busca em tempo real no guia do evento
- [x] Minimapa Google Maps, subcategorias, Instagram e apps locais de mobilidade
- [x] Busca real na lista geral de estabelecimentos
- [x] Dados de demonstração (`ParaisoDemoSeeder` via `php artisan db:seed`) com JIFTO 2026 e JICE 2026
- [x] Programação interativa (esportiva e acadêmica), mapa do campus configurável, mural de avisos, banners de eventos e CRUD de cidades
- [x] Categoria **Turismo** nos locais (cor oliva `#71864a`, rota no Maps, sem fotos/placeholder)
- [x] Identidade visual alinhada ao verde IFTO (`#2f9e41`) e vermelho de ação (`#cd191e`)
- [x] Modo claro e modo escuro com preferência salva no navegador
- [ ] Melhorias de acessibilidade nos formulários de cadastro e edição
- [ ] Sistema de avaliações/comentários e suporte offline (PWA)

## Como contribuir

1. Faça um fork do repositório
2. Crie uma branch (`git checkout -b minha-melhoria`)
3. Commit com mensagem clara
4. Abra um pull request descrevendo o que mudou

Antes de enviar, rode `composer test` se a mudança afetar regras de negócio ou rotas.

## Licença

Este projeto está sob a licença [MIT](LICENSE).

## Autores

- Gustavo Romão Elástico
- Jean Carlo Torres de Oliveira
- João Emanuel Câmara Castro
- Vinicio Moreira Carvalho
