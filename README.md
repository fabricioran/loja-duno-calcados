# 👟 DUNO Calçados

### O próximo passo é seu.

Uma experiência de compra de calçados pensada para ser simples, segura e agradável — do primeiro clique ao acompanhamento do pedido.

![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?logo=php&logoColor=white)
![Licença](https://img.shields.io/badge/licen%C3%A7a-MIT-yellow.svg)
![Status](https://img.shields.io/badge/status-em%20desenvolvimento-blue)

## Índice

- [Sobre o projeto](#sobre-o-projeto)
- [Demonstração](#demonstração)
- [Funcionalidades](#funcionalidades)
- [Tecnologias](#tecnologias)
- [Requisitos](#requisitos)
- [Instalação](#instalação)
- [Configurações opcionais](#configurações-opcionais)
- [Segurança](#segurança)
- [Testes](#testes)
- [API](#api)
- [Contribuição e licença](#contribuição-e-licença)
- [Autor](#autor)

## Sobre o projeto

A **DUNO Calçados** é uma loja virtual responsiva para venda de tênis e sapatos. O projeto reúne uma vitrine com filtros, detalhes de produtos com variações de cor e tamanho, sacola de compras e acompanhamento de pedidos.

A identidade visual combina azul escuro, branco e amarelo para transmitir confiança e destacar os produtos. O painel administrativo permite que a equipe gerencie catálogo, estoque, imagens, pedidos e avaliações em um só lugar.

## Demonstração

Adicione as capturas de tela em `docs/screenshots/` e atualize os caminhos abaixo:

1. Crie a pasta `docs/screenshots` na raiz do repositório.
2. Salve as imagens nela, por exemplo, como `home.png`, `produto.png` e `admin-produtos.png`.
3. Faça commit das imagens e ajuste os caminhos se usar outros nomes.

### Loja

![Página inicial da DUNO Calçados](docs/screenshots/home.png)

### Página do produto

![Detalhe do produto com seleção de cor e tamanho](docs/screenshots/produto.png)

### Painel administrativo

![Cadastro de produtos no painel administrativo](docs/screenshots/admin-produtos.png)

> As imagens acima são espaços reservados. Substitua-as por capturas reais antes de publicar o repositório.

## Funcionalidades

### Loja — clientes

- ✅ Catálogo responsivo com busca e filtros por categoria, preço e tamanho.
- ✅ Página de produto com seleção de cor e tamanho, galeria e estoque por variação.
- ✅ Sacola dinâmica com validação de disponibilidade e limite de quantidade.
- ✅ Checkout integrado à InfinitePay quando as credenciais estão configuradas.
- ✅ Consulta de endereço por CEP com ViaCEP.
- ✅ Cotação de frete com SuperFrete quando configurado; retirada pode ser disponibilizada como alternativa.
- ✅ Cadastro, login, perfil e endereços de entrega.
- ✅ Favoritos para clientes autenticados e visitantes.
- ✅ Consulta e cancelamento de pedidos conforme as regras de elegibilidade.
- ✅ Avaliações de produtos após a entrega de uma compra verificada.

### Painel administrativo

- ✅ Acesso restrito a usuários autorizados.
- ✅ Cadastro, edição e remoção de produtos e categorias.
- ✅ Variações de cor com imagens e estoque independente por tamanho.
- ✅ Upload, ordenação e remoção de imagens de produtos.
- ✅ Gestão de pedidos, status, rastreio e informações fiscais.
- ✅ Moderação de avaliações.
- ✅ Configuração de frete grátis e opções de entrega.
- ✅ Relatório agregado de produtos favoritos.

## Tecnologias

| Tecnologia | Uso no projeto |
| --- | --- |
| PHP 8.2+ | Linguagem da aplicação e do backend |
| Laravel 12 | Rotas, autenticação, validação, banco de dados e regras de negócio |
| Blade | Renderização das páginas no servidor |
| Tailwind CSS 4 e CSS | Estilização e identidade visual responsiva |
| Alpine.js | Interações da loja e do painel sem uma SPA |
| MySQL 8+ | Banco de dados recomendado para desenvolvimento e produção |
| Vite e npm | Compilação dos estilos e scripts do frontend |
| PHPUnit | Testes automatizados |

O ambiente de testes usa SQLite em memória. Em desenvolvimento, o projeto está configurado por padrão para MySQL.

## Requisitos

- PHP 8.2 ou superior e extensões `fileinfo`, `gd`, `mbstring`, `openssl`, `pdo_mysql` e `zip`.
- Composer 2.
- Node.js 20+ e npm.
- MySQL 8+ ou MariaDB compatível.

No XAMPP para Windows, verifique se as extensões `gd`, `pdo_mysql` e `zip` estão habilitadas no `php.ini`. Após alterar a configuração, abra um novo terminal e confira a instalação com:

```bash
php -m
```

## Instalação

### 1. Clonar o repositório

Substitua `SEU_USUARIO` pelo proprietário do repositório:

```bash
git clone https://github.com/SEU_USUARIO/duno-calcados.git
cd duno-calcados
```

### 2. Instalar dependências e preparar o ambiente

```bash
composer install
cp .env.example .env
php artisan key:generate
npm install
```

No PowerShell, use `Copy-Item .env.example .env` no lugar de `cp`.

### 3. Configurar o banco de dados

Crie um banco vazio no MySQL:

```sql
CREATE DATABASE duno
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
```

Configure as variáveis no `.env` com o endereço e as credenciais do seu ambiente:

```dotenv
APP_NAME="DUNO Calçados"
APP_ENV=local
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
FILESYSTEM_DISK=public
```

Preencha `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` e `DB_PASSWORD` diretamente no seu `.env`, conforme a configuração local do MySQL. Não copie credenciais reais para este README nem publique o arquivo `.env`.

### 4. Executar migrations e preparar arquivos públicos

```bash
php artisan migrate
php artisan storage:link
npm run build
```

Opcionalmente, para carregar categorias e produtos de demonstração em um banco local:

```bash
php artisan db:seed
```

### 5. Iniciar a aplicação

```bash
php artisan serve
```

Acesse `http://127.0.0.1:8000`. Durante o desenvolvimento, execute `npm run dev` em outro terminal para recompilar os assets automaticamente.

### Criar o administrador

Configure `ADMIN_NAME`, `ADMIN_EMAIL` e `ADMIN_PASSWORD` diretamente no `.env` local. Use sua própria conta administrativa e uma senha forte com pelo menos 12 caracteres; não inclua esses valores no README ou em commits.

Crie a conta administrativa:

```bash
php artisan db:seed --class=AdminUserSeeder
```

O cadastro público cria contas de cliente e não concede privilégios administrativos.

## Configurações opcionais

### InfinitePay

Configure `INFINITEPAY_HANDLE` no `.env` para habilitar a criação de links de pagamento. O pagamento é confirmado por webhook e verificado no backend. Para operação pública, use `APP_URL` com HTTPS e configure o endpoint `/api/webhooks/infinitepay` no provedor.

### Google OAuth

Para habilitar login com Google, configure `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` e `GOOGLE_REDIRECT_URI`. Cadastre no Google Cloud Console o mesmo endereço de callback, por exemplo:

```dotenv
GOOGLE_REDIRECT_URI="${APP_URL}/auth/google/callback"
```

O login aceita somente e-mails verificados.

### SuperFrete e retirada

Sem `SUPERFRETE_TOKEN`, a loja não exibe tarifas fictícias; a retirada pode continuar disponível. Para habilitar cotações, configure `SUPERFRETE_TOKEN`, `SUPERFRETE_ORIGIN_CEP`, `SUPERFRETE_SERVICES` e `SUPERFRETE_USER_AGENT`. O endpoint padrão é `https://api.superfrete.com/api/v0/calculator`. Credenciais devem permanecer no `.env`, nunca no frontend.

As opções de retirada são definidas pelas variáveis `STORE_PICKUP_*`. Revise CEP, endereço e horário antes de disponibilizar a modalidade.

### Imagens de produtos

São aceitos arquivos JPG, PNG e WebP de até 5 MB e 4096 × 4096 pixels. O servidor valida e reprocessa as imagens com Intervention Image e GD. A galeria geral aceita até oito imagens por produto; cada variação de cor também pode ter suas próprias imagens. A primeira imagem geral deve ser uma foto do produto e será usada como capa.

## Segurança

- 🔒 Formulários protegidos por CSRF e validação no servidor.
- 🔒 Conteúdo Blade escapado por padrão para reduzir riscos de XSS.
- 🔒 Senhas armazenadas com hash seguro; login e cadastro têm limitação de tentativas.
- 🔒 Rotas administrativas protegidas por autenticação e autorização.
- 🔒 Estoque revalidado no checkout dentro de transações e bloqueios no banco.
- 🔒 Uploads validados por tipo, tamanho e dimensões, e reprocessados antes de serem armazenados.
- 🔒 Credenciais de provedores mantidas no backend e configuradas por variáveis de ambiente.
- 🔒 Webhook da InfinitePay verifica o pagamento junto ao provedor antes de confirmar o pedido.

Antes de operar em produção, configure HTTPS, `APP_ENV=production`, `APP_DEBUG=false`, credenciais exclusivas, backups e os webhooks dos provedores.

## Testes

Execute a suíte automatizada:

```bash
php artisan test
```

Os testes cobrem, entre outros fluxos, catálogo, variações de cor e estoque, autenticação, uploads, pedidos, checkout e autorização administrativa.

## API

As rotas JSON usam a sessão Laravel e as proteções de autenticação e CSRF aplicáveis.

| Método | Endpoint | Finalidade |
| --- | --- | --- |
| `GET` | `/api/products` | Listar produtos ativos |
| `GET`, `PUT` | `/api/users` | Consultar e atualizar o perfil autenticado |
| `GET`, `POST` | `/api/orders` | Consultar pedidos próprios e iniciar um pedido |
| `POST` | `/api/checkout/infinitepay` | Criar pedido e solicitar link de pagamento |
| `POST` | `/api/webhooks/infinitepay` | Receber e verificar atualizações de pagamento |
| `GET` | `/api/admin/orders` | Consultar pedidos (administrador) |
| `PATCH` | `/api/admin/orders/{id}/status` | Atualizar status (administrador) |

## Contribuição e licença

Contribuições são bem-vindas:

1. Faça um fork do repositório.
2. Crie uma branch para sua alteração: `git checkout -b feat/minha-melhoria`.
3. Implemente a mudança e adicione testes quando aplicável.
4. Execute `php artisan test` e `npm run build`.
5. Envie um pull request com uma descrição clara do problema e da solução.

O projeto declara a licença **MIT** em `composer.json`. Para a distribuição pública no GitHub, mantenha também um arquivo `LICENSE` com o texto da licença e os dados do titular.

## Autor

**[Fabricioran]**

- GitHub: [@fabricioran](https://github.com/fabricioran/loja-duno-calcados)

> Substitua os campos acima pelos seus dados antes de publicar o repositório.
