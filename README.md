# HubConecta Coworking — Projeto Integrador (Tema 03)

Sistema Web (Blade) para gestão de membros, catálogo de produtos/serviços e reservas de salas.
**Stack:** PHP 8.3 · Laravel · PostgreSQL · Blade · Eloquent

## Regras de negócio
- Membro/empresa com **CPF ou CNPJ válido e único**, e-mail único, telefone e plano (Avulso, Flex, Corporativo).
- Catálogo: produtos (com estoque) e serviços (com duração); preço > 0; ativo/inativo.
- Reserva: sala + data + início/término; **sem sobreposição na mesma sala** (reservas canceladas liberam o horário); **bloqueio de data/horário retroativo**.
- Total = (horas × preço/hora da sala) + Σ (quantidade × preço do item). O preço do item é gravado no momento da reserva.
- Status: pendente → confirmado → concluído / cancelado. Concluídas/canceladas não são editáveis.
- Produtos não podem exceder o estoque informado.

## Instalação
```bash
composer install
cp .env.example .env          # edite DB_HOST, DB_PASSWORD e ADMIN_PASSWORD
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```
Crie antes o banco: `CREATE DATABASE hubconecta;`
Login: e-mail e senha definidos em `ADMIN_EMAIL` / `ADMIN_PASSWORD` no `.env`.

## Telas
- `/agendamentos` — lista com filtros, criação, edição, troca de status e cancelamento
- `/membros` — CRUD com busca e paginação
- `/catalogo` — CRUD com filtros por tipo/categoria e ordenação por preço
 #

## Deploy no Render
1. No [Render](https://dashboard.render.com): **New → Blueprint** e selecione este repositório (usa o `render.yaml`).
2. Informe a senha do administrador em `ADMIN_PASSWORD` quando solicitado.
3. O Render cria o PostgreSQL e o serviço web (Docker). Na primeira subida as migrações e o seeder rodam automaticamente.

## Uso de Inteligência Artificial
O assistente de IA **Claude (Anthropic)** foi utilizado **somente para configurar o deploy** do projeto no Render.
Todo o sistema (regras de negócio, controllers, models, views, migrations e seeders) foi desenvolvido pelo autor.

Arquivos criados ou alterados pela IA, todos voltados ao deploy:
- `Dockerfile`, `.dockerignore`, `docker/start.sh` e `render.yaml` — configuração da hospedagem no Render;
- `bootstrap/app.php` — uma linha para confiar no proxy do Render (URLs em HTTPS);
- `composer.json` — `fakerphp/faker` movido para dependências de produção, pois o seeder precisa dele no servidor;
- a seção "Deploy no Render" acima e esta seção do README.
