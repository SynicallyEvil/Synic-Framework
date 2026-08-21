<?php

namespace Synic\Packages\Auth;

/** Simple roles/permissions engine that can later be backed by database tables. */
final class PermissionManager
{
    private array $rolePermissions=[]; private array $userRoles=[];
    public function role(string $role,array $permissions):self{$this->rolePermissions[$role]=array_values(array_unique($permissions));return $this;}
    public function assign(int|string $userId,string ...$roles):self{$this->userRoles[(string)$userId]=array_values(array_unique([...(array)($this->userRoles[(string)$userId]??[]),...$roles]));return $this;}
    public function can(int|string $userId,string $permission):bool{foreach($this->userRoles[(string)$userId]??[] as $role) foreach($this->rolePermissions[$role]??[] as $allowed) if($allowed==='*'||$allowed===$permission||str_ends_with($allowed,'.*')&&str_starts_with($permission,substr($allowed,0,-1))) return true; return false;}
    public function roles(int|string $userId):array{return $this->userRoles[(string)$userId]??[];}
}
