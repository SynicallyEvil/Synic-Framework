<?php

namespace Synic\Core\Routing;

use Closure;
use ReflectionFunction;
use ReflectionMethod;
use Synic\Core\Container;
use Synic\Core\Http\Request;
use Synic\Core\Http\Response;

/** Fast, dependency-free router with parameters, names, and middleware. */
final class Router
{
    /** @var Route[] */
    private array $routes = [];
    private array $middlewareAliases = [];

    public function __construct(private Container $container) {}

    public function get(string $path, mixed $handler): Route { return $this->add('GET', $path, $handler); }
    public function post(string $path, mixed $handler): Route { return $this->add('POST', $path, $handler); }
    public function put(string $path, mixed $handler): Route { return $this->add('PUT', $path, $handler); }
    public function patch(string $path, mixed $handler): Route { return $this->add('PATCH', $path, $handler); }
    public function delete(string $path, mixed $handler): Route { return $this->add('DELETE', $path, $handler); }
    public function add(string $method, string $path, mixed $handler): Route
    {
        $route = new Route(strtoupper($method), '/' . trim($path, '/'), $handler);
        $route->path = $route->path === '/' ? '/' : rtrim($route->path, '/');
        $route->handler = $handler;
        $this->routes[] = $route;
        return $route;
    }

    public function aliasMiddleware(string $alias, string $class): void { $this->middlewareAliases[$alias] = $class; }

    public function dispatch(Request $request): Response
    {
        foreach ($this->routes as $route) {
            if ($route->method !== $request->method()) continue;
            $pattern = preg_replace('#\{([A-Za-z_][A-Za-z0-9_]*)\}#', '(?P<$1>[^/]+)', $route->path);
            if (!preg_match('#^' . $pattern . '$#', $request->path(), $matches)) continue;
            $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
            $runner = fn() => $this->invoke($route->handler, $request, $params);
            foreach (array_reverse($route->middleware) as $middleware) {
                $class = $this->middlewareAliases[$middleware] ?? $middleware;
                $next = $runner;
                $runner = function () use ($class, $request, $next) {
                    $instance = $this->container->make($class);
                    return $instance->handle($request, $next);
                };
            }
            return $this->normalize($runner());
        }
        return new Response('<h1>404</h1><p>Route not found.</p>', 404);
    }

    private function invoke(mixed $handler, Request $request, array $params): mixed
    {
        if ($handler instanceof Closure) {
            return $this->invokeCallable($handler, $request, $params);
        }
        if (is_array($handler) && count($handler) === 2) {
            [$class, $method] = $handler;
            $object = is_object($class) ? $class : $this->container->make($class);
            return $this->invokeCallable([$object, $method], $request, $params);
        }
        if (is_string($handler) && class_exists($handler)) {
            $object = $this->container->make($handler);
            return $this->invokeCallable($object(...), $request, $params);
        }
        throw new \RuntimeException('Unsupported route handler.');
    }

    private function invokeCallable(callable $callable, Request $request, array $params): mixed
    {
        $reflection = is_array($callable) ? new ReflectionMethod($callable[0], $callable[1]) : new ReflectionFunction(Closure::fromCallable($callable));
        $args = [];
        foreach ($reflection->getParameters() as $parameter) {
            $type = $parameter->getType();
            if ($type instanceof \ReflectionNamedType && $type->getName() === Request::class) {
                $args[] = $request;
            } elseif (array_key_exists($parameter->getName(), $params)) {
                $args[] = $params[$parameter->getName()];
            } elseif ($type instanceof \ReflectionNamedType && !$type->isBuiltin()) {
                $args[] = $this->container->make($type->getName());
            } elseif ($parameter->isDefaultValueAvailable()) {
                $args[] = $parameter->getDefaultValue();
            } else {
                $args[] = null;
            }
        }
        return $callable(...$args);
    }

    private function normalize(mixed $result): Response
    {
        if ($result instanceof Response) return $result;
        if (is_array($result) || is_object($result)) return Response::json($result);
        return new Response((string)$result);
    }

    /** Build an application-relative path from a named route. */
    public function pathFor(string $name, array $parameters = []): string
    {
        foreach ($this->routes as $route) {
            if ($route->name !== $name) continue;
            $path = $route->path;
            foreach ($parameters as $key => $value) $path = str_replace('{' . $key . '}', rawurlencode((string)$value), $path);
            if (preg_match('#\{[A-Za-z_][A-Za-z0-9_]*\}#', $path, $match)) throw new \InvalidArgumentException("Missing route parameter {$match[0]} for route {$name}.");
            return $path;
        }
        throw new \InvalidArgumentException("Named route {$name} does not exist.");
    }

    /** Exposed for the route:list CLI command and tests. */
    public function routes(): array { return $this->routes; }
}
