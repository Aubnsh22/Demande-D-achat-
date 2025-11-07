<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Rapport de Clôture - Demande {{ $demande->id }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 0;
            color: #333;
        }
        .container {
            padding: 30px;
        }
        .header {
            text-align: center;
            border-bottom: 3px solid #28a745;
            margin-bottom: 30px;
            padding-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            color: #28a745;
            font-size: 24px;
        }
        .section {
            margin-bottom: 25px;
            border: 1px solid #ddd;
            padding: 15px;
            border-radius: 5px;
        }
        .section h3 {
            margin-top: 0;
            color: #28a745;
            border-bottom: 2px solid #28a745;
            padding-bottom: 5px;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
        }
        .table th, .table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        .table th {
            background-color: #28a745;
            color: white;
        }
        .status-badge {
            background-color: #28a745;
            color: white;
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 11px;
        }
        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 11px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>RAPPORT DE CLÔTURE</h1>
            <p><strong>Demande N°:</strong> {{ $demande->id }}</p>
            <p><strong>Date de clôture:</strong> {{ $cloture->date_cloture->format('d/m/Y') }}</p>
            <span class="status-badge">CLÔTURÉ</span>
        </div>

        <!-- Informations générales -->
        <div class="section">
            <h3>Informations Générales</h3>
            <table class="table">
                <tr><th>Titre de la demande</th><td>{{ $demande->titre }}</td></tr>
                <tr><th>Description</th><td>{{ $demande->description_besoins }}</td></tr>
                <tr><th>Date de demande</th><td>{{ \Carbon\Carbon::parse($demande->date_demande)->format('d/m/Y') }}</td></tr>
                <tr><th>Demandeur</th><td>{{ $demande->Utilisateur->nom }} {{ $demande->Utilisateur->prenom }}</td></tr>
                <tr><th>Département</th><td>{{ $demande->Utilisateur->Departement->name ?? 'N/A' }}</td></tr>
            </table>
        </div>

        <!-- Détails du produit -->
        <div class="section">
            <h3>Détails du Produit/Service</h3>
            <table class="table">
                <tr><th>Produit</th><td>{{ $achat->nom_produit }}</td></tr>
                <tr><th>Fournisseur</th><td>{{ $achat->nom_fournisseur }}</td></tr>
                <tr><th>Quantité commandée</th><td>{{ $achat->quantite }}</td></tr>
                <tr><th>Prix unitaire</th><td>{{ number_format($achat->montant / $achat->quantite, 2, ',', ' ') }} DHS</td></tr>
                <tr><th>Montant total</th><td>{{ number_format($achat->montant, 2, ',', ' ') }} DHS</td></tr>
                <tr><th>Date de livraison prévue</th><td>{{ \Carbon\Carbon::parse($achat->date_livraison)->format('d/m/Y') }}</td></tr>
            </table>
        </div>

        <!-- Suivi de réception -->
        <div class="section">
            <h3>Suivi de Réception</h3>
            <table class="table">
                <tr><th>Quantité reçue</th><td>{{ $demande->Reception->quantite_recue ?? 0 }}</td></tr>
                <tr><th>Date de réception</th><td>{{ $demande->Reception ? \Carbon\Carbon::parse($demande->Reception->date_reception)->format('d/m/Y') : 'N/A' }}</td></tr>
                <tr><th>Réception finale</th><td>{{ $demande->Reception && $demande->Reception->recetion_finale ? 'Oui' : 'Non' }}</td></tr>
                @if($demande->Reception && $demande->Reception->commentaire)
                <tr><th>Commentaires réception</th><td>{{ $demande->Reception->commentaire }}</td></tr>
                @endif
            </table>
        </div>

        <!-- Informations de clôture -->
        <div class="section">
            <h3>Informations de Clôture</h3>
            <table class="table">
                <tr><th>Date de clôture</th><td>{{ $cloture->date_cloture->format('d/m/Y H:i') }}</td></tr>
                @if($cloture->commentaire)
                <tr><th>Commentaire de clôture</th><td>{{ $cloture->commentaire }}</td></tr>
                @endif
                <tr><th>Documents joints</th><td>
                    @if($cloture->cloture_pdf)
                        @php $pdfs = json_decode($cloture->cloture_pdf, true); @endphp
                        @if($pdfs && count($pdfs) > 0)
                            {{ count($pdfs) }} document(s) PDF joint(s)
                        @else
                            Aucun document joint
                        @endif
                    @else
                        Aucun document joint
                    @endif
                </td></tr>
            </table>
        </div>

        <div class="footer">
            <p><strong>Document généré automatiquement le {{ now()->format('d/m/Y à H:i') }}</strong></p>
            <p>Service de Gestion des Achats - Rapport de Clôture</p>
        </div>
    </div>
</body>
</html>