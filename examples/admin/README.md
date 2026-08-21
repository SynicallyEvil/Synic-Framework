# Admin example

Keep Admin disabled until authentication is configured:

```dotenv
ADMIN_ENABLED=false
```

Create a resource with `php synic make:admin Post`, configure fields and authorization, then enable Admin in a staging environment. Production write routes should retain `session`, `csrf`, and `auth` middleware.
