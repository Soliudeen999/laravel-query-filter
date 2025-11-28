<?php

namespace Soliudeen999\QueryFilter\Tests;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Soliudeen999\QueryFilter\Traits\HasFilter;
use Soliudeen999\QueryFilter\Traits\HasSearch;

/**
 * @method static Builder filter(?array $filters = null)
 */
class TestModel extends Model
{
    use HasFilter;
    use HasSearch;

    protected $table = 'test_models';
    protected array $filterables = ['name', 'email', 'age'];
    protected array $searchables = ['name', 'email'];
}
