<form class="cursor-pointer" action="{{ route('backstage.projects.toggle', $row->id) }}" method="POST">
    @csrf
    <button type="submit">
        @if($row->closed_at)
            <svg title="Resume Project {{ $row->name }}"
                 xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                 stroke="currentColor"
                 class="h-6 w-6 inline text-sm text-green-700 hover:text-green-800">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M15.91 11.672a.375.375 0 010 .656l-5.603 3.113a.375.375 0 01-.557-.328V8.887c0-.286.307-.466.557-.327l5.603 3.112z"/>
            </svg>
            <span class="mx-1 sm:hidden dark:text-gray-300">
                Resume
            </span>

        @else
            <svg title="Stop Project {{ $row->name }}"
                 xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                 stroke="currentColor"
                 class="h-6 w-6 inline text-sm text-red-700 hover:text-red-800">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M9.75 9.75l4.5 4.5m0-4.5l-4.5 4.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span class="mx-1 sm:hidden dark:text-gray-300">
                Close
            </span>

        @endif
    </button>

</form>
