<?php
namespace Synic\Packages\Api;
/** Small transport-neutral pagination envelope for APIs and views. */
final class Paginator implements \JsonSerializable { public function __construct(public array $items, public int $page, public int $perPage, public int $total){} public function jsonSerialize(): array {return ['data'=>$this->items,'meta'=>['page'=>$this->page,'per_page'=>$this->perPage,'total'=>$this->total,'pages'=>(int)ceil($this->total/max(1,$this->perPage))]];} }
