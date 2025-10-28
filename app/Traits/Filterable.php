<?php

namespace App\Traits;

trait Filterable
{
    public function scopeFilter($query, array $filters)
    {
        foreach ($filters as $key => $value) {
            if (!empty($value) && $this->isFillable($key)) {
                $query->where($key, 'like', "%{$value}%");
            }
        }
        return $query;
    }
}
