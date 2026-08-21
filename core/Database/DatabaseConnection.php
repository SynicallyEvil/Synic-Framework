<?php

namespace Synic\Core\Database;

use PDO;

/** Thin PDO wrapper providing prepared queries, transactions, and query builder access. */
final class DatabaseConnection
{
    public function __construct(private PDO $pdo) {}
    public function pdo():PDO{return $this->pdo;}
    public function query(string $sql,array $bindings=[]):array{$stmt=$this->pdo->prepare($sql);$stmt->execute($bindings);return $stmt->fetchAll(PDO::FETCH_ASSOC);}
    public function execute(string $sql,array $bindings=[]):int{$stmt=$this->pdo->prepare($sql);$stmt->execute($bindings);return $stmt->rowCount();}
    public function lastInsertId(?string $name=null):int|string{$id=$this->pdo->lastInsertId($name);return ctype_digit((string)$id)?(int)$id:$id;}
    public function table(string $table):QueryBuilder{return new QueryBuilder($this,$table);}
    public function beginTransaction():bool{return $this->pdo->beginTransaction();} public function commit():bool{return $this->pdo->commit();} public function rollBack():bool{return $this->pdo->rollBack();}
    public function transaction(callable $callback):mixed{$this->beginTransaction();try{$result=$callback($this);$this->commit();return $result;}catch(\Throwable $e){if($this->pdo->inTransaction())$this->rollBack();throw $e;}}
}
