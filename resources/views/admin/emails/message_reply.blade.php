@component('mail::message')
# Здравствуйте, {{ $message->name ?: 'уважаемый клиент' }}!

{!! nl2br(e($reply->message)) !!}

@component('mail::panel')
**Ваше сообщение от {{ getRusDate($message->date_at) }}:**

{!! nl2br(e($message->message)) !!}
@endcomponent

С уважением,
{{ config('app.name') }}
@endcomponent
