{{-- resources/views/emails/client-request-decision.blade.php --}}
<!DOCTYPE html>
<html>
<body style="font-family: sans-serif; color:#222; line-height:1.6; max-width:520px; margin:0 auto;">

    @switch($propertyRequest->status)
        @case('visite_planifiee')
            <h2>📅 Une visite a été planifiée</h2>
            <p>Le propriétaire va vous contacter pour convenir d'une date de visite.</p>
            @break

        @case('dossier_valide')
            <h2>✅ Votre dossier a été validé</h2>
            <p>Prochaine étape : la signature du contrat de location.</p>
            @break

        @case('contrat_signe')
            <h2>🎉 Contrat signé !</h2>
            <p>Félicitations, votre location est confirmée.</p>
            @break

        @case('refuse')
            <h2>Votre demande a été refusée</h2>
            <p>Le propriétaire n'a pas donné suite à votre demande pour ce bien.</p>
            @break
    @endswitch

    <hr style="margin:20px 0; border:none; border-top:1px solid #eee;">
    <p><strong>Bien :</strong> {{ $propertyRequest->property->title }}</p>
    <p><strong>Référence dossier :</strong> {{ $propertyRequest->reference }}</p>
</body>
</html>