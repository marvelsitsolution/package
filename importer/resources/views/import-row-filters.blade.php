<div>
    <div class="flex flex-wrap flex-col md:flex-row space-x-2">
        <label class="text-sm mt-2" for="error_status">Error Status</label>
        <select
            class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm"
            id="error_status" wire:model.live.delay.200ms="error_status">
            <option value="">Any</option>
            <option value="failed">Failed</option>
            <option value="passed">Passed</option>
        </select>
    </div>
</div>
