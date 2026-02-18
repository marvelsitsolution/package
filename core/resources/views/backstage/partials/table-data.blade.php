@props(['data'])

@if(isset($data) && !empty($data))
    <table>
        @foreach($data as $key => $value)
            <tr>
                <td>{{ $key }}</td>

                <td>
                    @if(is_array($value))
                        @include('core::backstage.partials.table-data', ['data' => $value])
                    @else
                        {{ $value }}
                    @endif
                </td>
            </tr>
        @endforeach
    </table>
@endif
