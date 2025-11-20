<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Kalender {{ $month }}</title>
    <style>
        body { font-family: Arial, sans-serif; }
        h1 { color: #333; }
        .event { margin-bottom: 20px; padding: 10px; border-bottom: 1px solid #ddd; }
        .title { font-size: 18px; font-weight: bold; }
        .datetime { color: #666; }
        .description { margin-top: 5px; }
    </style>
</head>
<body>
    <h1>Kalender {{ $month }}</h1>
    <p>Exportdatum: {{ date('d.m.Y H:i') }}</p>
    
    @forelse($events as $event)
        <div class="event">
            <div class="title">{{ $event->title }}</div>
            <div class="datetime">
                {{ $event->start_datetime->format('d.m.Y H:i') }} - 
                {{ $event->end_datetime->format('d.m.Y H:i') }}
                (Erstellt von: {{ $event->user->name }})
            </div>
            @if($event->description)
                <div class="description">{{ $event->description }}</div>
            @endif
        </div>
    @empty
        <p>Keine Events in diesem Monat.</p>
    @endforelse
</body>
</html>