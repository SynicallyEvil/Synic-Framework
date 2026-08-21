# Blog example

Suggested flow:

```text
GET /posts -> PostController@index -> Post query -> posts/index view
GET /posts/{id} -> PostController@show -> Post::find() -> posts/show view
POST /posts -> validation + CSRF + auth -> PostController@store
```

Use Synic's query builder or ORM for posts and relationships, `view()` for server rendering, named routes for links, and AdminResource if editors should manage posts in Synic Admin.

Do not put SQL or authorization logic directly in templates. State-changing routes should use session/CSRF and authorization middleware.
