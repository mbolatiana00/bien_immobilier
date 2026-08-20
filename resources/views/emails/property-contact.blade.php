<!DOCTYPE html>
<html>
<body style="font-family: sans-serif; color:#222; line-height:1.6;">
    <h2>Nouvelle demande de contact</h2>
    <p><strong>Bien concerné :</strong> {{ $property->title }} ({{ $property->location }})</p>
    <hr>
    <p><strong>De :</strong> {{ $senderName }} ({{ $senderEmail }})</p>
    <p><strong>Message :</strong></p>
    <p>{{ $messageBody }}</p>
    <hr>
    <p style="font-size:12px; color:#888;">Vous pouvez répondre directement à cet email, il sera envoyé à {{ $senderEmail }}.</p>
</body>
</html>