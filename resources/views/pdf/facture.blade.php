<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<style>
    body { font-family: Helvetica, Arial, sans-serif; font-size: 12px; color: #1B2631; }
    .header { display: flex; align-items: center; border-bottom: 3px solid #E67E22; padding-bottom: 12px; margin-bottom: 20px; }
    .logo { width: 46px; height: 46px; background: linear-gradient(135deg, #F5A431, #DB7318); color: #0F7A3D; font-weight: bold; font-size: 16px;
            text-align: center; line-height: 46px; border-radius: 8px; float: left; margin-right: 12px; }
    .entreprise { float: left; }
    .entreprise strong { font-size: 15px; }
    .entreprise div { font-size: 11px; color: #5D6D7E; }
    .facture-titre { text-align: right; }
    .facture-titre h1 { color: #1E8449; font-size: 20px; margin: 0; }
    .clearfix { clear: both; }
    table.lignes { width: 100%; border-collapse: collapse; margin-top: 20px; }
    table.lignes th { background: #145A32; color: #fff; padding: 8px; text-align: left; font-size: 11px; }
    table.lignes td { padding: 7px 8px; border-bottom: 1px solid #E2E5E9; }
    .total-row td { font-weight: bold; border-top: 2px solid #1E8449; }
    .client-box { margin: 18px 0; padding: 10px 14px; background: #FDEBD8; border-radius: 6px; }
    .footer { margin-top: 40px; font-size: 10px; color: #5D6D7E; text-align: center; }
</style>
</head>
<body>
    <div class="header">
        <div class="logo">QTL</div>
        <div class="entreprise">
            <strong>Quincaillerie Takku Liggey</strong>
            <div>Thiaroye Gare, Dakar — Sénégal</div>
        </div>
        <div class="facture-titre" style="float:right;">
            <h1>FACTURE</h1>
            <div>N° {{ $commande->id }} — {{ now()->format('d/m/Y') }}</div>
        </div>
        <div class="clearfix"></div>
    </div>

    <div class="client-box">
        <strong>Client :</strong> {{ $commande->client->nom }} {{ $commande->client->prenom }}<br>
        <strong>Téléphone :</strong> {{ $commande->client->telephone }}
    </div>

    <table class="lignes">
        <thead>
            <tr>
                <th>Désignation</th>
                <th>Quantité</th>
                <th>Prix unitaire</th>
                <th>Sous-total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($commande->lignes as $ligne)
            <tr>
                <td>{{ $ligne->produit->designation }}</td>
                <td>{{ $ligne->quantite }}</td>
                <td>{{ number_format($ligne->prix_unitaire, 0, ',', ' ') }} FCFA</td>
                <td>{{ number_format($ligne->quantite * $ligne->prix_unitaire, 0, ',', ' ') }} FCFA</td>
            </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="3">Total à payer</td>
                <td>{{ number_format($total, 0, ',', ' ') }} FCFA</td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        Merci pour votre confiance — Quincaillerie Takku Liggey, Thiaroye Gare, Dakar.
    </div>
</body>
</html>
