# ChatApp

A private and group chatting application built with Laravel 13 and Hexagonal Architecture. Users can register, create conversations (private or group), send/edit/delete messages, and search conversations.

## Tech Stack

| Layer | Technology |
|---|---|
| Language | PHP 8.3+ |
| Framework | Laravel 13.8 |
| Database | SQLite (default), MySQL, PostgreSQL supported |
| Frontend | Blade templates + Tailwind CSS v4 |
| Testing | Pest PHP 5 |
| Build Tool | Vite 8 |
| Architecture | Hexagonal (Ports & Adapters) |

## Requirements

- PHP 8.3 or higher
- Composer
- Node.js + npm
- SQLite (default) or another supported database

## Installation

```bash
git clone <repository-url>
cd chatting-app

composer setup
```

The `composer setup` command runs:
1. `composer install` - Install PHP dependencies
2. Copy `.env.example` to `.env` (if not exists)
3. `php artisan key:generate` - Generate application key
4. `php artisan migrate --force` - Run database migrations
5. `npm install --ignore-scripts` - Install JS dependencies
6. `npm run build` - Build frontend assets

## Running the Application

```bash
composer dev
```

This starts three processes concurrently:
- **server** - Laravel development server at `http://localhost:8000`
- **queue** - Queue worker for background jobs
- **vite** - Vite dev server for frontend hot-reload

## Default Seed Data

The database seeder creates one test user:

| Field | Value |
|---|---|
| Name | Test User |
| Email | test@example.com |
| Password | password |

## Architecture

The application follows **Hexagonal Architecture (Ports & Adapters)** organized by bounded context. Dependencies flow inward: Controllers -> Flows -> Rules + Repositories.

```
app/
├── Auth/                          Authentication bounded context
│   ├── Adapter/                   Controllers + Eloquent implementations
│   ├── Port/                      Interfaces (contracts)
│   ├── Flow/                      Use cases / application services
│   └── Core/Rules/                Domain validation rules (business invariants)
│
├── Conversation/                  Conversation bounded context
│   ├── Adapter/
│   ├── Port/
│   ├── Flow/
│   └── Core/Rules/
│
├── Message/                       Message bounded context
│   ├── Adapter/
│   ├── Port/
│   ├── Flow/
│   └── Core/Rules/
│
├── Shared/Events/                 Cross-context events + event bus
├── Http/Controllers/              Base controller (unused - domain controllers live in Adapter/)
├── Models/                        Eloquent models
└── Providers/                     IoC container bindings
```

### Layers

| Layer | Responsibility | Location |
|---|---|---|
| **Port** | Interfaces defining contracts | `*/Port/*Interface.php` |
| **Adapter** | Controllers + Eloquent repository implementations | `*/Adapter/*` |
| **Flow** | Use cases / application services that orchestrate rules and repositories | `*/Flow/*` |
| **Core/Rules** | Domain validation rules enforcing business invariants | `*/Core/Rules/Can*.php` |
| **Shared** | Cross-cutting concerns: event bus, event DTOs | `Shared/Events/*` |

### Dependency Injection

All repository interfaces are bound to their Eloquent implementations in `AppServiceProvider::register()`:

```php
$this->app->bind(UserRepositoryInterface::class, EloquentUserRepository::class);
$this->app->bind(ConversationRepositoryInterface::class, EloquentConversationRepository::class);
$this->app->bind(MessageRepositoryInterface::class, EloquentMessageRepository::class);
$this->app->singleton(EventBusInterface::class, InProcessBus::class);
```

### Event System

The application uses a synchronous in-process event bus (`InProcessBus`) for MVP purposes. Events are dispatched within the same request lifecycle with no durability guarantee.

| Event | Dispatched When | Properties |
|---|---|---|
| `MessageSent` | After a message is saved | `messageId`, `conversationId`, `senderId`, `content`, `createdAt` |
| `ConversationCreated` | After a conversation is created and participants added | `conversationId`, `type`, `createdBy`, `participantIds`, `createdAt` |

## Database Schema

### `users`

| Column | Type | Notes |
|---|---|---|
| `id` | bigint (PK) | auto-increment |
| `name` | string | |
| `email` | string | unique |
| `password` | string | bcrypt hashed |
| `avatar_url` | string(500) | nullable |
| `is_online` | boolean | default: false |
| `last_seen_at` | timestamp | nullable |
| `created_at` / `updated_at` | timestamp | |

### `conversations`

| Column | Type | Notes |
|---|---|---|
| `id` | bigint (PK) | auto-increment |
| `type` | string(20) | `private` or `group` |
| `name` | string | nullable (required for groups) |
| `created_by` | foreignId | references `users(id)` |
| `created_at` / `updated_at` | timestamp | |

### `conversation_user` (pivot)

| Column | Type | Notes |
|---|---|---|
| `conversation_id` | foreignId | references `conversations(id)`, cascade delete |
| `user_id` | foreignId | references `users(id)`, cascade delete |
| `last_read_at` | timestamp | nullable |
| `joined_at` | timestamp | default: current timestamp |

Composite primary key: `(conversation_id, user_id)`

### `messages`

| Column | Type | Notes |
|---|---|---|
| `id` | bigint (PK) | auto-increment |
| `conversation_id` | foreignId | references `conversations(id)`, cascade delete |
| `user_id` | foreignId | references `users(id)` |
| `content` | text | |
| `type` | string(20) | default: `text` (also: `image`, `file`) |
| `edited_at` | timestamp | nullable |
| `deleted_at` | timestamp | nullable (soft delete) |
| `created_at` / `updated_at` | timestamp | |

Indexes: `(conversation_id, created_at)` composite, `user_id`

## Routes

### Public Routes

| Method | URI | Name | Description |
|---|---|---|---|
| GET | `/` | - | Welcome page |
| GET | `/register` | `register` | Registration form |
| POST | `/register` | - | Process registration |
| GET | `/login` | `login` | Login form |
| POST | `/login` | - | Process login |

### Authenticated Routes

| Method | URI | Name | Description |
|---|---|---|---|
| POST | `/logout` | `logout` | Logout user |
| GET | `/dashboard` | `dashboard` | User dashboard |
| GET | `/conversations` | `conversations.index` | List user's conversations |
| POST | `/conversations` | `conversations.store` | Create new conversation |
| GET | `/conversations/search` | `conversations.search` | Search conversations by name |
| GET | `/conversations/{id}` | `conversations.show` | View conversation + message form |

### Message API (JSON)

| Method | URI | Name | Description |
|---|---|---|---|
| GET | `/conversations/{id}/messages` | `messages.index` | List messages (JSON, limit 50) |
| POST | `/conversations/{id}/messages` | `messages.store` | Send a message (JSON, 201) |
| PUT | `/conversations/{id}/messages/{id}` | `messages.update` | Edit a message (JSON) |
| DELETE | `/conversations/{id}/messages/{id}` | `messages.destroy` | Soft-delete a message (JSON) |

## Business Rules

### Registration (`CanRegister`)

| Rule | Constraint |
|---|---|
| Name | Required, minimum 2 characters |
| Email | Required, valid format, unique in database |
| Password | Minimum 8 characters, at least 1 uppercase, 1 lowercase, 1 number |

### Login (`CanLogin`)

| Rule | Constraint |
|---|---|
| Email | Required, must exist in database |
| Password | Required, must match bcrypt hash |

### Conversation Creation (`CanCreateConversation`)

| Rule | Constraint |
|---|---|
| Type | Must be `private` or `group` |
| Private | Requires exactly 1 participant, participant cannot be creator, participant must exist |
| Group | Requires at least 1 participant |

### Message Sending (`CanSendMessage`)

| Rule | Constraint |
|---|---|
| Content | Required, non-empty (trimmed), maximum 5000 characters |
| Participation | User must be a participant in the conversation |

### Message Editing (`CanEditMessage`)

| Rule | Constraint |
|---|---|
| Ownership | User must be the message sender |
| Status | Message must not be soft-deleted |

### Message Deletion (`CanDeleteMessage`)

| Rule | Constraint |
|---|---|
| Ownership | User must be the message sender |
| Status | Message must not already be soft-deleted |

### Conversation Access (`CanAccessConversation`)

| Rule | Constraint |
|---|---|
| Existence | Conversation must exist |
| Participation | User must be a participant in the conversation |

## Models

### User

| Relationship | Type | Description |
|---|---|---|
| `conversations()` | HasMany | Conversations created by this user |
| `memberships()` | HasMany | ConversationUser pivot records |
| `participantConversations()` | HasManyThrough | Conversations this user participates in |
| `sentMessages()` | HasMany | Messages sent by this user |

### Conversation

| Relationship | Type | Description |
|---|---|---|
| `creator()` | BelongsTo | User who created the conversation |
| `users()` | BelongsToMany | Participating users (with pivot: `last_read_at`, `joined_at`) |
| `messages()` | HasMany | Messages in this conversation |

Helper methods: `isPrivate()`, `isGroup()`, `hasParticipant(int $userId)`

### Message

| Relationship | Type | Description |
|---|---|---|
| `conversation()` | BelongsTo | Conversation this message belongs to |
| `sender()` | BelongsTo | User who sent this message |

Uses `SoftDeletes`. Helper methods: `isEdited()`, `isDeleted()`, `isText()`

### ConversationUser (Pivot)

| Relationship | Type | Description |
|---|---|---|
| `conversation()` | BelongsTo | Parent conversation |
| `user()` | BelongsTo | Participating user |

## Testing

### Run All Tests

```bash
composer test
```

Or directly:

```bash
php artisan test
```

### Test Structure

```
tests/
├── Feature/
│   ├── Auth/
│   │   ├── RegisterTest.php        Registration flow (HTTP)
│   │   ├── LoginTest.php           Login flow (HTTP)
│   │   └── LogoutTest.php          Logout flow (HTTP)
│   ├── Conversation/
│   │   └── CreateConversationTest.php   Conversation creation + access (HTTP)
│   └── Message/
│       └── SendMessageTest.php     Message CRUD (HTTP)
│
├── Unit/
│   ├── Shared/
│   │   ├── ModelsTest.php          Model relationships + CRUD
│   │   └── EventBusTest.php        InProcessBus dispatch/subscribe
│   ├── Auth/
│   │   ├── Flow/
│   │   │   ├── RegisterUserTest.php    Registration use case
│   │   │   ├── LoginUserTest.php       Login use case
│   │   │   └── LogoutUserTest.php      Logout use case
│   │   └── Rules/
│   │       ├── CanRegisterTest.php     Registration business rules
│   │       └── CanLoginTest.php        Login business rules
│   └── Conversation/
│       └── Rules/
│           ├── CanCreateConversationTest.php  Conversation creation rules
│           └── CanAccessConversationTest.php  Conversation access rules
│
└── Httpie/                         Manual HTTP API tests
    ├── auth_test.sh
    ├── conversation_test.sh
    ├── message_test.sh
    └── e2e_test.sh
```

### Manual API Testing (HTTPie)

The `tests/Httpie/` directory contains shell scripts for manual API testing using [HTTPie](https://httpie.io/):

```bash
bash tests/Httpie/auth_test.sh
bash tests/Httpie/conversation_test.sh
bash tests/Httpie/message_test.sh
bash tests/Httpie/e2e_test.sh
```

These scripts demonstrate the full user flow: register -> create conversation -> send messages -> list messages.

## Known Limitations

1. **No real-time messaging** - Messages require page refresh; no WebSocket/Broadcasting implementation
2. **No frontend JavaScript** - `resources/js/app.js` is empty; the message form in `conversations/show.blade.php` does not consume the message API
3. **SQLite default** - Suitable for development/MVP; switch to MySQL/PostgreSQL for production
4. **In-process event bus** - No durability, no cross-server support; adequate for single-server deployment
5. **No API token authentication** - Session-based auth only; no Sanctum/Passport for mobile/API clients
6. **No file/image messaging** - Message type defaults to `text`; `image` and `file` types are defined but not implemented

## License

MIT
