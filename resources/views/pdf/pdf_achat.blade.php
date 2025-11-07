<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Facture d'Achat</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 13px;
            margin: 0;
            padding: 0;
            color: #333;
        }
        .facture-container {
            padding: 30px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #007bff;
            margin-bottom: 20px;
        }
        .header h2 {
            margin: 0;
            color: #007bff;
        }
        .section {
            margin-bottom: 25px;
        }
        .section h4 {
            margin-bottom: 10px;
            border-left: 4px solid #007bff;
            padding-left: 10px;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        .table th, .table td {
            border: 1px solid #aaa;
            padding: 8px 10px;
            text-align: left;
        }
        .table th {
            background-color: #007bff;
            color: white;
        }
        .total {
            text-align: right;
            margin-top: 20px;
        }
        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 12px;
            color: #777;
        }
    </style>
</head>
<body>
    <div class="facture-container">
        <div class="header">
            <h2>Facture d'Achat</h2>
            <p>Date : {{ \Carbon\Carbon::now()->format('d/m/Y') }}</p>
        </div>

        <div class="section">
            <h4>Détails du Fournisseur</h4>
            <p><strong>Nom du fournisseur :</strong> {{ $fournisseur_nom }}</p>
            
        </div>

        <div class="section">
            <h4>Détails du Produit</h4>
            <table class="table">
                <thead>
                    <tr>
                        <th>Produit</th>
                        <th>Quantité</th>
                        <th>Prix Unitaire</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>{{ $nom_produit }}</td>
                        <td>{{ $quantite }}</td>
                        <td>{{ number_format($montant / $quantite, 2, ',', ' ') }} DHS</td>
                        <td>{{ number_format($montant, 2, ',', ' ') }} DHS</td>
                    </tr>
                </tbody>
            </table>
        </div>

        @if($commentaire)
        <div class="section">
            <h4>Commentaire</h4>
            <p>{{ $commentaire }}</p>
        </div>
        @endif

        <div class="total">
            <h3>Montant Total : {{ number_format($montant, 2, ',', ' ') }} DHS</h3>
        </div>

        <div class="footer">
            <p>Document généré automatiquement - Service Achat</p>
        </div>
    </div>
</body>
</html>
