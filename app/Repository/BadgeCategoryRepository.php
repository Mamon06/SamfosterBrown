<?php

namespace App\Repositories;

use App\Models\BadgeCategory;
use Illuminate\Support\Facades\Cache;

class BadgeCategoryRepository
{
    public function query()
    {
        return BadgeCategory::query();
    }

    public function getFiltered($filters)
    {
        $key = 'badge_categories_'.md5(serialize($filters));

        return Cache::remember($key, 3600, function () use ($filters) {
            return $this->query()
                ->when($filters['search'] ?? null, fn ($q, $search) => $q->where('name', 'like', "%$search%")
                    ->orWhere('badge_code', 'like', "%$search%")
                    ->orWhere('unlock_toast', 'like', "%$search%")
                )
                ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
                ->when($filters['date'] ?? null, fn ($q, $date) => $q->whereDate('created_at', $date))
                ->when($filters['sortBy'] ?? null, function ($q, $sortBy) {
                    match ($sortBy) {
                        'latest' => $q->latest(),
                        'oldest' => $q->oldest(),
                        'name_asc' => $q->orderBy('name', 'asc'),
                        'name_desc' => $q->orderBy('name', 'desc'),
                        default => $q->latest(),
                    };
                });
        });
    }

    public function clearCache($filters = [])
    {
        if (empty($filters)) {
            Cache::flush();
        } else {
            $key = 'badge_categories_'.md5(serialize($filters));
            Cache::forget($key);
        }
    }

    public function find($id)
    {
        return BadgeCategory::findOrFail($id);
    }

    public function create(array $data)
    {
        $badge = BadgeCategory::create($data);
        $this->clearCache();

        return $badge;
    }

    public function update($id, array $data)
    {
        $badge = $this->find($id);
        $badge->update($data);
        $this->clearCache();

        return $badge;
    }

    public function delete($id)
    {
        $this->find($id)->delete();
        $this->clearCache();
    }
}
