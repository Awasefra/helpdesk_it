<div id="loadingOverlay"
    class="fixed inset-0 z-50 flex items-center justify-center bg-white bg-opacity-80 dark:bg-neutral-900 dark:bg-opacity-80 hidden">
    <div class="flex flex-col items-center gap-4">
        <svg class="animate-spin h-10 w-10 text-blue-600 dark:text-blue-400" xmlns="http://www.w3.org/2000/svg"
            fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
        </svg>
        <p class="text-gray-700 dark:text-white text-sm">Memproses data...</p>
    </div>
</div>
<script>
    function showLoading() {
        document.getElementById('loadingOverlay')?.classList.remove('hidden');
    }

    function hideLoading() {
        document.getElementById('loadingOverlay')?.classList.add('hidden');
    }
</script>