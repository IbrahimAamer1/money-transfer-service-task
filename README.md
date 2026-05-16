# Money Transfer Service

A minimal Laravel backend that models a simplified fintech core: users, accounts, atomic money transfers, and an immutable transaction ledger. Built as a technical assessment deliverable.

---
Design and implement a backend service in **PHP (Laravel)** that supports money transfers between accounts. The assessment evaluates:

| Area | What is demonstrated |
|------|----------------------|
| Backend design | Layered Laravel structure (controllers → services → repositories) |
| Data modeling | Relational schema with clear ownership and ledger entries |
| Transactional thinking | Atomic transfers, row locking, balance consistency |
| API design | RESTful JSON endpoints with validation and consistent responses |
| Code organization | Repository pattern, separated business logic from persistence |

No frontend or third-party payment integrations are required.


---

## Database Design (ERD)

### Entity Relationship Diagram

```mermaid
erDiagram
    users ||--o{ accounts : owns
    accounts ||--o{ transfers : "from (source)"
    accounts ||--o{ transfers : "to (destination)"
    transfers ||--|{ transactions : generates
    accounts ||--o{ transactions : "ledger entry"
```


## API Reference

Base URL (local Laragon example): `http://localhost/money-transfer-service/public/api`

All endpoints accept and return `application/json`.

### Postman Collection

Import [`money-transfer-service.postman_collection.json`](./money-transfer-service.postman_collection.json) into Postman. It includes:

- Create user
- Get user (with accounts)
- Create account
- Get transaction history
- Transfer money (success, insufficient balance, same account, idempotent replay)

Update the `base_url` collection variable if your local URL differs.

---

## Project Structure

```
app/
├── Enums/                    # TransferStatus, TransactionType
├── Exceptions/               # InsufficientBalanceException, SameAccountTransferException
├── Http/
│   ├── Controllers/          # Thin controllers — delegate to services/repositories
│   ├── Requests/             # Form request validation
│   └── Resources/            # JSON API transformers
├── Models/                   # User, Account, Transfer, Transaction
├── Repositories/
│   ├── Contracts/            # Repository interfaces
│   └── *.php                 # Eloquent implementations
├── Services/
│   └── TransferService.php   # Transfer business logic (atomicity, locking, ledger)
database/migrations/          # Schema: users, accounts, transfers, transactions
routes/api.php                # API route definitions
```

**Repository pattern** — Controllers and `TransferService` depend on interfaces (`AccountRepositoryInterface`, etc.). Concrete Eloquent repositories are bound in `AppServiceProvider`. Business rules live in `TransferService`; persistence details stay in repositories.

**Transfer flow** (simplified):

```
POST /transfers
  → TransferRequest (validation)
  → TransferController
  → TransferService::transfer()
       → idempotency check
       → DB::transaction
            → lock accounts (FOR UPDATE)
            → verify balance
            → update balances
            → mark transfer completed
            → create debit + credit transactions
```

---

## Getting Started

### Prerequisites

- PHP 8.2+
- Composer
- MySQL / MariaDB, or SQLite (default in `.env.example`)

### Installation

```bash
cd money-transfer-service
composer install
cp .env.example .env
php artisan key:generate
```

**SQLite (quickest local setup)**

```bash
touch database/database.sqlite
# Ensure .env has: DB_CONNECTION=sqlite
php artisan migrate
```

**MySQL (e.g. Laragon)**

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=money_transfer_service
DB_USERNAME=root
DB_PASSWORD=
```

```bash
php artisan migrate
```

### Run the API

Point your web server document root at `public/`, or use Laravel’s built-in server:

```bash
php artisan serve
# API base: http://127.0.0.1:8000/api
```

### Quick manual test

1. `POST /api/users` — create a user  
2. `POST /api/accounts` — create two accounts (same or different users)  
3. `POST /api/transfers` — move funds between accounts  
4. `GET /api/accounts/{id}/transactions` — verify debit/credit history  

---

## Deliverables Checklist

| Deliverable | Location |
|-------------|----------|
| Database schema (migrations) | `database/migrations/` |
| ERD & design notes | This README |
| Postman collection | `money-transfer-service.postman_collection.json` |
| Laravel codebase | `app/`, `routes/api.php` |
| Repository pattern | `app/Repositories/` + `AppServiceProvider` |

---

## License

MIT (Laravel framework default).
