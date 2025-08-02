<!DOCTYPE html>
<html lang="{{ app()->currentLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>
        {{ __('mail.ticket.close.subject') }}
    </title>
</head>
<body>
    <p>
        {{ __('mail.ticket.close.message', locale: 'en') }}
    </p>
    <p>
        {{ __('mail.ticket.close.message', locale: 'ru') }}
    </p>
</body>
</html>
