<main class="flex-1 overflow-y-auto p-6">
    <div class="space-y-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Langfuse</h1>
            <p class="text-gray-500 mt-1">
                Manage your Langfuse API keys and settings here.
            </p>
        </div>

        <div class="grid gap-6 md:grid-cols-1 lg:grid-cols-1">
            <form wire:submit.prevent="save" class="space-y-5">

                {{-- Public Key --}}
                <div>
                    <label for="langfuse_public_key" class="block text-sm font-medium text-gray-700 mb-1">
                        Public Key <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="langfuse_public_key" wire:model.defer="langfuse_public_key"
                        class="w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        placeholder="Enter Langfuse Public Key">
                    @error('langfuse_public_key')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Secret Key --}}
                <div>
                    <label for="langfuse_secret_key" class="block text-sm font-medium text-gray-700 mb-1">
                        Secret Key <span class="text-red-500">*</span>
                    </label>
                    <input type="password" id="langfuse_secret_key" wire:model.defer="langfuse_secret_key"
                        class="w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        placeholder="Enter Langfuse Secret Key">
                    @error('langfuse_secret_key')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Host URL --}}
                <div>
                    <label for="langfuse_host" class="block text-sm font-medium text-gray-700 mb-1">
                        Langfuse Host URL <span class="text-red-500">*</span>
                    </label>
                    <input type="url" id="langfuse_host" wire:model.defer="langfuse_host"
                        class="w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        placeholder="https://cloud.langfuse.com">
                    @error('langfuse_host')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Submit Button --}}
                <div class="pt-4  border-gray-200 flex justify-end">
                    <button type="submit" wire:loading.attr="disabled"
                        class="px-5 py-2 bg-blue-600 text-white rounded-md text-sm font-medium hover:bg-blue-700 disabled:opacity-50">
                        <span wire:loading.remove>Save Changes</span>
                        <span wire:loading>Saving...</span>
                    </button>
                </div>

            </form>
        </div>
    </div>
</main>
