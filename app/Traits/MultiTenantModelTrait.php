<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

trait MultiTenantModelTrait
{
    public static function bootMultiTenantModelTrait()
    {
        if (! app()->runningInConsole() && auth()->check()) {
            $isAdmin = auth()->user()->roles->contains(1);
            static::creating(function ($model) use ($isAdmin) {
                // Prevent admin from setting his own id - admin entries are global.
                // If required, remove the surrounding IF condition and admins will act as users
                if (! $isAdmin) {
                    $model->created_by_id = auth()->id();
                }
            });
            if (! $isAdmin) {
                static::addGlobalScope('created_by_id', function (Builder $builder) {
                    /*$field = sprintf('%s.%s', $builder->getQuery()->from, 'created_by_id');

                    $builder->where($field, auth()->id())->orWhereNull($field);*/

                    $table = $builder->getQuery()->from;
                    $userId = auth()->id();

                    $builder->where(function ($q) use ($table, $userId) {
                        $q->where("{$table}.created_by_id", $userId)
                        ->orWhere("{$table}.assigned_to_user_id", $userId)
                        ->orWhereNull("{$table}.created_by_id");
                    });
                });
            }
        }
    }
}
