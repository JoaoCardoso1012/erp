# ERP · Empreiteira Jundiaí

Sistema ERP web para construtora/empreiteira. Frontend minimalista escuro com acento amarelo, rodando 100% em PHP + SQLite.

---

## Requisitos

- PHP 7.4+ (com extensões: pdo, pdo_sqlite, fileinfo)
- Apache 2.4+ com mod_rewrite ativado
- OU usar o servidor embutido do PHP para desenvolvimento

---

## Instalação Rápida

### Opção 1 — Apache (produção)

```bash
# 1. Instalar dependências
sudo apt install apache2 php php-sqlite3 libapache2-mod-php

# 2. Ativar mod_rewrite
sudo a2enmod rewrite

# 3. Copiar arquivos
sudo cp -r erp/ /var/www/erp

# 4. Permissões de escrita (para SQLite e uploads)
sudo chown -R www-data:www-data /var/www/erp
sudo chmod -R 755 /var/www/erp
sudo chmod 775 /var/www/erp/uploads

# 5. Configurar Apache
sudo cp erp-apache.conf /etc/apache2/sites-available/erp.conf
sudo a2ensite erp.conf
sudo systemctl reload apache2
```

### Opção 2 — PHP built-in server (desenvolvimento)

```bash
cd erp/
php -S localhost:8080
# Acesse: http://localhost:8080
```

---

## Primeiro Acesso

| Campo | Valor |
|-------|-------|
| URL   | http://localhost:8080 |
| E-mail | admin@construtora.com |
| Senha | admin123 |

---

## Popular dados de exemplo

Acesse `http://localhost:8080/seed.php` para popular o sistema com:
- 7 funcionários (cargos variados)
- 1 obra de exemplo baseada na **Proposta P2904 · Guilherme**
- Almoxarifado completo com ferramentas
- Equipe alocada na obra

> ⚠️ **Apague o arquivo `seed.php`** após executar em produção!

---

## Estrutura de Arquivos

```
erp/
├── index.php              ← Dashboard
├── login.php              ← Tela de login
├── logout.php
├── seed.php               ← Popular dados de exemplo (apagar após uso)
├── erp-apache.conf        ← Config Apache
├── .htaccess
├── includes/
│   ├── db.php             ← SQLite + criação das tabelas
│   ├── auth.php           ← Login / logout / sessão
│   └── header.php         ← Layout sidebar + estilos
├── empresas/
│   ├── lista.php          ← Listagem de obras/clientes
│   ├── cadastro.php       ← Cadastro + almoxarifado + equipe
│   └── ver.php            ← Visualização detalhada
├── funcionarios/
│   ├── lista.php          ← Listagem com filtros
│   ├── cadastro.php       ← Ficha completa do funcionário
│   └── ver.php            ← Visualização + obras alocado
└── uploads/               ← PDFs de propostas (escrita obrigatória)
```

---

## Banco de Dados

SQLite em `database.sqlite` (criado automaticamente na primeira execução).

Tabelas: `usuarios`, `funcionarios`, `empresas`, `almoxarifado`, `equipe_empresa`

---

## Funcionalidades

### Empresas / Obras
- Cadastro completo: nome, CPF/CNPJ, endereço, regime de pagamento
- Anexo de proposta em PDF
- Almoxarifado: ferramentas e materiais com quantidade e unidade
- Equipe responsável: vincular funcionários cadastrados

### Pessoas / Funcionários
- Ficha completa: nome, cargo, salário, dados pessoais
- Cargos: Ajudante, Pedreiro Jr/Pleno/Sênior, Gestor, CEO, Técnico Orçamentista
- Visualização de obras em que está alocado

---

Empreiteira Jundiaí · CNPJ 36.146.602/0001-07 · Jundiaí / SP
