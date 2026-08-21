<?php

namespace Synic\Packages\Frontend\Live;

use ReflectionMethod;
use ReflectionNamedType;
use ReflectionProperty;
use RuntimeException;
use Synic\Core\Support\Validator;
use Synic\Packages\Frontend\Components\Component;
use Synic\Packages\Frontend\Live\Attributes\LiveAction;

/**
 * Server-driven interactive component.
 *
 * Public properties form serializable state. Browser-callable methods must be
 * explicitly marked with #[LiveAction], preventing arbitrary public methods
 * from becoming remote procedure calls by accident.
 */
abstract class LiveComponent extends Component
{
    protected array $errors = [];
    protected array $events = [];

    /** @return array<string,mixed> */
    public function state(): array
    {
        $state = [];
        foreach ((new \ReflectionObject($this))->getProperties(ReflectionProperty::IS_PUBLIC) as $property) {
            if (!$property->isInitialized($this)) continue;
            $state[$property->getName()] = $property->getValue($this);
        }
        return $state;
    }

    public function hydrate(array $state): void
    {
        foreach ($state as $key => $value) $this->setPublicProperty((string)$key, $value, false);
    }

    /** Apply browser model-binding changes before an action runs. */
    public function sync(array $updates): void
    {
        foreach ($updates as $key => $value) $this->setPublicProperty((string)$key, $value, true);
        $this->validateState();
    }

    /** @param list<mixed> $arguments */
    public function dispatch(string $action, array $arguments = []): mixed
    {
        if ($action === '' || str_starts_with($action, '__') || !method_exists($this, $action)) throw new RuntimeException('Unknown live action.');
        $method = new ReflectionMethod($this, $action);
        if (!$method->isPublic() || $method->isStatic() || !$method->getAttributes(LiveAction::class)) throw new RuntimeException('Live action is not exposed.');
        $this->validateState();
        return $method->invokeArgs($this, $arguments);
    }

    /** Override with normal Synic validation rules for public state. */
    protected function rules(): array { return []; }

    protected function validateState(): void
    {
        $this->errors = [];
        try { if ($this->rules()) Validator::validate($this->state(), $this->rules()); }
        catch (\InvalidArgumentException $e) {
            $decoded = json_decode($e->getMessage(), true);
            $this->errors = is_array($decoded) ? $decoded : ['state'=>[$e->getMessage()]];
            throw $e;
        }
    }

    /** Emit a browser event after the response is applied. */
    protected function emit(string $name, array $detail = []): void { $this->events[] = ['name'=>$name,'detail'=>$detail]; }
    public function errors(): array { return $this->errors; }
    public function events(): array { return $this->events; }

    /** @return array{html:string,state:array<string,mixed>,errors:array,events:array} */
    public function snapshot(): array { return ['html'=>$this->render(),'state'=>$this->state(),'errors'=>$this->errors(),'events'=>$this->events()]; }

    private function setPublicProperty(string $name, mixed $value, bool $callUpdated): void
    {
        if (!property_exists($this, $name)) return;
        $property = new ReflectionProperty($this, $name);
        if (!$property->isPublic() || $property->isStatic()) return;
        $type = $property->getType();
        if ($type instanceof ReflectionNamedType && $type->isBuiltin()) $value = $this->coerce($value, $type->getName(), $type->allowsNull());
        $property->setValue($this, $value);
        if ($callUpdated) {
            $specific = 'updated'.str_replace(' ','',ucwords(str_replace(['-','_'],' ',$name)));
            if (method_exists($this,$specific)) $this->{$specific}($value);
            elseif (method_exists($this,'updated')) $this->updated($name,$value);
        }
    }

    private function coerce(mixed $value, string $type, bool $nullable): mixed
    {
        if ($value === null && $nullable) return null;
        return match($type) {
            'int' => (int)$value,
            'float' => (float)$value,
            'bool' => filter_var($value,FILTER_VALIDATE_BOOL,FILTER_NULL_ON_FAILURE) ?? false,
            'string' => (string)$value,
            'array' => is_array($value) ? $value : [$value],
            default => $value,
        };
    }
}
