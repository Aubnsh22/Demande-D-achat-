# Système de Protection des Rôles

## Vue d'ensemble

Un système complet de protection basé sur les rôles a été mis en place pour empêcher les utilisateurs d'accéder aux pages qui ne correspondent pas à leur rôle.

## Mapping des Rôles

| Role ID | Nom du Rôle      | Dashboard                    |
|---------|------------------|------------------------------|
| 1       | Employee         | `/home/employee`             |
| 2       | Responsable      | `/home/responsable`          |
| 3       | Directeur        | `/home/directeur`            |
| 4       | Service Achat    | `/home/service_achat`        |
| 5       | Admin            | `/admin.home`                |
| 6       | Comptable        | `/home/comptable`            |

## Fichiers Modifiés

### 1. Nouveau Middleware : `CheckRole`
**Emplacement:** `app/Http/Middleware/CheckRole.php`

Ce middleware vérifie si l'utilisateur a le bon rôle pour accéder à une route. Si non, il redirige automatiquement vers le dashboard approprié.

### 2. Configuration du Middleware
**Emplacement:** `bootstrap/app.php`

Le middleware `CheckRole` a été enregistré avec l'alias `role`.

### 3. Routes Protégées
**Emplacement:** `routes/web.php`

Toutes les routes ont été protégées avec le middleware approprié :

#### Dashboards
- `employee.home` → Employee uniquement
- `responsable.home` → Responsable uniquement
- `directeur.home` → Directeur uniquement
- `service_achat.home` → Service Achat uniquement
- `admin.home` → Admin uniquement
- `comptable.home` → Comptable uniquement

#### Sections Protégées

**Employee:**
- Création et gestion des demandes
- Consultation de ses propres demandes
- Gestion de son profil

**Responsable:**
- Consultation et validation des demandes de son département
- Gestion de son profil

**Directeur:**
- Consultation de toutes les demandes validées
- Suivi des réceptions
- Téléchargement des rapports
- Suivi des clôtures

**Service Achat:**
- Gestion des demandes d'achat
- Création des bandes de commande
- Gestion des réceptions
- Suivi des factures

**Comptable:**
- Consultation des demandes reçues
- Clôture des demandes

**Admin:**
- Création de comptes
- Gestion des utilisateurs
- Activation/désactivation des comptes

### 4. Page d'Erreur 403
**Emplacement:** `resources/views/errors/403.blade.php`

Une page d'erreur personnalisée s'affiche quand un utilisateur tente d'accéder à une page non autorisée, avec un bouton de retour vers son dashboard.

## Comment ça Marche

### Exemple d'utilisation dans les routes

```php
// Route protégée pour employee uniquement
Route::get('/demandes', [DemandeController::class, 'index'])
    ->middleware('role:employee');

// Route protégée pour plusieurs rôles
Route::get('/consultations', [Controller::class, 'index'])
    ->middleware('role:employee,responsable');
```

### Flux de Protection

1. **Utilisateur tente d'accéder à une route**
2. **Middleware `auth` vérifie** si l'utilisateur est connecté
3. **Middleware `role` vérifie** si l'utilisateur a le bon rôle
4. **Si autorisé:** Accès accordé
5. **Si refusé:** Redirection vers le dashboard de l'utilisateur avec message d'erreur

## Sécurité Renforcée

### Avant
- Aucune protection basée sur les rôles
- N'importe quel utilisateur connecté pouvait accéder à n'importe quelle page
- Risque de manipulation de données

### Après
- Chaque route est protégée par rôle
- Redirection automatique en cas d'accès non autorisé
- Message d'erreur clair pour l'utilisateur
- Traçabilité des tentatives d'accès

## Test du Système

Pour tester, essayez de :
1. Vous connecter en tant qu'employee
2. Tenter d'accéder à `/admin.home`
3. Vous serez redirigé vers `/home/employee` avec un message d'erreur

## Maintenance Future

Pour ajouter une nouvelle route protégée :

```php
Route::get('/nouvelle-route', [Controller::class, 'method'])
    ->middleware(['auth', 'role:nom_du_role']);
```

Pour modifier les rôles autorisés, éditez le fichier `CheckRole.php` dans la section `$roleMap`.
