@include('mail.layout', [
    'title' => $subjectLine ?? 'Notification',
    'body' => '<p>'.nl2br(e($bodyText)).'</p>',
    'brand' => [
        'name' => config('app.name', 'KryzonMart'),
        'logo' => asset('logo.svg'),
    ],
])
