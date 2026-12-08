<h2>Neue Anfrage</h2>

<p><strong>Name:</strong> {{ trim(($daten['vorname'] ?? '') . ' ' . ($daten['nachname'] ?? '')) ?: 'Nicht angegeben' }}</p>

@if(!empty($daten['email']))
    <p><strong>E-Mail:</strong> {{ $daten['email'] }}</p>
@endif

<p><strong>Telefon:</strong> {{ $daten['telefon'] }}</p>

@if(!empty($daten['schueler_azubi_student']))
    <p><strong>Schüler / Azubi / Student:</strong> Ja</p>
@endif

<hr>

@if(!empty($daten['nachricht']))
    <p><strong>Nachricht:</strong></p>
    <p>{!! nl2br(e($daten['nachricht'])) !!}</p>
@endif