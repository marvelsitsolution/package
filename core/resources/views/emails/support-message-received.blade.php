<x-mail::message>
# Hello {{ $support->name }}

We have received your message and our team will get back to you in 2 business days.

Details received as below,

| Field     	| Data Received                                                              	|
|-----------	|-----------------------------------------------------------------------------	|
| Date Time 	| {{ $support->created_at->timezone('Asia/Kolkata')->format('d/m/Y h:i A') }} 	|
| Type          | {{ $support->type->display() }}                                               |
| Name      	| {{ $support->name }}                                                        	|
| Email     	| {{ $support->email }}                                                       	|
| Mobile    	| {{ $support->mobile }}                                                      	|
| Message   	| {{ $support->message }}                                                     	|
@foreach($support->extras as $key => $value)
| {{ str($key)->headline() }} | {{ $value }} |
@endforeach


If you have any further queries, please feel free to reach out to us at [{{ config('core.support_mail') }}](mailto:{{ config('core.support_mail') }}).


Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
