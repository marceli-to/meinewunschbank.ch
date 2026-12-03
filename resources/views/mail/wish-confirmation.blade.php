@component('mail::message')
# Vielen Dank für Ihren Herzenswunsch

Guten Tag {{ $name }}

Herzlichen Dank für Ihren Herzenswunsch und Ihre Teilnahme an unserer Jubiläumsaktion. Wir freuen uns, dass Sie Ihren Wunsch mit uns geteilt haben.

Jeder eingereichte Herzenswunsch wird sorgfältig geprüft. Sollte Ihr Herzenswunsch ausgewählt werden, melden wir uns persönlich bei Ihnen.

**Ihr Wunsch:**<br>
{!! nl2br(e($wish)) !!}

Freundliche Grüsse<br>
Raiffeisenbank Weissenstein
@endcomponent
