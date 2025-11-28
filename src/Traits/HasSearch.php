<?php

declare(strict_types=1);

namespace Soliudeen999\QueryFilter\Traits;

use Illuminate\Database\Eloquent\Builder;
use Exception;
trait HasSearch
{
    public function scopeSearch(Builder $query, $keyword = null): Builder
    {
        $keyword ??= request('search');

        if (is_null($keyword)) {
            return $query;
        }

        if (! property_exists(static::class, 'searchables')) {
            throw new Exception('$searchables property not defined in this model');
        }

        $searchables = $this->searchables;

        if (! empty($searchables)) {
            throw new Exception('$searchable property value should be an array with at least one on field name');
        }

        // Making sure that the orWhere methods are inside one where
        $query->where(function ($q) use ($keyword, $searchables): void {

            $firstColumn = array_shift($searchables);

            $q->where($firstColumn, 'like', '%' . $keyword . '%');

            if(count($searchables) > 0){
                foreach ($searchables as $column) {
                    $q->orWhere($column, 'like', '%' . $keyword . '%');
                }
            }
        });

        return $query;
    }
}