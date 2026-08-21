<?php
namespace Example\Api;
use Synic\Core\Http\Response;
final class ExampleApiController
{
    public function show(int $id): Response
    {
        return Response::json(['data'=>['id'=>$id,'type'=>'example']]);
    }
}
