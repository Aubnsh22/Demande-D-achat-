<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; }
        .section { margin-bottom: 20px; }
    </style>
</head>
<body>
    <h2>Détails de la Demande d'Achat</h2>

    <div class="section">
        <strong>Titre :</strong> {{ $demande->titre }}<br>
        <strong>Description :</strong> {{ $demande->description_besoins }}
    </div>

    <div class="section">
        <strong>Produit :</strong> {{ $produit }}<br>
        <strong>Quantité :</strong> {{ $quantite }}<br>
        <strong>Prix (unité) :</strong> {{ $prix }} DHS<br>
    </div>

    <div class="section">
        <strong>Fournisseur :</strong> {{ $fournisseur->nom }}
    </div>

    @if($commentaire)
        <div class="section">
            <strong>Commentaire :</strong> {{ $commentaire }}
        </div>
    @endif
</body>
</html>
