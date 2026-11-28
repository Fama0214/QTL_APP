<!DOCTYPE html>
<html>
<body style="font-family: Arial, sans-serif; color: #1B2631;">
    <div style="background: #1E8449; padding: 16px; border-radius: 8px 8px 0 0;">
        <span style="background: linear-gradient(135deg, #F5A431, #DB7318); color: #0F7A3D; font-weight: bold; padding: 6px 10px; border-radius: 6px;">QTL</span>
        <strong style="color: #fff; margin-left: 8px;">Quincaillerie Takku Liggey</strong>
    </div>
    <div style="padding: 20px; border: 1px solid #E2E5E9; border-top: none; border-radius: 0 0 8px 8px;">
        <p>Bonjour {{ $commande->client->nom }},</p>
        <p>
            Veuillez trouver ci-joint la facture n°{{ $commande->id }} correspondant à votre commande
            du {{ \Carbon\Carbon::parse($commande->date_commande)->format('d/m/Y') }}.
        </p>
        <p>Nous vous remercions pour votre confiance.</p>
        <p style="color: #5D6D7E; font-size: 12px; margin-top: 24px;">
            Quincaillerie Takku Liggey — Thiaroye Gare, Dakar
        </p>
    </div>
</body>
</html>
