<?php

namespace Modules\RolePermission\Repositories;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Traits\ForwardsCalls;

/**
 * @method static static where(string $column, mixed $operator = null, mixed $value = null)
 * @method static static orWhere(string $column, mixed $operator = null, mixed $value = null)
 * @method static static whereIn(string $column, array $values)
 * @method static static whereHas(string $relation, \Closure $callback)
 * @method static static with(array|string $relations)
 * @method static \Illuminate\Support\Collection get(array|string $columns = ['*'])
 * @method static \Illuminate\Database\Eloquent\Model|null first()
 * @method static bool exists()
 * @method static int count()
 * @method static static orderBy(string $column, string $direction = 'asc')
 * @method static Collection pluck(string $column, string $key = null)
 * @method static mixed value($column)
 * @method static int upsert(array $values , array|string $uniqueBy ,array|null $update)
 */

abstract class AbstractRepository
{
    use ForwardsCalls;

    protected Model $model;
    protected Builder $query;
    protected array $terminalMethods = [
        'get',
        'first',
        'exists',
        'count',
        'pluck',
        'findOrFail',
        'find',
        'all',
        'max',
        'min',
        'avg',
        'sum',
        'value',
        'updateOrCreate',
        'update',
        'upsert',
    ];

    public function __construct(Model $model)
    {
        $this->model = $model;
        $this->query = $this->model->newQuery();
    }

    public function __call($method, $parameters)
    {
        $result = $this->forwardCallTo($this->query, $method, $parameters);

        if ($result instanceof Builder) {
            $this->query = $result;
            return $this;
        }

        if (in_array($method, $this->terminalMethods)) {
            $this->resetQuery();
        }

        return $result;
    }

    protected function builder(): Builder
    {
        return $this->model->newQuery();
    }

    protected function resetQuery(): void
    {
        $this->query = $this->builder();
    }

    /**
     *
     * @param Model $model
     * @param array $data
     * @return Model
     */
    public function update($model, $data)
    {
        $model->update($data);
        return $model;
    }
}
