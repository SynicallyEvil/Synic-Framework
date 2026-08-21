<?php

namespace App\Controllers;

use App\Services\Greeter;
use Synic\Core\Http\Request;

/** Test/demo controller showing DI, views, request access, and JSON. */
final class HomeController
{
    public function __construct(private Greeter $greeter) {}

    public function index()
    {
        return view('home', [
            'title' => 'Synic Framework',
            'message' => $this->greeter->greet('developer'),
        ]);
    }

    public function hello(Request $request, string $name)
    {
        return json([
            'framework' => 'Synic',
            'hello' => $name,
            'query' => $request->all(),
        ]);
    }
}
