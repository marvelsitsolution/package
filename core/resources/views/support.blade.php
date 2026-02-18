<x-guest-layout>
    <div class="flex h-screen w-full align-middle items-center justify-center dark:bg-gray-800">
        <div class="w-full md:w-2/3 p-3 md:p-16 text-sky-800 dark:text-sky-500 shadow-lg bg-white dark:bg-gray-900 bg-opacity-50 rounded-lg">
            <div class="flex flex-col md:flex-row space-y-2 md:space-x-4 mb-2">
                <div class="w-full md:w-1/2">
                    <div class="p-8 flex h-full align-items-center">
                        @include('core::partials.support-icon')
                    </div>
                </div>
                <div class="w-full md:w-1/2 mb-4">
                    <h1 class="text-4xl md:text-5xl text-center my-2 pb-4 border-b-2 border-b-sky-800">
                        Support
                    </h1>
                    <h3>
                        Reach out to us for any queries and our team would get back to you in 2 business days.
                    </h3>
                    <div class="my-2">
                        @livewire('core::support-form', ['group' => isset($group) && is_string($group) ? \SaiAshirwadInformatia\Core\Models\Group::fromHash($group) : ($group ?? null)])
                    </div>
                    <h3>
                        You can also drop an email on
                        <a href="mailto:{{ config('core.support_mail') ?? 'support@saiashirwad.com' }}">
                            {{ config('core.support_mail') ?? 'support@saiashirwad.com' }}
                        </a>
                    </h3>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
