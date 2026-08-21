<?php
namespace Synic\Packages\Api;
/** Base JSON resource. Extend and override toArray() to control public API output. */
abstract class ApiResource implements \JsonSerializable { public function __construct(protected mixed $resource) {} public function toArray(): array {return is_array($this->resource)?$this->resource:get_object_vars($this->resource);} public function jsonSerialize(): array {return $this->toArray();} }
