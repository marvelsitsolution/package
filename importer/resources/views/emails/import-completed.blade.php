<x-mail::message>
# Hello

The import for was processed and below are the details

| Import for   	| {{ $import->import_type}}        	|
|--------------	|----------------------------------	|
| Started At   	| {{ $import->started_at }}        	|
| Completed At 	| {{ $import->completed_at }}      	|
| Inserted     	| {{ $import->inserted }}          	|
| Updated      	| {{ $import->updated }}           	|
| Failed       	| {{ $import->failed }}            	|
| Total        	| {{ $import->total }}             	|
| Status       	| {{ $import->status->display() }} 	|

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>