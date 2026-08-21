<?php

namespace App\Live;

use Synic\Packages\Frontend\Live\Attributes\LiveAction;
use Synic\Packages\Frontend\Live\LiveComponent;

/** Example interactive component used by the diagnostics suite. */
final class Counter extends LiveComponent
{
    public int $count = 0;
    public string $message = 'Synic Live is connected.';

    protected function rules(): array { return ['message'=>'max:80']; }

    #[LiveAction]
    public function increment(): void { $this->count++; $this->emit('counter:changed',['count'=>$this->count]); }
    #[LiveAction]
    public function decrement(): void { $this->count--; $this->emit('counter:changed',['count'=>$this->count]); }
    #[LiveAction]
    public function reset(): void { $this->count = 0; $this->emit('counter:changed',['count'=>0]); }
    #[LiveAction]
    public function setMessage(): void { /* data-syn-model already synchronized state */ }

    public function view(): string { return 'components.counter'; }
}
