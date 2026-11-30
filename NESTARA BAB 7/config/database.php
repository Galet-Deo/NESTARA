<?php
declare(strict_types=1);
function db(): PDO {
 static $p=null; if($p) return $p;
 $host=getenv('NESTARA_DB_HOST')?:'127.0.0.1'; $name=getenv('NESTARA_DB_NAME')?:'nestara';
 $user=getenv('NESTARA_DB_USER')?:'root'; $pass=getenv('NESTARA_DB_PASS')?:'';
 return $p=new PDO("mysql:host=$host;dbname=$name;charset=utf8mb4",$user,$pass,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]);
}
function e($v):string{return htmlspecialchars((string)$v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
