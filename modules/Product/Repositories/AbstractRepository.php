<?php

namespace Modules\Product\Repositories;

use Closure;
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
    public function where(Closure|string|array $column, $operator = null, $value = null)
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
    public function delete($model)
    {
        return (bool) $model->delete();
    }

    public function find(int $id): ?Model
    {
        $result = $this->query->find($id);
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
     *
     * @param array $column
     * @return Model|null
     */
    public function firstOrFail($column = ['*']): ?model
    {
        $result = $this->query->firstOrFail($column);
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

    public function upsert(array $values, array|string $uniqueBy, ?array $update = null): int
    {
        if (empty($values)) {
            return 0;
        }

        // If update is null, update all columns except the unique ones
        if ($update === null) {
            $uniqueColumns = is_array($uniqueBy) ? $uniqueBy : [$uniqueBy];
            $firstRow = reset($values);
            $update = array_diff(array_keys($firstRow), $uniqueColumns);
        }

        return $this->model->upsert($values, $uniqueBy, $update);
    }

    /**
     * Add a raw select clause to the query.
     *
     * @param string $expression
     * @return static
     */
    public function selectRaw(string $expression): static
    {
        $this->query->selectRaw($expression);
        return $this;
    }

    /**
     * Add a groupBy clause to the query.
     *
     * @param array|string $columns
     * @return static
     */
    public function groupBy(array|string ...$columns): static
    {
        $this->query->groupBy(...$columns);
        return $this;
    }

    /**
     * Pluck a single column's values from the query results.
     *
     * @param string $column
     * @param string|null $key
     * @return \Illuminate\Support\Collection
     */
    public function pluck(string $column, ?string $key = null): \Illuminate\Support\Collection
    {
        $result = $this->query->pluck($column, $key);
        $this->newQuery();
        return $result;
    }

    /**
     * Insert one or multiple records into the database.
     *
     * @param array $records
     * @return bool
     */
    public function insert(array $records): bool
    {
        return $this->model->newQuery()->insert($records);
    }

    /**
     * Increment a column's value by a given amount.
     *
     * @param string $column
     * @param int|float $amount
     * @param array $extra
     * @return int  Number of affected rows
     */
    public function increment(string $column, int|float $amount = 1, array $extra = []): int
    {
        $result = $this->query->increment($column, $amount, $extra);
        $this->newQuery();
        return $result;
    }


    /**
     * Decrement a column's value by a given amount.
     *
     * @param string $column
     * @param int|float $amount
     * @param array $extra
     * @return int  Number of affected rows
     */
    public function decrement(string $column, int|float $amount = 1, array $extra = []): int
    {
        $result = $this->query->decrement($column, $amount, $extra);
        $this->newQuery();
        return $result;
    }


    /**
     * Apply a "lock for update" to the query.
     *
     * @return static
     */
    public function lockForUpdate(): static
    {
        $this->query->lockForUpdate();
        return $this;
    }

    /**
     * Get the maximum value of a given column.
     *
     * @param string $column
     * @return mixed
     */
    public function max(string $column): mixed
    {
        $result = $this->query->max($column);
        $this->newQuery();
        return $result;
    }

    /**
     * Add a whereBetween clause to the query.
     *
     * @param string $column
     * @param array $values
     * @return static
     */
    public function whereBetween(string $column, array $values): static
    {
        $this->query->whereBetween($column, $values);
        return $this;
    }

    /**
     * Update an existing record or create a new one.
     *
     * @param array $attributes
     * @param array $values
     * @return Model
     */
    public function updateOrCreate(array $attributes, array $values = []): Model
    {
        return $this->model->updateOrCreate($attributes, $values);
    }

    /**
     * Delete records based on a where clause.
     *
     * @param string $column
     * @param mixed $operator
     * @param mixed|null $value
     * @return int  Number of deleted records
     */
    public function deleteWhere(string $column, mixed $operator, mixed $value = null): int
    {
        if (func_num_args() === 2) {
            $value = $operator;
            $operator = '=';
        }

        $count = $this->model->newQuery()->where($column, $operator, $value)->delete();
        $this->newQuery();
        return $count;
    }

    /**
     * Determine if any records exist for the current query.
     *
     * @return bool
     */
    public function exists(): bool
    {
        $result = $this->query->exists();
        $this->newQuery();
        return $result;
    }

    public function findOrFail(int $id): Model
    {
        $result = $this->query->findOrFail($id);
        $this->newQuery();
        return $result;
    }

    /**
     * Add a whereNotNull clause to the query.
     *
     * @param string $column
     * @return static
     */
    public function whereNotNull(string $column): static
    {
        $this->query->whereNotNull($column);
        return $this;
    }

    public function whereNull(string $column): static
    {
        $this->query->whereNull($column);
        return $this;
    }


    /**
     * Add a whereHas clause to the query.
     *
     * @param string $relation
     * @param \Closure|null $callback
     * @return static
     */
    public function whereHas(string $relation, ?\Closure $callback = null): static
    {
        $this->query->whereHas($relation, $callback);
        return $this;
    }

    public function distinct(): static
    {
        $this->query->distinct();
        return $this;
    }

    public function latest(?string $column = null)
    {
        $this->query->latest();
        return $this;
    }

    public function destroy()
    {
        $result = $this->query->delete();
        $this->newQuery();
        return $result;
    }

    public function updateFromQuery(array $data)
    {
        $result = $this->query->update($data);
        $this->newQuery();
        return $result;
    }
}
