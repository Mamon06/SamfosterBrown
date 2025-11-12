<main class="flex-1 overflow-y-auto p-4 no-scrollbar pt-6 ps-8">
    <div class="space-y-4">
        <!-- Page Header -->
        <div>
            <h1 class="text-xl font-bold text-gray-900">Badge Categories</h1>
            <p class="text-xs text-gray-600 mt-0.5">Manage and organize your badge categories</p>
        </div>

        <!-- Table Card -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200">
            <!-- Card Header -->
            <div class="p-3 border-b border-gray-200">
                <!-- Search & Actions -->
                <div class="flex flex-col md:flex-row gap-2 mb-2">
                    <div class="relative flex-1 max-w-xs">
                        <i class="fas fa-search absolute left-2.5 top-1/2 -translate-y-1/2 text-gray-400"
                            style="font-size: 10px;"></i>
                        <input type="search" wire:model.live.debounce.300ms="search"
                            class="w-full h-8 pl-8 pr-2 text-xs rounded-md border border-gray-300 focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-transparent"
                            placeholder="Search..." />
                    </div>

                    <div class="flex gap-1.5">
                        <!-- Per Page -->
                        <select wire:model.live="perPage"
                            class="h-8 pl-2 pr-6 rounded-md border border-gray-300 bg-white text-gray-700 text-xs focus:outline-none focus:ring-1 focus:ring-blue-500">
                            <option value="5">5 per page</option>
                            <option value="10">10 per page</option>
                            <option value="25">25 per page</option>
                            <option value="50">50 per page</option>
                            <option value="100">100 per page</option>
                        </select>

                        <!-- Filters toggle -->
                        <button wire:click="$toggle('showFilters')"
                            class="h-8 px-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-md text-xs font-medium transition-colors flex items-center gap-1">
                            <i class="fas fa-filter" style="font-size: 10px;"></i>
                            <span>Filters</span>
                            @if ($filterStatus !== '' || $filterDate !== '')
                                <span class="px-1 py-0.5 text-xs bg-blue-600 text-white rounded-full"
                                    style="font-size: 9px;">
                                    {{ collect([$filterStatus, $filterDate])->filter()->count() }}
                                </span>
                            @endif
                        </button>

                        <!-- Add new -->
                        <button wire:click="$set('showModal', true)"
                            class="h-8 px-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-md text-xs font-medium transition-colors flex items-center gap-1">
                            <i class="fas fa-plus" style="font-size: 10px;"></i>
                            <span>Add New</span>
                        </button>
                    </div>
                </div>

                <!-- Filter panel -->
                @if ($showFilters)
                    <div class="bg-gray-50 rounded-md p-2.5 border border-gray-200 mt-2">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-2">
                            <!-- Status -->
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Status</label>
                                <select wire:model.live="filterStatus"
                                    class="w-full h-8 pl-2 pr-6 rounded-md border border-gray-300 bg-white text-gray-700 text-xs focus:outline-none focus:ring-1 focus:ring-blue-500">
                                    <option value="">All</option>
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                </select>
                            </div>

                            <!-- Date -->
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Created Date</label>
                                <input type="date" wire:model.live="filterDate"
                                    class="w-full h-8 px-2 text-xs rounded-md border border-gray-300 bg-white text-gray-700 focus:outline-none focus:ring-1 focus:ring-blue-500" />
                            </div>

                            <!-- Sort -->
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Sort By</label>
                                <select wire:model.live="sortBy"
                                    class="w-full h-8 pl-2 pr-6 rounded-md border border-gray-300 bg-white text-gray-700 text-xs focus:outline-none focus:ring-1 focus:ring-blue-500">
                                    <option value="latest">Latest</option>
                                    <option value="oldest">Oldest</option>
                                    <option value="name_asc">Name (A-Z)</option>
                                    <option value="name_desc">Name (Z-A)</option>
                                </select>
                            </div>
                        </div>

                        <div class="flex justify-end mt-2">
                            <button wire:click="clearFilters"
                                class="px-2 py-1 text-xs font-medium text-red-700 bg-red-50 hover:bg-red-100 border border-red-200 rounded transition-all hover:scale-105 active:scale-95">
                                Clear
                            </button>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Table -->
            <div class="overflow-x-auto relative no-scrollbar">
                <table class="w-full">
                    <thead class="bg-gray-50/80 backdrop-blur-sm border-b border-gray-200">
                        <tr class="text-[12px] font-semibold text-gray-600 tracking-wide uppercase">
                            <th class="px-5 py-3 text-left">Code</th>
                            <th class="px-5 py-3 text-left">Name</th>
                            <th class="px-5 py-3 text-left">Icon</th>
                            <th class="px-5 py-3 text-left">Threshold</th>
                            <th class="px-5 py-3 text-left">Points</th>
                            <th class="px-5 py-3 text-left">Status</th>
                            <th class="px-5 py-3 text-right">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="bg-white divide-y divide-gray-100">
                        @forelse($categories as $index => $category)
                            <tr wire:key="category-{{ $category->id }}" class="hover:bg-gray-50 transition-colors">

                                <td class="px-3 py-2 text-xs animate-fadeIn"
                                    style="animation-delay: {{ $index * 50 + 50 }}ms;">
                                    <span
                                        class="font-mono text-xs bg-gray-100 px-1.5 py-0.5 rounded hover:bg-gray-200 transition-colors">
                                        {{ $category->badge_code }}
                                    </span>
                                </td>

                                <td class="px-3 py-2 text-xs text-gray-900 animate-fadeIn"
                                    style="animation-delay: {{ $index * 50 + 100 }}ms;">
                                    {{ $category->name }}
                                </td>

                                <td class="px-3 py-2 animate-fadeIn"
                                    style="animation-delay: {{ $index * 50 + 150 }}ms;">
                                    <img src="{{ asset($category->icon ?? 'no_image.png') }}" alt="Icon"
                                        class="h-7 w-7 rounded object-cover hover:scale-110 transition-transform">
                                </td>

                                <td class="px-3 py-2 text-xs text-gray-600 animate-fadeIn"
                                    style="animation-delay: {{ $index * 50 + 200 }}ms;">
                                    {{ $category->threshold ?? '-' }}
                                </td>

                                <td class="px-3 py-2 animate-fadeIn"
                                    style="animation-delay: {{ $index * 50 + 250 }}ms;">
                                    <span
                                        class="inline-flex items-center gap-0.5 px-1.5 py-0.5 rounded bg-green-50 border border-green-200 hover:shadow-sm hover:scale-105 transition-all">
                                        <span
                                            class="text-xs font-semibold text-green-700">{{ $category->reward_points }}</span>
                                        <span class="text-xs text-green-600" style="font-size: 10px;">XP</span>
                                    </span>
                                </td>

                                <td class="px-3 py-2 animate-fadeIn"
                                    style="animation-delay: {{ $index * 50 + 300 }}ms;">
                                    @if ($category->status === 'active')
                                        <span
                                            class="inline-flex items-center gap-1 px-1.5 py-0.5 text-xs font-medium rounded bg-green-50 text-green-700 border border-green-200">
                                            <span class="w-1 h-1 rounded-full bg-green-500 animate-pulse"></span>
                                            Active
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center gap-1 px-1.5 py-0.5 text-xs font-medium rounded bg-gray-50 text-gray-600 border border-gray-200">
                                            <span class="w-1 h-1 rounded-full bg-gray-400"></span>
                                            Inactive
                                        </span>
                                    @endif
                                </td>

                                <td class="px-3 py-2 text-right animate-fadeIn"
                                    style="animation-delay: {{ $index * 50 + 350 }}ms;">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <button wire:click="openModal({{ $category->id }})"
                                            wire:loading.attr="disabled"
                                            class="px-2 py-1 text-xs font-medium text-blue-700 bg-blue-50 hover:bg-blue-100 border border-blue-200 rounded transition-all hover:scale-105 active:scale-95">
                                            Edit
                                        </button>

                                        <button wire:click="delete({{ $category->id }})"
                                            wire:confirm="Are you sure you want to delete this category?"
                                            wire:loading.attr="disabled"
                                            class="px-2 py-1 text-xs font-medium text-red-700 bg-red-50 hover:bg-red-100 border border-red-200 rounded transition-all hover:scale-105 active:scale-95">
                                            Delete
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-3 py-6 text-center">
                                    <div class="flex flex-col items-center gap-1.5">
                                        <i class="fas fa-inbox text-2xl text-gray-300"></i>
                                        <p class="text-xs font-medium text-gray-900">No categories found</p>
                                        <p class="text-xs text-gray-500" style="font-size: 10px;">Try adjusting your
                                            search or filters</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <x-pagination :paginator="$categories" :pageRange="$pageRange" />
        </div>
    </div>

    {{-- --------------------------------------------------------------
         MODAL (Create / Edit)
    -------------------------------------------------------------- --}}
    @if ($showModal)
        <div wire:key="modal-{{ $categoryId ?? 'new' }}" class="fixed inset-0 z-50 overflow-y-auto"
            aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <!-- Background overlay -->
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>

                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                <!-- Modal panel -->
                <div
                    class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-semibold text-gray-900" id="modal-title">
                                {{ $categoryId ? 'Edit Category' : 'Add New Category' }}
                            </h3>
                            <button wire:click="closeModal"
                                class="text-gray-400 hover:text-gray-500 focus:outline-none">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </button>
                        </div>

                        <form wire:submit.prevent="save" class="space-y-4">
                            <!-- Name -->
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                                    Name <span class="text-red-500">*</span>
                                </label>
                                <input type="text" id="name" wire:model="name"
                                    class="w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                    placeholder="Enter category name">
                                @error('name')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Badge Code -->
                            <div>
                                <label for="badge_code" class="block text-sm font-medium text-gray-700 mb-1">
                                    Badge Code <span class="text-red-500">*</span>
                                </label>
                                <input type="text" id="badge_code" wire:model="badge_code"
                                    class="w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                    placeholder="e.g., FIRST_BADGE">
                                @error('badge_code')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Icon -->
                            <div>
                                <label for="icon" class="block text-sm font-medium text-gray-700 mb-1">
                                    Icon (optional)
                                </label>
                                <input type="file" id="icon" wire:model="icon"
                                    class="w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                @if ($existingIcon)
                                    <img src="{{ asset($existingIcon) }}" alt="Current icon"
                                        class="mt-2 h-12 w-12 rounded object-cover">
                                @endif
                                @error('icon')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Unlock Toast -->
                            <div>
                                <label for="unlock_toast" class="block text-sm font-medium text-gray-700 mb-1">
                                    Unlock Toast <span class="text-red-500">*</span>
                                </label>
                                <input type="text" id="unlock_toast" wire:model="unlock_toast"
                                    class="w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                    placeholder="e.g., You’ve unlocked a new badge!">
                                @error('unlock_toast')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Threshold -->
                            <div>
                                <label for="threshold" class="block text-sm font-medium text-gray-700 mb-1">
                                    Threshold
                                </label>
                                <input type="number" id="threshold" wire:model="threshold"
                                    class="w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                    placeholder="Enter threshold value" step="0.01">
                                @error('threshold')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Reward Points -->
                            <div>
                                <label for="reward_points" class="block text-sm font-medium text-gray-700 mb-1">
                                    Reward Points <span class="text-red-500">*</span>
                                </label>
                                <input type="number" id="reward_points" wire:model="reward_points"
                                    class="w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                    placeholder="Enter reward points" step="0.01" min="0">
                                @error('reward_points')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Status -->
                            <div>
                                <label for="status" class="block text-sm font-medium text-gray-700 mb-1">
                                    Status <span class="text-red-500">*</span>
                                </label>
                                <select id="status" wire:model="status"
                                    class="w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                </select>
                                @error('status')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Footer -->
                            <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-200">
                                <button type="button" wire:click="closeModal"
                                    class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition-colors">
                                    Cancel
                                </button>
                                <button type="submit" wire:loading.attr="disabled"
                                    class="px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                                    {{ $categoryId ? 'Update' : 'Create' }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Animations (kept from your original file) -->
    <style>
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fadeIn {
            animation: fadeIn 0.5s ease-out forwards;
            opacity: 0;
        }

        @keyframes pulse {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.5;
            }
        }

        .animate-pulse {
            animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
    </style>
</main>
