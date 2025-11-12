<?php

namespace App\Livewire\Backend\BadgeCategory;

use App\Models\BadgeCategory;
use App\Traits\WithCustomPagination;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class CategoryIndex extends Component
{
    use WithCustomPagination, WithFileUploads, WithPagination;

    #[Layout('layouts.app')]
    public $search = '';

    public $perPage = 10;

    public $showFilters = false;

    public $filterStatus = '';

    public $filterDate = '';

    public $sortBy = 'latest';

    public $showModal = false;

    public $categoryId = null;

    public $name = '';

    public $badge_code = '';

    public $icon = null;

    public $existingIcon = null;

    public $threshold = '';

    public $reward_points = '';

    public $unlock_toast = '';

    public $status = 'active';

    protected $queryString = [
        'search' => ['except' => ''],
        'perPage' => ['except' => 10],
        'filterStatus' => ['except' => ''],
        'filterDate' => ['except' => ''],
        'sortBy' => ['except' => 'latest'],
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingPerPage()
    {
        $this->resetPage();
    }

    public function updatingFilterStatus()
    {
        $this->resetPage();
    }

    public function updatingFilterDate()
    {
        $this->resetPage();
    }

    public function updatingSortBy()
    {
        $this->resetPage();
    }

    public function clearFilters()
    {
        $this->reset(['filterStatus', 'filterDate', 'sortBy', 'search']);
        $this->resetPage();
    }

    public function openModal($id = null)
    {
        $this->resetInput();
        if ($id) {
            $this->edit($id);
        }
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetInput();
        $this->resetValidation(); // Clear validation errors
    }

    public function resetInput()
    {
        $this->categoryId = null;
        $this->name = '';
        $this->badge_code = '';
        $this->icon = null;
        $this->existingIcon = null;
        $this->threshold = '';
        $this->reward_points = '';
        $this->unlock_toast = '';
        $this->status = 'active';
    }

    public function edit($id)
    {
        $category = BadgeCategory::findOrFail($id);
        $this->categoryId = $category->id;
        $this->name = $category->name;
        $this->badge_code = $category->badge_code;
        $this->existingIcon = $category->icon;
        $this->threshold = $category->threshold;
        $this->reward_points = $category->reward_points;
        $this->unlock_toast = $category->unlock_toast;
        $this->status = $category->status;
    }

    public function save()
    {
        try {
            $validated = $this->validate([
                'name' => 'required|string|max:255',
                'badge_code' => 'required|string|max:50|unique:badge_categories,badge_code,'.($this->categoryId ?? 'NULL'),
                'icon' => 'nullable|image|max:2048',
                'threshold' => 'nullable|numeric',
                'reward_points' => 'required|numeric|min:0',
                'unlock_toast' => 'required|string|max:255',
                'status' => 'required|in:active,inactive',
            ]);

            if ($this->icon) {
                $validated['icon'] = $this->icon->store('uploads/icons', 'public');
            } elseif ($this->existingIcon) {
                $validated['icon'] = $this->existingIcon;
            }

            if ($this->categoryId) {
                BadgeCategory::findOrFail($this->categoryId)->update($validated);
                $message = 'Category updated successfully';
            } else {
                BadgeCategory::create($validated);
                $message = 'Category created successfully';
            }

            $this->closeModal();
            $this->resetPage(); // Refresh pagination
            $this->dispatch('notify', ['type' => 'success', 'message' => $message]);

        } catch (\Exception $e) {
            $this->dispatch('notify', ['type' => 'error', 'message' => 'Failed to save category: '.$e->getMessage()]);
        }
    }

    public function delete($id)
    {
        try {
            BadgeCategory::findOrFail($id)->delete();
            $this->resetPage(); // Refresh pagination
            $this->dispatch('notify', ['type' => 'success', 'message' => 'Category deleted successfully']);

        } catch (\Exception $e) {
            $this->dispatch('notify', ['type' => 'error', 'message' => 'Failed to delete category: '.$e->getMessage()]);
        }
    }

    public function render()
    {
        $categories = BadgeCategory::query()
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '%'.$this->search.'%')
                        ->orWhere('badge_code', 'like', '%'.$this->search.'%')
                        ->orWhere('unlock_toast', 'like', '%'.$this->search.'%'); // Fixed: was unlock_criteria
                });
            })
            ->when($this->filterStatus !== '', fn ($q) => $q->where('status', $this->filterStatus))
            ->when($this->filterDate, fn ($q) => $q->whereDate('created_at', $this->filterDate))
            ->when($this->sortBy, function ($q) {
                match ($this->sortBy) {
                    'latest' => $q->latest(),
                    'oldest' => $q->oldest(),
                    'name_asc' => $q->orderBy('name', 'asc'),
                    'name_desc' => $q->orderBy('name', 'desc'),
                    default => $q->latest(),
                };
            })
            ->paginate($this->perPage);

        return view('livewire.backend.badge-category.category-index', [
            'categories' => $categories,
            'paginator' => $categories,
            'pageRange' => $this->getPageRange($categories),
        ])->layout('layouts.app');
    }
}
