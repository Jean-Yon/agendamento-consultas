# 📅 API de Agendamento de Consultas

API RESTful construída com **Laravel 11 + Sanctum** para gerenciar agendamentos de consultas médicas.

---

## 🚀 Como rodar o projeto do zero

### Pré-requisitos
- PHP >= 8.2
- Composer
- MySQL (ou SQLite para testes rápidos)

### Passo a passo

```bash
# 1. Clone ou extraia o projeto e entre na pasta
cd agendamento-consultas

# 2. Instale as dependências
composer install

# 3. Copie o arquivo de ambiente
cp .env.example .env

# 4. Gere a chave da aplicação
php artisan key:generate

# 5. Configure o banco no .env
#    Edite as linhas abaixo com seus dados:
#    DB_DATABASE=agendamento_consultas
#    DB_USERNAME=root
#    DB_PASSWORD=sua_senha

# 6. Crie o banco de dados no MySQL
mysql -u root -p -e "CREATE DATABASE agendamento_consultas CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# 7. Rode as migrations
php artisan migrate

# 8. (Opcional) Popule com dados de exemplo
php artisan db:seed

# 9. Suba o servidor
php artisan serve
```

A API estará disponível em: **http://localhost:8000/api**

---

## 💡 Dica: usar SQLite (sem instalar MySQL)

Edite o `.env`:
```
DB_CONNECTION=sqlite
```

Crie o arquivo do banco:
```bash
touch database/database.sqlite
php artisan migrate
php artisan db:seed
```

---

## 📁 Estrutura do Projeto

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── AuthController.php          ← register, login, logout
│   │   ├── ProfessionalController.php  ← index, store, show
│   │   └── AppointmentController.php  ← index, store, show, cancel
│   ├── Requests/
│   │   ├── RegisterRequest.php
│   │   ├── LoginRequest.php
│   │   ├── StoreProfessionalRequest.php
│   │   └── StoreAppointmentRequest.php
│   └── Resources/
│       ├── ProfessionalResource.php
│       └── AppointmentResource.php
├── Models/
│   ├── User.php
│   ├── Professional.php
│   └── Appointment.php
database/migrations/
│   ├── ..._create_users_table.php
│   ├── ..._create_professionals_table.php
│   ├── ..._create_appointments_table.php
│   └── ..._create_personal_access_tokens_table.php
routes/
│   └── api.php
```

---

## 🗺️ Endpoints

### Públicas
| Método | Endpoint       | Descrição         |
|--------|----------------|-------------------|
| POST   | /api/register  | Cadastrar usuário |
| POST   | /api/login     | Login             |

### Protegidas — `Authorization: Bearer {token}`
| Método | Endpoint                          | Descrição                       |
|--------|-----------------------------------|---------------------------------|
| POST   | /api/logout                       | Logout                          |
| GET    | /api/professionals                | Listar profissionais            |
| POST   | /api/professionals                | Cadastrar profissional          |
| GET    | /api/professionals/{id}           | Detalhar profissional           |
| GET    | /api/appointments                 | Listar agendamentos do usuário  |
| POST   | /api/appointments                 | Criar agendamento               |
| GET    | /api/appointments/{id}            | Detalhar agendamento            |
| PATCH  | /api/appointments/{id}/cancel     | Cancelar agendamento            |

### Filtros em GET /api/appointments
```
?date=2025-06-15
?professional_id=1
?date=2025-06-15&professional_id=1
```

---

## 🧪 Testando com Postman

1. Abra o Postman
2. Clique em **Import**
3. Selecione o arquivo `Agendamento-Consultas.postman_collection.json`
4. Rode **Register** ou **Login** — o token é salvo automaticamente
5. Todas as rotas protegidas já usam o token via variável `{{token}}`

---

## 📐 Regras de Negócio

| Regra | Implementação |
|---|---|
| Sem datas passadas | `after_or_equal:today` no `StoreAppointmentRequest` |
| Sem conflito de horário | Query em `AppointmentController@store` |
| Usuário vê só seus agendamentos | `where('user_id', auth()->id())` |
| Só cancela `scheduled` | Verificação de status no `cancel()` |
| Rotas protegidas | `middleware('auth:sanctum')` |
| JSON padronizado | `{ success, message, data }` em todas as respostas |

---

## 📦 Dados do Seeder (após `php artisan db:seed`)

**Usuário de teste:**
- Email: `paciente@teste.com`
- Senha: `123456`

**Profissionais criados:**
- Dr. Carlos Souza — Cardiologia
- Dra. Ana Lima — Dermatologia
- Dr. Pedro Alves — Ortopedia
- Dra. Mariana Costa — Pediatria
- Dr. Ricardo Santos — Clínico Geral
