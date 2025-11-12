<div aria-live="polite" class="pointer-events-none fixed inset-0 flex items-end justify-end px-4 py-6 sm:p-6 z-50">
    <div id="toast-container" class="w-full flex flex-col items-end space-y-4 max-w-xs pointer-events-auto"></div>
</div>

<script>
    document.addEventListener('livewire:init', () => {
        Livewire.on('show-toast', ({
            type,
            message
        }) => {
            showToast(type, message);
        });
    });

    function showToast(type, message) {
        const container = document.getElementById('toast-container');
        if (!container) return;

        const toast = document.createElement('div');
        toast.className =
            'flex items-center w-full max-w-xs p-4 text-gray-500 bg-white rounded-lg shadow-lg dark:text-gray-400 dark:bg-gray-800 transform transition-all duration-300 ease-out opacity-0 translate-x-full';
        toast.setAttribute('role', 'alert');

        const colors = {
            success: 'bg-green-100 text-green-500 dark:bg-green-800 dark:text-green-200',
            error: 'bg-red-100 text-red-500 dark:bg-red-800 dark:text-red-200',
            warning: 'bg-orange-100 text-orange-500 dark:bg-orange-700 dark:text-orange-200',
            info: 'bg-blue-100 text-blue-500 dark:bg-blue-800 dark:text-blue-200'
        };
        toast.innerHTML = `
        <div class="inline-flex items-center justify-center shrink-0 w-8 h-8 ${colors[type] || colors.info} rounded-lg">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M10 0a10 10 0 1 0 10 10A10 10 0 0 0 10 0zm1 14h-2v-2h2zm0-4h-2V6h2z"/></svg>
        </div>
        <div class="ms-3 text-sm font-normal">${message}</div>
        <button type="button" class="ms-auto -mx-1.5 -my-1.5 bg-white text-gray-400 hover:text-gray-900 rounded-lg p-1.5 inline-flex items-center justify-center h-8 w-8">
            <span class="sr-only">Close</span>
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 14 14"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 1l12 12M13 1L1 13"/></svg>
        </button>
    `;
        toast.querySelector('button').onclick = () => removeToast(toast);
        container.appendChild(toast);

        requestAnimationFrame(() => toast.classList.remove('opacity-0', 'translate-x-full'));
        setTimeout(() => removeToast(toast), 5000);
    }

    function removeToast(toast) {
        toast.classList.add('opacity-0', 'translate-x-full');
        setTimeout(() => toast.remove(), 300);
    }
</script>
