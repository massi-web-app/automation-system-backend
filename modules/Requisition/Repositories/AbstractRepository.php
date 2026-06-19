<?php

namespace Modules\Requisition\Repositories;

use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

abstract class AbstractRepository
{

    protected Model $model;
    protected Builder $query;

    public function __construct(Model $model)
    {
        $this->model = $model;
        $this->newQuery();
    }

    public function newQuery(): static
    {
        $this->query = $this->model->newQuery();
        return $this;
    }

    /**
     *
     * @param string $column
     * @param mixed $operator
     * @param ?mixed $value
     * @return static
     */
    public function where($column, $operator = null, $value = null)
    {
        if (func_get_args() == 2) {
            $value = $operator;
            $operator = "=";
        }
        $this->query->where($column, $operator, $value);
        return $this;
    }

    /**
     *
     * @param array $data
     * @return Model
     */
    public function create($data): Model
    {
        return $this->model->create($data);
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

    /**
     *
     * @param Model $model
     * @return bool
     */
    public function delete(Model $model): bool
    {
        return (bool) $model->delete();
    }

    public function find(int $id): ?Model
    {
        $result = $this->model->find($id);
        $this->newQuery();
        return $result;
    }

    /**
     *
     * @param array $column
     * @return Model|null
     */
    public function first($column = ['*']): ?model
    {
        $result = $this->query->first($column);
        $this->newQuery();
        return $result;
    }

    /**
     * Add a whereIn clause to the query.
     *
     * @param string $column
     * @param array $values
     * @return static
     */
    public function whereIn($column, $values): static
    {
        $this->query->whereIn($column, $values);
        return $this;
    }

    /**
     * Add an orderBy clause to the query.
     *
     * @param string $column
     * @param string $direction
     * @return static
     */
    public function orderBy(string $column, string $direction = 'asc'): static
    {
        $this->query->orderBy($column, $direction);
        return $this;
    }

    public function orderByDesc(string $column): static
    {
        $this->query->orderByDesc($column);
        return $this;
    }

    /**
     * Eager load relationships.
     *
     * @param array|string $relations
     * @return static
     */
    public function with(array|string $relations): static
    {
        $this->query->with($relations);
        return $this;
    }

    /**
     * Fetch all matching records.
     *
     * @param array $columns
     * @return Collection
     */
    public function get(array $columns = ['*']): Collection
    {
        $result = $this->query->get($columns);
        $this->newQuery();
        return $result;
    }

    /**
     * Paginate the matching records.
     *
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        $result = $this->query->paginate($perPage);
        $this->newQuery();
        return $result;
    }

    public function select(array|string $columns): static
    {
        $this->query->select($columns);
        return $this;
    }

    public function value(string $column)
    {
        return tap(
            $this->query->value($column),
            fn() => $this->newQuery()
        );
    }

    public function whereNot($column, $value)
    {
        $this->query->where($column, '!=', $value);
        return $this;
    }

    public function exists(): bool
    {
        $result = $this->query->exists();
        $this->newQuery();
        return $result;
    }

    public function whereNotIn($column, $values): static
    {
        $this->query->whereNotIn($column, $values);
        return $this;
    }

    public function insert(array $attributes)
    {
        $result = $this->model->insert($attributes);
        $this->newQuery();
        return $result;
    }

    public function latest(?string $column = null): static
    {
        $this->query->latest($column);
        return $this;
    }

    public function destroy(): bool
    {
        $result = $this->query->delete();
        $this->newQuery();
        return $result;
    }

    public function pluck(string $column, ?string $key = null): Collection
    {
        $result = $this->query->pluck($column, $key);
        $this->newQuery();
        return $result;
    }

    public function distinct(): static
    {
        $this->query->distinct();
        return $this;
    }
}
