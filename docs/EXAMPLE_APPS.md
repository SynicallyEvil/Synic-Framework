# Example applications

The `examples/` directory contains deliberately small architecture recipes. They are not separate framework copies; they show how a real application should keep domain code outside Synic internals.

## Blog

Demonstrates model/controller/routes/view organization, CRUD boundaries, validation, and optional Admin management.

## API service

Demonstrates named API routes, JSON resources, authentication middleware, rate limiting, and generated TypeScript clients.

## Admin-backed application

Demonstrates an application model exposed through a Synic Admin resource while keeping Admin disabled until auth is configured.

Copy ideas from these examples into `app/`, `routes/`, and `resources/`; do not copy or fork `core/` to customize application behavior.
