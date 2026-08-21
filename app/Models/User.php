<?php

namespace App\Models;

use Synic\Core\Database\Model;

/** Example user model used by database, authentication, and Admin examples. */
final class User extends Model
{
    protected static string $table = 'users';
    protected static bool $timestamps = true;
    protected array $hidden = ['password'];
    protected array $casts = ['id'=>'int', 'active'=>'bool'];
}
