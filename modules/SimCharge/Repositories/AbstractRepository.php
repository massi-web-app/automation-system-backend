<?php

namespace Modules\SimCharge\Repositories;

use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Traits\ForwardsCalls;
use Modules\SimCharge\Filters\AbstractFilter;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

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
 * @method static mixed max(string $column)
 * @method static Model create(array $attributes)
 * @method static Collection pluck(string $column ,?string $key = null)
 * @method static static limit(int $value)
 * @method static static latest(?string $column = null)
 * @method static LengthAwarePaginator paginate(int|null|callable $perPage = null ,array|string $columns = ['*'])
 * @method static mixed sum(string $column)
 * @method static Collection all($columns = ['*'])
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
        'value',
        'updateOrCreate',
        'update'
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

    public function relation(string $relation, callable $callback): static
    {
        $this->query->whereHas($relation, $callback);
        return $this;
    }

    public function filter(AbstractFilter $filter): static
    {
        $filter->apply($this);
        return $this;
    }

    public function getModel(): Model
    {
        return $this->model;
    }

    public function getQuery(): Builder
    {
        return $this->query;
    }

    public static function makeForQuery(Builder $query): static
    {
        /** @var static $repo */
        $repo = app(static::class);
        $repo->setQuery($query);
        return $repo;
    }

    public function setQuery(Builder $query): static
    {
        $this->query = $query;
        return $this;
    }

    public function all($columns = ['*']): Collection
    {
        $result = $this->query->get();
        $this->resetQuery();
        return $result;
    }
}
