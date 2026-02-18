<div wire:loading class="absolute top-0 left-0 w-full h-full z-10 bg-black bg-opacity-20">
    <div class="flex items-center justify-center h-full w-full">
        <div class="rounded bg-white dark:bg-gray-700 shadow-lg text-center w-48 pt-4 h-16">
            <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-black inline-block" xmlns="http://www.w3.org/2000/svg"
                 fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                        stroke-width="4">
                </circle>
                <path class="opacity-75" fill="currentColor"
                      d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                </path>
            </svg>
            Loading
        </div>
    </div>
</div>
@if(isset($downloading) && $downloading)
    <div class="absolute top-0 left-0 w-full h-full z-10 bg-black bg-opacity-20">
        <div class="flex items-center justify-center h-full w-full">
            <div class="rounded bg-white dark:bg-gray-700 shadow-lg text-center w-96 px-4 py-8 h-48">
                <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-black inline-block" xmlns="http://www.w3.org/2000/svg"
                     fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                            stroke-width="4">
                    </circle>
                    <path class="opacity-75" fill="currentColor"
                          d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                    </path>
                </svg>
                Please wait, preparing the export for download!
            </div>
        </div>
    </div>
@endif
