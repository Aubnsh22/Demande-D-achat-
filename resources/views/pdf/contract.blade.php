<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Purchase Contract</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12pt; margin: 20px; }
        h1 { text-align: center; color: #007bff; }
        h2 { color: #007bff; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #007bff; color: white; }
        .form-section { margin: 15px 0; }
        .form-section label { font-weight: bold; }
        .signature { margin-top: 50px; }
        .signature-line { border-top: 1px solid #000; width: 200px; display: inline-block; }
    </style>
</head>
<body>
    <h1>Purchase Contract</h1>
    <p style="text-align: center;">Generated on {{ now()->format('Y-m-d') }}</p>

    <h2>Demand Information</h2>
    <table>
        <tr><th>Title</th><td>{{ $demande->titre }}</td></tr>
        <tr><th>Request Date</th><td>{{ $demande->date_demande }}</td></tr>
        <tr><th>Status</th><td>{{ $demande->statut }}</td></tr>
        <tr><th>Description of Needs</th><td>{{ $demande->description_besoins }}</td></tr>
    </table>

    <h2>Purchase Details</h2>
    <div class="form-section">
        <p><label>Product Name:</label> {{ $demandeServiceAchat->nom_produit }}</p>
        <p><label>Quantity:</label> {{ $demandeServiceAchat->quantite }}</p>
        <p><label>Price per Unit:</label> {{ $data['prix'] }} DHS</p>
        <p><label>Total Amount:</label> {{ $demandeServiceAchat->montant }} DHS</p>
        <p><label>Delivery Date:</label> {{ $demandeServiceAchat->date_livraison }}</p>
    </div>

    <h2>Supplier Information</h2>
    <div class="form-section">
        <p><label>Supplier Name:</label> {{ $fournisseur->nom }}</p>
        <p><label>Supplier ID:</label> {{ $fournisseur->id }}</p>
    </div>

    <h2>Justificatifs</h2>
    <div class="form-section">
        <ul>
            @foreach($demandeServiceAchat->justificatifs as $justificatif)
                <li>{{ basename($justificatif->fichier) }}</li>
            @endforeach
        </ul>
    </div>

    <h2>Comments</h2>
    <div class="form-section">
        <p>{{ $demandeServiceAchat->commentaire ?: 'No comments provided.' }}</p>
    </div>

    <div class="signature">
        <p><strong>Purchaser Signature:</strong> <span class="signature-line"></span></p>
        <p><strong>Supplier Signature:</strong> <span class="signature-line"></span></p>
    </div>
</body>
</html>