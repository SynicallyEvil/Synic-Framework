<?php
namespace Synic\Packages\Security;
use Synic\Packages\Performance\FileCache;
/** Basic fixed-window limiter. Redis adapters can replace the backing cache for distributed apps. */
final class RateLimiter { public function __construct(private FileCache $cache){} public function attempt(string $key,int $max,int $seconds):bool{$bucket='rate:'.$key;$data=$this->cache->get($bucket,['count'=>0,'reset'=>time()+$seconds]);if(($data['reset']??0)<=time())$data=['count'=>0,'reset'=>time()+$seconds];if($data['count']>=$max)return false;$data['count']++;$this->cache->put($bucket,$data,max(1,$data['reset']-time()));return true;} }
