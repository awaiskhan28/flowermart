<?php

namespace App\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

class ActiveCategoryScope implements Scope
{
    public function apply(Builder $builder, Model $model)
    {
        $builder->whereHas('product_category.category', function ($q) {
            $q->where('active', 1)->where('deleted', 0);
        });
    }
}
