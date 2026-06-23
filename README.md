# Pointage APLU - Système de Gestion de Présence

Système de pointage avec reconnaissance faciale pour l'Assemblée Provinciale du Lualaba.

## Installation

### Prérequis
- PHP >= 8.3
- Composer
- Node.js & NPM
- SQLite (par défaut) ou MySQL/PostgreSQL

### Étapes d'installation

1. **Cloner le repository**
```bash
git clone <repository-url>
cd pointage-aplu
```

2. **Installer les dépendances**
```bash
composer install
npm install
```

3. **Configuration de l'environnement**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Configurer la base de données**
Par défaut, le projet utilise SQLite. Pour MySQL, modifiez le fichier `.env` :
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pointage_aplu
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

5. **Exécuter les migrations**
```bash
php artisan migrate
```

6. **Compiler les assets**
```bash
npm run build
```

7. **Démarrer le serveur**
```bash
php artisan serve
```

L'application sera accessible sur `http://localhost:8000`

## Structure des Rôles

Le système utilise trois rôles principaux pour gérer les permissions :

### 1. Admin (Administrateur Principal)
- Accès complet à toutes les fonctionnalités
- Gestion des utilisateurs et des paramètres système
- Vue globale sur tous les agents (cabinets + administratif)
- Gestion des jours fériés
- Accès aux logs d'activité

### 2. RH (Ressources Humaines)
- Gestion des agents administratifs uniquement (sans cabinet)
- Consultation des présences et rapports pour le personnel administratif
- Création et gestion des congés
- Accès limité aux données des cabinets

### 3. Cabinet Admin (Administrateur de Cabinet)
- Gestion des agents d'un cabinet spécifique
- Configuration du nom de l'Honorable titulaire du cabinet
- Consultation des présences et rapports pour son cabinet
- Création et gestion des congés pour son cabinet

## Configuration des Horaires par Cabinet

Le système permet de configurer des horaires spécifiques pour chaque cabinet :

### Horaires Globaux (par défaut)
- Heure d'arrivée : 08:00
- Heure limite (sans retard) : 09:00
- Heure de sortie : 17:00

### Horaires par Cabinet
Les horaires spécifiques peuvent être configurés pour chaque cabinet :
- Cabinet de l'Hon. Président
- Cabinet de l'Hon. Vice-Président
- Cabinet de l'Hon. Rapporteur
- Cabinet de l'Hon. Rapporteur Adjoint
- Cabinet de l'Hon. Questeur

Pour configurer les horaires :
1. Connectez-vous en tant qu'admin
2. Allez dans `/parametres`
3. Modifiez les champs `heure_arrivee_[cabinet]` pour chaque cabinet

## Utilisation du Système de Pointage

### Page de Pointage (Kiosque)
La page de pointage `/pointage` est accessible publiquement pour les agents :
- Utilise la reconnaissance faciale pour identifier les agents
- Enregistre automatiquement les arrivées et départs
- Affiche les statistiques de présence de la semaine
- Protégée par rate limiting pour éviter les abus

### Gestion des Agents
- **Création** : Ajouter un agent avec photo et descripteur facial
- **Modification** : Mettre à jour les informations et le visage
- **Suppression** : Supprimer un agent et ses données associées
- **Recherche** : Filtrer par nom, matricule, fonction, division, bureau

### Gestion des Congés
- **Demande** : Créer une demande de congé avec dates et motif
- **Validation** : Approuver ou rejeter les demandes
- **Solde** : Suivi automatique du solde de congés annuels
- **Types** : Annuel, Maladie, Maternité (configurable)

### Rapports
- **Export CSV** : Exporter les données de présence
- **Export PDF** : Générer des rapports officiels avec visa
- **Périodes** : Jour, semaine, mois, année
- **Filtres** : Par agent, par période

## Tests

Pour exécuter les tests :
```bash
php artisan test
```

Les tests couvrent :
- Authentification et autorisation
- Gestion des agents et permissions par rôle
- Système de pointage
- Gestion des congés

## Développement

### Commandes utiles
```bash
# Lancer le serveur de développement
php artisan serve

# Lancer les workers de queue
php artisan queue:listen

# Voir les logs en temps réel
php artisan pail

# Nettoyer le cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear
```

### Structure du projet
- `app/Http/Controllers/` : Contrôleurs de l'application
- `app/Models/` : Modèles Eloquent
- `database/migrations/` : Migrations de base de données
- `resources/views/` : Vues Blade
- `routes/web.php` : Routes web

## Sécurité

- Authentification par session
- Protection CSRF activée
- Rate limiting sur les endpoints publics
- Validation des données biométriques
- Logs d'activité pour audit

## Support

Pour toute question ou problème, contactez l'équipe technique de l'Assemblée Provinciale du Lualaba.

## License

Ce projet est propriété de l'Assemblée Provinciale du Lualaba.
