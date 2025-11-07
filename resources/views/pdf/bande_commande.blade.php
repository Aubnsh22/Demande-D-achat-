<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <style>
        body { 
            font-family: DejaVu Sans, sans-serif; 
            margin: 0;
            padding: 20px;
            font-size: 12px;
        }
        
        .header {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        
        .header h1 {
            color: #c00;
            margin: 0;
            font-size: 24px;
        }
        
        .header p {
            margin: 5px 0;
            color: #666;
        }
        
        .section {
            margin-bottom: 20px;
        }
        
        .section h2 {
            background-color: #c00;
            color: white;
            padding: 8px;
            margin: 0 0 10px 0;
            font-size: 16px;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }
        
        .info-item {
            margin-bottom: 8px;
        }
        
        .info-label {
            font-weight: bold;
            color: #333;
        }
        
        .info-value {
            color: #000;
        }
        
        .signature-section {
            margin-top: 40px;
            display: flex;
            justify-content: space-between;
        }
        
        .signature-box {
            width: 45%;
            text-align: center;
            border-top: 1px solid #333;
            padding-top: 10px;
            margin-top: 60px;
        }
        
        .signature-title {
            font-weight: bold;
            margin-bottom: 40px;
        }
        
        .page-break {
            page-break-before: always;
        }
        
        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ccc;
            padding-top: 5px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>BANDE DE COMMANDE</h1>
        <p>Document officiel - ProcureFlowr</p>
        <p>Date d'émission: {{ \Carbon\Carbon::now()->format('d/m/Y') }}</p>
    </div>
    
    <div class="section">
        <h2>INFORMATIONS DE LA DEMANDE</h2>
        <div class="info-grid">
            <div class="info-item">
                <span class="info-label">Numéro de Demande:</span>
                <span class="info-value">{{ $demande->id }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Date de Demande:</span>
                <span class="info-value">{{ \Carbon\Carbon::parse($demande->date_demande)->format('d/m/Y') }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Titre:</span>
                <span class="info-value">{{ $demande->titre }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Statut:</span>
                <span class="info-value">
                    @if($demande->statut == 4)
                        Confirmée par Directeur
                    @elseif($demande->statut == 5)
                        En Attente de Réception
                    @else
                        {{ $demande->statut }}
                    @endif
                </span>
            </div>
        </div>
    </div>
    
    <div class="section">
        <h2>INFORMATIONS DE L'EMPLOYÉ</h2>
        <div class="info-grid">
            <div class="info-item">
                <span class="info-label">Nom:</span>
                <span class="info-value">{{ $demande->Utilisateur->nom ?? 'N/A' }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Prénom:</span>
                <span class="info-value">{{ $demande->Utilisateur->prenom ?? 'N/A' }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Département:</span>
                <span class="info-value">{{ $demande->Utilisateur->Departement->name ?? 'N/A' }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Email:</span>
                <span class="info-value">{{ $demande->Utilisateur->email ?? 'N/A' }}</span>
            </div>
        </div>
    </div>
    
    <div class="section">
        <h2>DÉTAILS DU PRODUIT</h2>
        <div class="info-grid">
            <div class="info-item">
                <span class="info-label">Produit:</span>
                <span class="info-value">{{ $demande->DemandeServiceAchat->nom_produit ?? 'N/A' }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Quantité:</span>
                <span class="info-value">{{ $demande->DemandeServiceAchat->quantite ?? 'N/A' }} unités</span>
            </div>
            <div class="info-item">
                <span class="info-label">Montant Total:</span>
                <span class="info-value">{{ number_format($demande->DemandeServiceAchat->montant ?? 0, 2, ',', ' ') }} DHS</span>
            </div>
            <div class="info-item">
                <span class="info-label">Fournisseur:</span>
                <span class="info-value">{{ $demande->DemandeServiceAchat->Fournisseur->nom ?? $demande->DemandeServiceAchat->nom_fournisseur ?? 'N/A' }}</span>
            </div>
        </div>
    </div>
    
    <div class="section">
        <h2>DESCRIPTION</h2>
        <div class="info-item">
            <span class="info-value">{{ $demande->description_besoins ?? 'Aucune description fournie' }}</span>
        </div>
    </div>
    
    <div class="signature-section">
        <div class="signature-box">
            <div class="signature-title">Signature Service Achat</div>
        </div>
        <div class="signature-box">
            <div class="signature-title">Signature Responsable</div>
        </div>
    </div>
    
    <div class="footer">
        Document généré électroniquement par ProcureFlowr - {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}
    </div>
</body>
</html>