<form class="cursor-pointer" action="{{ route('backstage.supports.toggle', $row->id) }}" method="POST">
    @csrf

    <button type="submit" class="px-2 py-1 text-sm
    @unless($row->replied_at)
    bg-purple-700 hover:bg-purple-900
    @else
    bg-green-700 hover:bg-green-900 disabled
    @endunless
    text-white rounded shadow-lg"

            @unless($row->replied_at)
                title="Mark as replied"
            @else
                title="Replied on {{ $row->replied_at->timezone('Asia/Kolkata')->format('d/m/Y h:i A') }}"
        @endunless
    >
        @if($row->replied_at)
            Mark as Replied
        @else
            Mark as Not Replied
        @endif
    </button>

</form>
