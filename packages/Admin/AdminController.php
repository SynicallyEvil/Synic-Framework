<?php

namespace Synic\Packages\Admin;

use Synic\Core\Http\Request;
use Synic\Core\Http\Response;
use Synic\Packages\Auth\AuthManager;

/** Generic CRUD controller for registered Admin resources. */
final class AdminController
{
    public function __construct(private AdminRegistry $registry, private AdminRenderer $renderer, private ?AuthManager $auth = null) {}

    private function resource(string $resource): AdminResource
    {
        $instance = $this->registry->get($resource);
        if (!$instance) throw new \InvalidArgumentException('Unknown admin resource.');
        return $instance;
    }

    private function user(): mixed { return $this->auth?->user(); }
    public function index(): Response { return response($this->renderer->index($this->registry)); }
    public function show(Request $request, string $resource): Response { $r=$this->resource($resource); if(!$r->can('viewAny',$this->user())) return response('<h1>403</h1>',403); return response($this->renderer->table($r,$request->all())); }
    public function create(string $resource): Response { $r=$this->resource($resource); if(!$r->can('create',$this->user())) return response('<h1>403</h1>',403); return response($this->renderer->form($r,"/admin/{$resource}",null,'POST')); }
    public function store(Request $request,string $resource): Response { $r=$this->resource($resource); $record=$r->createRecord($request->all(),$this->user()); return redirect("/admin/{$resource}/".$record->getKey().'/edit'); }
    public function edit(string $resource,string $id): Response { $r=$this->resource($resource); $record=$r->find($id); if(!$record)return response('<h1>404</h1>',404); if(!$r->can('update',$this->user(),$record))return response('<h1>403</h1>',403); return response($this->renderer->form($r,"/admin/{$resource}/{$id}",$record,'PATCH')); }
    public function update(Request $request,string $resource,string $id): Response { $r=$this->resource($resource); $record=$r->find($id); if(!$record)return response('<h1>404</h1>',404); $r->updateRecord($record,$request->all(),$this->user()); return redirect("/admin/{$resource}/{$id}/edit"); }
    public function destroy(string $resource,string $id): Response { $r=$this->resource($resource); $record=$r->find($id); if(!$record)return response('<h1>404</h1>',404); $r->deleteRecord($record,$this->user()); return redirect("/admin/{$resource}"); }
}
