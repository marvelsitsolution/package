<ul>
    <li title="Project Created On {{ $project->created_at->format('d/m/Y h:i A') }}">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
             class="inline-block size-6 text-purple-800 dark:text-purple-300">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
        </svg>
        <span class="text-xs">{{ $project->created_at->format('M j, Y') }}</span>
    </li>
    @if($project->expires_at)
        <li title="Project Expired On {{ $project->expires_at->format('d/m/Y h:i A') }}">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                 stroke="currentColor"
                 class="inline-block size-6 text-red-800 dark:text-red-300">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M18.364 18.364A9 9 0 0 0 5.636 5.636m12.728 12.728A9 9 0 0 1 5.636 5.636m12.728 12.728L5.636 5.636"/>
            </svg>
            <span class="text-xs">{{ $project->expires_at->format('M j, Y') }}</span>
        </li>
    @endif
    @if($project->closed_at)
        <li title="Project Closed On {{ $project->closed_at->format('d/m/Y h:i A') }}">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                 stroke="currentColor" class="inline-block size-6 text-fuchsia-800 dark:text-fuchsia-300">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="m9.75 9.75 4.5 4.5m0-4.5-4.5 4.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
            </svg>
            <span class="text-xs">{{ $project->closed_at->format('M j, Y') }}</span>
    @endif
</ul>
