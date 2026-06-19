<?php

namespace Modules\User\Repositories;

use Modules\User\Models\Colleague;
use Illuminate\Database\Eloquent\Builder;
use Modules\User\Filters\ColleagueFilter;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Modules\Core\Interfaces\Colleague\ColleagueGatewayInterface;


class ColleagueRepository implements ColleagueGatewayInterface
{


    public function listAllUsers(): LengthAwarePaginator
    {
        return Colleague::query()->with('user')->paginate(10);
    }

    public function findById(int $colleagueId): Colleague
    {
        return Colleague::query()->findOrFail($colleagueId);
    }

    public function listOnlyColleagues(): LengthAwarePaginator
    {
        return Colleague::query()->whereNull('user_id')->paginate(10);
    }


    public function create(array $data): Colleague
    {
        return Colleague::query()->create($data);
    }


    public function update(Colleague $colleague, array $data): Colleague
    {
        $colleague->update($data);
        return $colleague->fresh();
    }


    public function delete(Colleague $colleague, bool $forceDelete = false): bool
    {
        if ($forceDelete) {
            return $colleague->forceDelete();
        }

        return $colleague->delete();
    }

    public function restore(Colleague $colleague): bool
    {
        return $colleague->restore();
    }

    public function all(): Collection
    {
        return Colleague::all();
    }


    public function paginateWithFilter($data): LengthAwarePaginator
    {
        $filterClass = $this->getFilterClass($data);

        $query = Colleague::whereNull('user_id');

        $filterClass->apply($query);

        return $query->paginate(10);
    }

    public function searchOnlyColleagues(mixed $search): LengthAwarePaginator
    {
        $query = Colleague::whereNull('user_id');

        if (!is_null($search)) {
            $query->where(function ($query) use ($search) {
                $query->whereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", ["%{$search}%"])
                    ->orWhereLike('national_code', "%$search%")
                    ->orWhereLike('phone', "%$search%")
                    ->orWhereLike('email', "%$search%");
            });
        }

        return $query->paginate(10);
    }

    public function searchAndPaginate(?string $search = null): LengthAwarePaginator
    {
        $query = Colleague::with('user');

        if (filled($search)) {
            $query = $this->whereLikeNameOrCode($query, $search);
        }

        return $query->paginate(10);
    }

    public function deleteWhereKey($colleagueId)
    {
        return Colleague::whereKey($colleagueId)->delete();
    }

    private function getFilterClass($data)
    {
        return new ColleagueFilter($data);
    }

    private function whereLikeNameOrCode(Builder $query, string $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->whereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", ["%{$search}%"])
                ->orWhereHas('user', function ($userQuery) use ($search) {
                    $userQuery->where('personal_code', 'LIKE', "%{$search}%");
                });
        });
    }

    public function checkUserIsColleague(int $colleagueId): bool
    {
        return Colleague::query()->whereNull('user_id')->where('id',$colleagueId)->exists();

    }
}
