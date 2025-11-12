<main class="flex-1 overflow-y-auto p-4 no-scrollbar pt-6 ps-8">
    <div class="space-y-4">
        <!-- Page Header -->
        <div>
            <h1 class="text-xl font-bold text-gray-900">Badge Categories</h1>
            <p class="text-xs text-gray-600 mt-0.5">Manage and organize your badge categories</p>
        </div>

        <div class="grid gap-6 md:grid-cols-3">

            {{-- TITLE CARD --}}
            <div
                class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg p-6 border border-slate-200/50 transition-all duration-300 hover:shadow-xl hover:-translate-y-1">
                <h2 class="text-lg font-semibold text-indigo-700 mb-4 flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Title Generate
                </h2>

                <div class="space-y-4">
                    <!-- Provider -->
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Provider</label>
                        <select wire:model.live="titleProvider"
                            class="w-full rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200">
                            <option value="openai" {{ $titleProvider === 'openai' ? 'selected' : '' }}>OpenAI GPT
                            </option>
                            <option value="claude" {{ $titleProvider === 'claude' ? 'selected' : '' }}>Claude AI
                            </option>
                        </select>
                    </div>

                    <!-- API Key -->
                    <div x-data="{ showKey: false, copied: false }">
                        <label class="block text-xs font-medium text-slate-600 mb-1">API Key</label>
                        <div class="relative">
                            <input :type="showKey ? 'text' : 'password'" wire:model.live="titleApiKey"
                                value="{{ $titleApiKey }}"
                                class="w-full pr-20 rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200"
                                placeholder="••••••••••••••••" />
                            <div class="absolute inset-y-0 right-0 flex items-center space-x-1 pr-2">
                                <button
                                    @click="
                                    navigator.clipboard.writeText('{{ $titleApiKey }}');
                                    copied = true;
                                    setTimeout(() => copied = false, 2000);
                                "
                                    :class="copied ? 'text-green-600' : 'text-slate-500'"
                                    class="p-1 hover:bg-slate-100 rounded" title="Copy">
                                    <template x-if="!copied"><svg class="w-5 h-5" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M8 16H6a2 2 0 01-2-2V6a2 2 0 01-2-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                        </svg></template>
                                    <template x-if="copied"><svg class="w-5 h-5" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M5 13l4 4L19 7" />
                                        </svg></template>
                                </button>
                                <button @click="showKey = !showKey"
                                    class="p-1 hover:bg-slate-100 rounded text-slate-500"
                                    :title="showKey ? 'Hide' : 'Show'">
                                    <svg x-show="!showKey" class="w-5 h-5" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    <svg x-show="showKey" class="w-5 h-5" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243m-.243-6.243A9.97 9.97 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.05 10.05 0 01-4.076 5.825" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Model -->
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Model</label>
                        <select wire:model.live="titleModel"
                            class="w-full rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200">
                            @if ($titleProvider === 'openai')
                                @foreach ($gptModels as $model)
                                    <option value="{{ $model }}" {{ $titleModel === $model ? 'selected' : '' }}>
                                        {{ $model }}</option>
                                @endforeach
                            @else
                                @foreach ($claudeModels as $model)
                                    <option value="{{ $model }}" {{ $titleModel === $model ? 'selected' : '' }}>
                                        {{ $model }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>

                    <button wire:click="saveTitle"
                        class="w-full bg-gradient-to-r from-indigo-600 to-indigo-700 text-white font-medium py-2.5 rounded-lg shadow-md hover:shadow-lg transform transition-all duration-200 hover:scale-105">
                        Save Title Config
                    </button>
                </div>
            </div>

            {{-- STORY CARD --}}
            <div
                class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg p-6 border border-slate-200/50 transition-all duration-300 hover:shadow-xl hover:-translate-y-1">
                <h2 class="text-lg font-semibold text-purple-700 mb-4 flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                    Story Generate
                </h2>

                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Provider</label>
                        <select wire:model.live="storyProvider"
                            class="w-full rounded-lg border-slate-300 focus:border-purple-500 focus:ring-2 focus:ring-purple-200">
                            <option value="openai" {{ $storyProvider === 'openai' ? 'selected' : '' }}>OpenAI GPT
                            </option>
                            <option value="claude" {{ $storyProvider === 'claude' ? 'selected' : '' }}>Claude AI
                            </option>
                        </select>
                    </div>

                    <div x-data="{ showKey: false, copied: false }">
                        <label class="block text-xs font-medium text-slate-600 mb-1">API Key</label>
                        <div class="relative">
                            <input :type="showKey ? 'text' : 'password'" wire:model.live="storyApiKey"
                                value="{{ $storyApiKey }}"
                                class="w-full pr-20 rounded-lg border-slate-300 focus:border-purple-500 focus:ring-2 focus:ring-purple-200"
                                placeholder="••••••••••••••••" />
                            <div class="absolute inset-y-0 right-0 flex items-center space-x-1 pr-2">
                                <button
                                    @click="
                                    navigator.clipboard.writeText('{{ $storyApiKey }}');
                                    copied = true;
                                    setTimeout(() => copied = false, 2000);
                                "
                                    :class="copied ? 'text-green-600' : 'text-slate-500'"
                                    class="p-1 hover:bg-slate-100 rounded" title="Copy">
                                    <template x-if="!copied"><svg class="w-5 h-5" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M8 16H6a2 2 0 01-2-2V6a2 2 0 01-2-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                        </svg></template>
                                    <template x-if="copied"><svg class="w-5 h-5" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M5 13l4 4L19 7" />
                                        </svg></template>
                                </button>
                                <button @click="showKey = !showKey"
                                    class="p-1 hover:bg-slate-100 rounded text-slate-500"
                                    :title="showKey ? 'Hide' : 'Show'">
                                    <svg x-show="!showKey" class="w-5 h-5" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    <svg x-show="showKey" class="w-5 h-5" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243m-.243-6.243A9.97 9.97 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.05 10.05 0 01-4.076 5.825" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Model</label>
                        <select wire:model.live="storyModel"
                            class="w-full rounded-lg border-slate-300 focus:border-purple-500 focus:ring-2 focus:ring-purple-200">
                            @if ($storyProvider === 'openai')
                                @foreach ($gptModels as $model)
                                    <option value="{{ $model }}"
                                        {{ $storyModel === $model ? 'selected' : '' }}>
                                        {{ $model }}</option>
                                @endforeach
                            @else
                                @foreach ($claudeModels as $model)
                                    <option value="{{ $model }}"
                                        {{ $storyModel === $model ? 'selected' : '' }}>
                                        {{ $model }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>

                    <button wire:click="saveStory"
                        class="w-full bg-gradient-to-r from-purple-600 to-purple-700 text-white font-medium py-2.5 rounded-lg shadow-md hover:shadow-lg transform transition-all duration-200 hover:scale-105">
                        Save Story Config
                    </button>
                </div>
            </div>

            {{-- CHAT CARD --}}
            <div
                class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg p-6 border border-slate-200/50 transition-all duration-300 hover:shadow-xl hover:-translate-y-1">
                <h2 class="text-lg font-semibold text-green-700 mb-4 flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                    </svg>
                    Journey Chat
                </h2>

                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Provider</label>
                        <select wire:model.live="chatProvider"
                            class="w-full rounded-lg border-slate-300 focus:border-green-500 focus:ring-2 focus:ring-green-200">
                            <option value="openai" {{ $chatProvider === 'openai' ? 'selected' : '' }}>OpenAI GPT
                            </option>
                            <option value="claude" {{ $chatProvider === 'claude' ? 'selected' : '' }}>Claude AI
                            </option>
                        </select>
                    </div>

                    <div x-data="{ showKey: false, copied: false }">
                        <label class="block text-xs font-medium text-slate-600 mb-1">API Key</label>
                        <div class="relative">
                            <input :type="showKey ? 'text' : 'password'" wire:model.live="chatApiKey"
                                value="{{ $chatApiKey }}"
                                class="w-full pr-20 rounded-lg border-slate-300 focus:border-green-500 focus:ring-2 focus:ring-green-200"
                                placeholder="••••••••••••••••" />
                            <div class="absolute inset-y-0 right-0 flex items-center space-x-1 pr-2">
                                <button
                                    @click="
                                    navigator.clipboard.writeText('{{ $chatApiKey }}');
                                    copied = true;
                                    setTimeout(() => copied = false, 2000);
                                "
                                    :class="copied ? 'text-green-600' : 'text-slate-500'"
                                    class="p-1 hover:bg-slate-100 rounded" title="Copy">
                                    <template x-if="!copied"><svg class="w-5 h-5" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M8 16H6a2 2 0 01-2-2V6a2 2 0 01-2-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                        </svg></template>
                                    <template x-if="copied"><svg class="w-5 h-5" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M5 13l4 4L19 7" />
                                        </svg></template>
                                </button>
                                <button @click="showKey = !showKey"
                                    class="p-1 hover:bg-slate-100 rounded text-slate-500"
                                    :title="showKey ? 'Hide' : 'Show'">
                                    <svg x-show="!showKey" class="w-5 h-5" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    <svg x-show="showKey" class="w-5 h-5" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243m-.243-6.243A9.97 9.97 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.05 10.05 0 01-4.076 5.825" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Model</label>
                        <select wire:model.live="chatModel"
                            class="w-full rounded-lg border-slate-300 focus:border-green-500 focus:ring-2 focus:ring-green-200">
                            @if ($chatProvider === 'openai')
                                @foreach ($gptModels as $model)
                                    <option value="{{ $model }}"
                                        {{ $chatModel === $model ? 'selected' : '' }}>
                                        {{ $model }}</option>
                                @endforeach
                            @else
                                @foreach ($claudeModels as $model)
                                    <option value="{{ $model }}"
                                        {{ $chatModel === $model ? 'selected' : '' }}>
                                        {{ $model }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>

                    <button wire:click="saveChat"
                        class="w-full bg-gradient-to-r from-green-600 to-green-700 text-white font-medium py-2.5 rounded-lg shadow-md hover:shadow-lg transform transition-all duration-200 hover:scale-105">
                        Save Chat Config
                    </button>
                </div>
            </div>
        </div>
    </div>
    <!-- Toast (fallback) -->
    <script>
        window.addEventListener('show-toast', e => alert(e.detail.message));
    </script>
</main>
