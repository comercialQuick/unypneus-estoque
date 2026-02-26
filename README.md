# UnyPneus® — Sistema de Gestão de Estoque

Sistema web completo para gestão de estoque de pneus, desenvolvido com **Laravel 10** + **Bootstrap 5** + **SQLite**.

## Requisitos

- PHP 8.1+
- Composer 2.x
- Extensões PHP: `pdo_sqlite`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`

## Instalação

```bash
# 1. Instalar dependências
composer install

# 2. Copiar arquivo de ambiente
cp .env.example .env

# 3. Gerar chave da aplicação
php artisan key:generate

# 4. Criar banco de dados SQLite
touch database/database.sqlite

# 5. Executar migrations
php artisan migrate

# 6. Popular dados iniciais (admin + pneus + depósitos)
php artisan db:seed

# 7. Iniciar servidor
php artisan serve
```

Acesse: **http://localhost:8000**

## Credenciais Padrão

| Campo | Valor |
|-------|-------|
| E-mail | `admin@unypneus.com.br` |
| Senha | `admin123` |

## Módulos do Sistema

### Dashboard
Painel principal com estatísticas em tempo real: total de pneus em estoque, valor total, NF-e pendentes, total de vendas. Inclui tabela de estoque por depósito, últimas movimentações e últimas vendas.

### Operações

| Módulo | Descrição |
|--------|----------|
| **Estoque** | Visualização de todos os lotes em estoque, com filtros por depósito e busca por marca/modelo. |
| **Notas Fiscais (NF-e)** | Cadastro completo de notas fiscais com chave de acesso, número, série, fornecedor, transportadora, valores e itens. |
| **Recebimentos** | Registro de recebimento vinculado a NF-e. Cria automaticamente lotes de estoque e registra movimentações de entrada. |
| **Vendas** | Registro de vendas com seleção de cliente, depósito, tipo de entrega. Baixa automática de estoque ao confirmar. |

### Cadastros

| Cadastro | Campos Principais |
|----------|-------------------|
| **Pneus** | Marca, modelo, medida, aro, índice de carga/velocidade, fabricante, segmento |
| **Fabricantes** | Nome, país de origem |
| **Fornecedores** | Razão social, CNPJ, contato, e-mail, telefone |
| **Transportadoras** | Razão social, CNPJ, contato, telefone |
| **Clientes** | Nome/razão social, CPF/CNPJ, e-mail, telefone, endereço |
| **Depósitos** | Nome, cidade, estado, endereço, capacidade |

### Relatórios

| Relatório | Descrição |
|-----------|----------|
| **Movimentações** | Histórico completo de entradas, saídas, transferências e ajustes com filtros por tipo, depósito e período. |

## Tecnologias

| Componente | Tecnologia |
|------------|------------|
| Backend | Laravel 10 (PHP 8.1) |
| Frontend | Bootstrap 5.3 + Bootstrap Icons |
| Banco de Dados | SQLite (pode ser migrado para MySQL/PostgreSQL) |
| Autenticação | Laravel Auth nativo com sessões |

## Licença

Propriedade de UnyPneus® — Todos os direitos reservados.
