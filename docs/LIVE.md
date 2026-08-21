# Synic Live

Synic Live provides server-driven interactivity without requiring a full SPA. PHP owns component state and rendering; a small browser bridge sends explicit actions and model updates back to Synic.

The implementation includes:

- signed server state
- explicit `#[LiveAction]` RPC exposure
- two-way `data-syn-model` binding
- loading states
- server-side validation
- CSRF protection
- browser events
- typed public-property coercion

## Create a component

```php
use Synic\Packages\Frontend\Live\Attributes\LiveAction;
use Synic\Packages\Frontend\Live\LiveComponent;

final class Counter extends LiveComponent
{
    public int $count = 0;
    public string $message = 'Ready';

    protected function rules(): array
    {
        return [
            'message' => 'max:80',
        ];
    }

    #[LiveAction]
    public function increment(): void
    {
        $this->count++;
        $this->emit('counter:changed', [
            'count' => $this->count,
        ]);
    }

    public function view(): string
    {
        return 'components.counter';
    }
}
```

Only methods marked with `#[LiveAction]` can be invoked by a browser request. Ordinary public methods such as `render()` are rejected.

## Component template

```php
<div>
    <input
        data-syn-model="message"
        value="<?= htmlspecialchars($message) ?>"
    >

    <button data-syn-action="increment">+1</button>

    <span data-syn-loading>
        Updating...
    </span>

    <strong><?= (int) $count ?></strong>
</div>
```

When an action is sent, all `data-syn-model` inputs inside the component root are included as property updates before the action runs.

To synchronize a model immediately when its `change` event fires:

```html
<input
    data-syn-model="message"
    data-syn-model-live
>
```

## Render the Live root

The diagnostics page demonstrates the full root element:

```php
<div
    data-syn-live-endpoint="<?= route('live.dispatch') ?>"
    data-syn-component="counter"
    data-syn-state='<?= htmlspecialchars(json_encode($snapshot['state']), ENT_QUOTES) ?>'
    data-syn-signature="<?= htmlspecialchars($snapshot['signature']) ?>"
    data-syn-csrf="<?= htmlspecialchars(csrf_token()) ?>"
>
    <?= $snapshot['html'] ?>
</div>

<script src="<?= asset('synic-live.js') ?>"></script>
```

## Why state is signed

The browser receives public state plus an HMAC signature. On every request, Synic verifies the old state before hydrating the PHP component.

This prevents a browser from modifying signed state and simply submitting the changed payload as trusted state.

Use a strong production application key:

```bash
php synic install:key
```

## CSRF protection

The Live browser bridge sends the component's token in the `X-CSRF-TOKEN` header. The Live route uses both session and CSRF middleware:

```php
$router->post('/_synic/live', ...)
    ->middleware(['session', 'csrf']);
```

`VerifyCsrf` accepts both normal form `_token` values and the `X-CSRF-TOKEN` header.

## Loading states

Anything with `data-syn-loading` is hidden until a Live request starts:

```html
<span data-syn-loading>Saving...</span>
```

Action buttons are disabled while the request is in progress.

## Validation

Use normal Synic validation rules:

```php
protected function rules(): array
{
    return [
        'email' => 'required|email|max:255',
        'name' => 'required|min:2|max:100',
    ];
}
```

Model updates are validated before actions run. Validation failures return HTTP 422 JSON instead of mutating the component through the requested action.

## Property update hooks

A component can react to synchronized values:

```php
public function updated(string $property, mixed $value): void
{
    // Called after any public property is synchronized.
}
```

Or a property-specific hook:

```php
public function updatedSearch(string $value): void
{
    // Called after the public $search property changes.
}
```

## Browser events

PHP:

```php
$this->emit('user:saved', [
    'id' => $user->id,
]);
```

JavaScript:

```js
document.addEventListener('user:saved', (event) => {
  console.log(event.detail.id);
});
```

Synic also emits `synic:live-updated` after successful snapshots and `synic:live-error` for failures.

## Security boundary

Synic Live is not a license to trust public properties for authorization. Signed state prevents unauthorized state tampering in transit; application authorization must still be checked inside actions that modify sensitive resources.
