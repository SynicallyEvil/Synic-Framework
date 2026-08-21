# API example

For headless applications, keep controllers focused on HTTP concerns and return JSON/API resources. Use named routes so Synic can generate TypeScript route helpers. Protect private routes with auth/token middleware and add rate limits appropriate to the endpoint.

Typical verification:

```bash
php synic frontend:routes
php synic frontend:types
php synic frontend:api
php synic test
```
