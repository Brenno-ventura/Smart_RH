# SMART RH — Sistema de RH e Controle de Jornada

Sistema web desenvolvido em Laravel 11 para gestão de funcionários e controle de jornada de trabalho.

---

## Instalação e execução

```bash
# 1. Instalar dependências
composer install

# 2. Configurar ambiente
cp .env.example .env
php artisan key:generate

# 3. Configurar banco de dados
# Edite o .env com suas credenciais MySQL, ou use SQLite:
# DB_CONNECTION=sqlite
# DB_DATABASE=/caminho/absoluto/database/database.sqlite
touch database/database.sqlite   # só para SQLite

# 4. Rodar migrations e seed
php artisan migrate --seed

# 5. Iniciar servidor
php artisan serve
```

Acesse: http://localhost:8000

### Credenciais de acesso (seed)

| Perfil       | E-mail                  | Senha      |
|-------------|-------------------------|------------|
| Gestor de RH | gestor@smartrh.com      | password   |
| Funcionário  | ana@smartrh.com         | password   |
| Funcionário  | carlos@smartrh.com      | password   |
| Funcionário  | julia@smartrh.com       | password   |

---

## Tecnologias utilizadas

| Tecnologia | Versão | Uso |
|---|---|---|
| PHP | 8.2+ | Backend |
| Laravel | 11 | Framework principal |
| MySQL / SQLite | — | Banco de dados relacional |
| DM Sans | — | Tipografia |
| barryvdh/laravel-dompdf | ^2.2 | Exportação PDF |
| league/csv | ^9.15 | Exportação CSV |
| JavaScript (Vanilla) | — | AJAX para registro de ponto |

---

## Arquitetura e decisões técnicas

### Modelagem do banco de dados

```
roles        → hr_manager | employee
users        → autenticação + role_id
employees    → perfil do funcionário (CPF, cargo, endereço, admissão)
work_logs    → 4 campos de ponto + worked_minutes + overtime_minutes
```

**Decisão principal:** `worked_minutes` e `overtime_minutes` são calculados e persistidos no momento da saída (`clock_out`), não calculados em tempo real a cada listagem. Isso evita recalcular em queries com JOIN, facilita ordenação e agrupamento, e torna as exportações mais simples.

**Índice único** em `(employee_id, date)` garante 1 registro por funcionário por dia no nível do banco, além da validação no código.

### Regras de negócio — onde estão

Toda a lógica de negócio está centralizada em `app/Services/WorkLogService.php`:

- **`clock(Employee $employee)`** — identifica o próximo campo a preencher (`nextAction()`) e registra `now()`. Lança `RuntimeException` se a jornada já está completa.
- **`calculateMinutes(WorkLog $log)`** — implementa a fórmula do desafio: `(clock_out - clock_in) - (lunch_in - lunch_out)` e calcula horas extras (base: 480min / 8h).
- **`recalculate(WorkLog $log)`** — recalcula após edição pelo gestor.

A sequência **Entrada → Saída almoço → Retorno → Saída** é garantida pelo método `nextAction()` no model `WorkLog`, que inspeciona os campos em ordem e retorna o próximo campo vazio. Não é possível pular etapas.

### Controle de acesso

Dois papéis gerenciados pelo `RoleMiddleware`:

- `role:hr_manager` — acesso às rotas de gestão (CRUD funcionários, todos os registros, exportações)
- `role:employee` — acesso apenas ao próprio ponto e histórico

O middleware é registrado como alias `role` no `bootstrap/app.php` do Laravel 11.

### AJAX para registro de ponto

O botão de ponto (`#clock-btn`) faz um `POST` via `fetch()` para `/work-log/clock`. O servidor retorna JSON com o estado atualizado (próxima ação, horários registrados, horas trabalhadas). O JavaScript atualiza a timeline e o badge de status sem recarregar a página.

### Organização do projeto

```
app/
  Http/
    Controllers/
      AuthController.php      — Login, registro, logout
      DashboardController.php — Redireciona para view correta por role
      EmployeeController.php  — CRUD de funcionários
      WorkLogController.php   — Ponto (AJAX), listagem, edição, exportações
    Middleware/
      RoleMiddleware.php      — Controle de acesso por perfil
  Models/
    Role.php, User.php, Employee.php, WorkLog.php
  Services/
    WorkLogService.php        — Toda a lógica de negócio de jornada

resources/views/
  layouts/app.blade.php       — Layout principal com sidebar
  auth/                       — Login e registro
  dashboard/                  — Manager e Employee separados
  employees/                  — CRUD completo
  work-logs/                  — Listagem, histórico, PDF

database/
  migrations/                 — 4 migrations em ordem
  seeders/DatabaseSeeder.php  — Gestor + 5 funcionários + 7 dias de histórico
```

### Diferenciais implementados

- **AJAX** — Registro de ponto sem recarregar a página, com atualização da timeline em tempo real
- **Horas extras** — Calculadas automaticamente (base 8h/dia), exibidas no dashboard e histórico
- **Exportação CSV** — Via `league/csv`, com filtros da URL atual
- **Exportação PDF** — Via `barryvdh/laravel-dompdf`, orientação landscape
- **Dashboard avançado** — Métricas de presença, horas extras totais, ranking de funcionários no mês
- **Edição de registros** — Gestor pode editar qualquer campo via modal, horas recalculadas automaticamente
- **Filtros nas listagens** — Por funcionário, período e status

---

## Critérios atendidos

| Critério | Status |
|---|---|
| Modelagem de banco de dados | ✅ 4 tabelas com relacionamentos e índices corretos |
| Regras de negócio | ✅ Isoladas no Service, sequência garantida |
| Organização de código | ✅ MVC + Service Layer |
| Autenticação | ✅ Sistema próprio com sessão |
| Cadastro de funcionários | ✅ CRUD completo |
| Registro de ponto (4 etapas) | ✅ Com validação de sequência |
| Cálculo de horas | ✅ Fórmula do desafio implementada |
| Dashboard gestor | ✅ Com métricas da equipe |
| Dashboard funcionário | ✅ Com clock widget interativo |
| Exportação CSV/PDF | ✅ Ambos implementados |
| AJAX | ✅ Ponto sem recarregar página |
| Horas extras | ✅ Por dia e mensal |
| Edição pelo gestor | ✅ Modal com recálculo automático |
