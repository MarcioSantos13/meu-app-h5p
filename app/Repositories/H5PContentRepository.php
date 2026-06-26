<?php

namespace App\Repositories;

use Aditya\LaravelH5P\Eloquents\H5pContent;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class H5PContentRepository
{
    public function getByUser(int $userId, int $perPage = 15, ?string $search = null, ?string $status = null): LengthAwarePaginator
    {
        $query = H5pContent::select('h5p_contents.*', 'h5p_libraries.title as library_name', 'h5p_libraries.name as library_machine_name')
            ->leftJoin('h5p_libraries', 'h5p_contents.library_id', '=', 'h5p_libraries.id')
            ->where('h5p_contents.user_id', $userId);

        if ($search) {
            $query->where('h5p_contents.title', 'like', '%' . $search . '%');
        }

        if ($status === 'published') {
            $query->where('h5p_contents.published', true);
        } elseif ($status === 'draft') {
            $query->where('h5p_contents.published', false);
        }

        return $query->orderBy('h5p_contents.id', 'desc')
            ->paginate($perPage)
            ->appends(request()->query());
    }

    public function getLatestByUser(int $userId, int $limit = 6): Collection
    {
        return H5pContent::select('h5p_contents.*', 'h5p_libraries.title as library_name', 'h5p_libraries.name as library_machine_name')
            ->leftJoin('h5p_libraries', 'h5p_contents.library_id', '=', 'h5p_libraries.id')
            ->where('h5p_contents.user_id', $userId)
            ->orderBy('h5p_contents.id', 'desc')
            ->limit($limit)
            ->get();
    }

    public function findByUser(int $id, int $userId): ?H5pContent
    {
        return H5pContent::where('id', $id)->where('user_id', $userId)->first();
    }

    public function findByUserOrFail(int $id, int $userId): H5pContent
    {
        return H5pContent::where('id', $id)->where('user_id', $userId)->firstOrFail();
    }
}
