<?php

namespace Synic\Packages\Auth;

/** RFC 6238-compatible TOTP helper with no external dependency. */
final class Totp
{
    public static function secret(int $bytes=20): string { return self::base32Encode(random_bytes($bytes)); }
    public static function code(string $secret, ?int $time=null, int $digits=6, int $period=30): string { $counter=intdiv($time??time(),$period); $key=self::base32Decode($secret); $bin=pack('N*',0).pack('N*',$counter); $hash=hash_hmac('sha1',$bin,$key,true); $offset=ord($hash[19])&0xf; $value=((ord($hash[$offset])&0x7f)<<24)|((ord($hash[$offset+1])&0xff)<<16)|((ord($hash[$offset+2])&0xff)<<8)|(ord($hash[$offset+3])&0xff); return str_pad((string)($value%(10**$digits)),$digits,'0',STR_PAD_LEFT); }
    public static function verify(string $secret,string $code,int $window=1,?int $time=null):bool { $time??=time(); for($i=-$window;$i<=$window;$i++) if(hash_equals(self::code($secret,$time+$i*30),$code)) return true; return false; }
    private static function base32Encode(string $data): string { $alphabet='ABCDEFGHIJKLMNOPQRSTUVWXYZ234567'; $bits=''; foreach(str_split($data) as $c)$bits.=str_pad(decbin(ord($c)),8,'0',STR_PAD_LEFT); $out=''; foreach(str_split($bits,5) as $chunk){$chunk=str_pad($chunk,5,'0');$out.=$alphabet[bindec($chunk)];} return $out; }
    private static function base32Decode(string $data): string { $alphabet='ABCDEFGHIJKLMNOPQRSTUVWXYZ234567'; $bits=''; foreach(str_split(strtoupper(preg_replace('/[^A-Z2-7]/i','',$data))) as $c){$p=strpos($alphabet,$c); if($p===false) continue; $bits.=str_pad(decbin($p),5,'0',STR_PAD_LEFT);} $out=''; foreach(str_split($bits,8) as $chunk) if(strlen($chunk)===8)$out.=chr(bindec($chunk)); return $out; }
}
