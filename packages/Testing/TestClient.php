<?php

namespace Synic\Packages\Testing;

use Synic\Core\Application;
use Synic\Core\Http\Request;
use Synic\Core\Http\Response;

/** In-process HTTP test client: no web server or browser is required. */
final class TestClient
{
    public function __construct(private Application $app, private string $basePath='') {}
    public function get(string $path,array $query=[]):TestResponse{return $this->request('GET',$path,$query);}
    public function post(string $path,array $body=[]):TestResponse{return $this->request('POST',$path,[],$body);}
    public function request(string $method,string $path,array $query=[],array $body=[]):TestResponse{$request=new Request($method,$path,$query,$body,[],['REQUEST_URI'=>$this->basePath.$path,'SCRIPT_NAME'=>$this->basePath.'/public/index.php'],[],$this->basePath);return new TestResponse($this->app->handle($request));}
}

final class TestResponse
{
    public function __construct(public Response $response){}
    public function status(int $expected):bool{return $this->response->status===$expected;}
    public function contains(string $needle):bool{return str_contains($this->response->content,$needle);}
    public function json():array{return json_decode($this->response->content,true)?:[];}
    public function header(string $name):?string{return $this->response->headers[$name]??null;}
}
