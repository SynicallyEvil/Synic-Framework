<?php

namespace Synic\Core\Database;

/**
 * Fluent, dependency-free SQL query builder for common CRUD operations.
 * Identifier names are validated before interpolation; values remain bound.
 */
final class QueryBuilder
{
    private array $wheres=[],$bindings=[]; private ?string $order=null; private ?int $limit=null,$offset=null;
    public function __construct(private DatabaseConnection $connection, private string $table){$this->table=$this->identifier($table);}
    private function identifier(string $value):string{if(!preg_match('/^[A-Za-z_][A-Za-z0-9_.]*$/',$value))throw new \InvalidArgumentException("Unsafe SQL identifier: {$value}");return $value;}
    public function where(string $column,mixed $value,string $operator='='):self{$allowed=['=','!=','<>','>','>=','<','<=','LIKE','NOT LIKE'];$operator=strtoupper(trim($operator));if(!in_array($operator,$allowed,true))throw new \InvalidArgumentException('Unsupported where operator.');$this->wheres[]=$this->identifier($column)." {$operator} ?";$this->bindings[]=$value;return $this;}
    public function whereNull(string $column):self{$this->wheres[]=$this->identifier($column).' IS NULL';return $this;}
    public function whereNotNull(string $column):self{$this->wheres[]=$this->identifier($column).' IS NOT NULL';return $this;}
    public function whereIn(string $column,array $values):self{if(!$values){$this->wheres[]='1 = 0';return $this;}$this->wheres[]=$this->identifier($column).' IN ('.implode(',',array_fill(0,count($values),'?')).')';array_push($this->bindings,...array_values($values));return $this;}
    /** Add a grouped OR-LIKE search across multiple validated columns. */
    public function whereLikeAny(array $columns,string $term):self{if(!$columns)return $this;$parts=[];foreach($columns as $column){$parts[]=$this->identifier((string)$column).' LIKE ?';$this->bindings[]='%'.$term.'%';}$this->wheres[]='('.implode(' OR ',$parts).')';return $this;}
    public function orderBy(string $column,string $direction='asc'):self{$direction=strtolower($direction)==='desc'?'DESC':'ASC';$this->order=$this->identifier($column)." {$direction}";return $this;}
    public function limit(int $limit):self{$this->limit=max(0,$limit);return $this;}
    public function offset(int $offset):self{$this->offset=max(0,$offset);return $this;}
    public function get(array $columns=['*']):array{$safe=$columns===['*']?['*']:array_map(fn($c)=>$this->identifier($c),$columns);$sql='SELECT '.implode(', ',$safe)." FROM {$this->table}".$this->whereSql();if($this->order)$sql.=' ORDER BY '.$this->order;if($this->limit!==null)$sql.=' LIMIT '.$this->limit;if($this->offset!==null)$sql.=' OFFSET '.$this->offset;return $this->connection->query($sql,$this->bindings);}
    public function first(array $columns=['*']):?array{$rows=$this->limit(1)->get($columns);return $rows[0]??null;}
    public function count():int{$row=$this->connection->query('SELECT COUNT(*) AS aggregate FROM '.$this->table.$this->whereSql(),$this->bindings)[0]??[];return (int)($row['aggregate']??0);}
    public function exists():bool{return $this->count()>0;}
    public function insert(array $data):int{if(!$data)throw new \InvalidArgumentException('Insert data cannot be empty.');$columns=array_map(fn($c)=>$this->identifier($c),array_keys($data));$sql=sprintf('INSERT INTO %s (%s) VALUES (%s)',$this->table,implode(', ',$columns),implode(', ',array_fill(0,count($columns),'?')));return $this->connection->execute($sql,array_values($data));}
    public function insertGetId(array $data):int|string{$this->insert($data);return $this->connection->lastInsertId();}
    public function update(array $data):int{if(!$data)return 0;$sets=implode(', ',array_map(fn($c)=>$this->identifier($c).' = ?',array_keys($data)));return $this->connection->execute("UPDATE {$this->table} SET {$sets}".$this->whereSql(),[...array_values($data),...$this->bindings]);}
    public function delete():int{return $this->connection->execute("DELETE FROM {$this->table}".$this->whereSql(),$this->bindings);}
    public function paginate(int $page=1,int $perPage=15):array{$page=max(1,$page);$perPage=max(1,min(500,$perPage));$total=(clone $this)->count();$data=$this->limit($perPage)->offset(($page-1)*$perPage)->get();return ['data'=>$data,'page'=>$page,'per_page'=>$perPage,'total'=>$total,'last_page'=>(int)max(1,ceil($total/$perPage))];}
    private function whereSql():string{return $this->wheres?' WHERE '.implode(' AND ',$this->wheres):'';}
}
