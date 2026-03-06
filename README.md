## Dashboard System (DDD / CQRS / EDA)

This project is a minimal Symfony 6.4 application that demonstrates a **Dashboard** read model built with **Domain-Driven Design**, **CQRS**, **Event-Driven Architecture**, a simple **asynchronous processing abstraction**, an in‑memory **caching layer**, and **performance measurement**.

### Architecture Overview

- **Domain (DDD)**
  - `App\Domain\Dashboard\Entity\DashboardRow`: Domain entity representing one row in the dashboard table.
  - `App\Domain\Dashboard\Repository\DashboardRowRepository`: Abstraction for storing and reading dashboard rows.
  - `App\Domain\Dashboard\Event\DashboardRowImported`: Domain event emitted when a row is imported.
- **Application (CQRS)**
  - **Commands**
    - `ImportDashboardDataCommand` / `ImportDashboardDataHandler`: Import large dashboard datasets and publish `DashboardRowImported` events.
  - **Queries**
    - `GetDashboardPageQuery` / `GetDashboardPageHandler`: Optimized read model for fetching paged dashboard data.
  - **Async Abstraction**
    - `DomainEventBus` interface decouples event publication from handling and allows asynchronous processing.
- **Infrastructure**
  - **Persistence / Read Model**
    - `InMemoryDashboardRowRepository`: Seeds more than 100,000 `DashboardRow` records and supports efficient paging and sorting for the dashboard table.
  - **Caching Layer**
    - `InMemoryDashboardCache`: Simple in‑memory cache used by `GetDashboardPageHandler` to avoid repeated expensive reads of the same dashboard page.
  - **Event-Driven & Async**
    - `InMemoryDomainEventBus`: Queues domain events; they can be drained later, simulating asynchronous processing and enabling event‑driven workflows.
  - **Performance Measurement**
    - `PerformanceLogger`: Wraps an operation, measures execution time in milliseconds, and logs timing using `error_log`. `GetDashboardPageHandler` is executed through this component.
- **Delivery**
  - `DashboardController` exposes a `/dashboard` HTTP endpoint that returns paginated JSON data for the dashboard table.

### Dataset and Optimized Read Model

- The `InMemoryDashboardRowRepository` constructor seeds **120,000** dashboard rows by default, ensuring the dataset clearly exceeds 100,000 records.
- `GetDashboardPageHandler` uses:
  - Calculated offset/limit for paging.
  - Optional ordering (`id`, `name`, `value`, `createdAt`).
  - `InMemoryDashboardCache` to cache results per page/sort combination.
  - `PerformanceLogger` to time the read operation.

### Requirements

- **PHP**: 8.2+ //(For now I am using 8.1 in his project)
- **Composer**

### Setup Instructions

From the project root:

```bash
composer install
```

This will install Symfony and PHPUnit dependencies.

### Running the Project

Start the Symfony local server:

```bash
php -S 127.0.0.1:8000 -t public
```

Or, if you use the Symfony CLI:

```bash
symfony server:start
```

Then open:

```text
http://127.0.0.1:8000/dashboard
```

You can control paging and sorting with query parameters:

- `page` (default: 1)
- `pageSize` (default: 50, max: 1000)
- `orderBy` (one of `id`, `name`, `value`, `createdAt`)
- `direction` (`asc` or `desc`)

Example:

```text
http://127.0.0.1:8000/dashboard?page=2&pageSize=100&orderBy=value&direction=desc
```

The endpoint returns JSON with `page`, `pageSize`, `total` and `items` (table rows).

For browser:
http://127.0.0.1:8000/dashboard/html

### Running Unit Tests

Execute PHPUnit from the project root:

```bash
./vendor/bin/phpunit
```

The test suite includes:

- `InMemoryDashboardRowRepositoryTest`
  - Verifies that the repository starts with ≥ 100,000 records.
  - Verifies that paging returns the requested number of rows.
- `GetDashboardPageHandlerTest`
  - Verifies paging logic and mapping to the read model.
  - Verifies that repeated queries hit the in‑memory cache instead of the repository.

### Notes on Event-Driven and Async Design

- `ImportDashboardDataHandler` publishes a `DashboardRowImported` event for each imported row via the `DomainEventBus`.
- `InMemoryDomainEventBus` stores events in an internal queue that can be drained later, simulating asynchronous processing and demonstrating event-driven architecture patterns. In a production system this bus could be backed by a real message broker or Symfony Messenger.

