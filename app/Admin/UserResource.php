<?php

namespace App\Admin;

use App\Models\User;
use Synic\Packages\Admin\AdminField;
use Synic\Packages\Admin\AdminResource;

/** Example Admin resource with search, sorting, forms, and validation metadata. */
final class UserResource extends AdminResource
{
    protected string $model = User::class;

    public function fields(): array
    {
        return [
            AdminField::make('id')->readonly(),
            AdminField::make('name')->rules('required','min:2','max:100'),
            AdminField::make('email', 'Email address', 'email')->rules('required','email','max:255'),
            AdminField::make('password', 'Password', 'password')->searchable(false)->sortable(false)->onlyOnForms(),
        ];
    }
}
