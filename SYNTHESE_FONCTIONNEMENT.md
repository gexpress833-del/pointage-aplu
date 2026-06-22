# Synthèse du Fonctionnement Global - Système de Pointage Biométrique

## Vue d'ensemble

Application Laravel de **pointage biométrique par reconnaissance faciale** avec synthèse vocale personnalisée et gestion administrative multi-rôles.

---

## Architecture Technique

### Stack
- **Backend** : Laravel 13 + PHP 8.3 + MySQL
- **Frontend** : Blade + Tailwind CSS + Dark Mode
- **IA** : Face-API.js (reconnaissance faciale dans le navigateur)
- **TTS** : Web Speech API (voix française Google)
- **Exports** : CSV natif + PDF (DomPDF)

---

## Flux de Fonctionnement Principal

### 1. PAGE DE POINTAGE (Publique) `/pointage`

```
┌─────────────────────────────────────────────────────────────┐
│                    PAGE DE POINTAGE                          │
│                      (Accessible à tous)                      │
└─────────────────────────────────────────────────────────────┘
                            │
                            ▼
┌─────────────────────────────────────────────────────────────┐
│  1. CHARGEMENT DES MODÈLES IA (face-api.js)                  │
│     • tinyFaceDetector + faceLandmark68 + faceRecognition  │
│     • Téléchargement depuis /public/models/                  │
└─────────────────────────────────────────────────────────────┘
                            │
                            ▼
┌─────────────────────────────────────────────────────────────┐
│  2. CHARGEMENT DES AGENTS (API `/api/agents/descriptors`)    │
│     • Récupère : id, nom, postnom, prenom, sexe,           │
│       matricule, fonction, descriptor (vecteur facial 128D)  │
└─────────────────────────────────────────────────────────────┘
                            │
                            ▼
┌─────────────────────────────────────────────────────────────┐
│  3. DÉTECTION FACIALE EN TEMPS RÉEL                         │
│     • Flux webcam analysé frame par frame                    │
│     • Détection des points caractéristiques du visage        │
│     • Vérification du clignement des yeux (anti-fraude)      │
└─────────────────────────────────────────────────────────────┘
                            │
                            ▼
┌─────────────────────────────────────────────────────────────┐
│  4. RECONNAISSANCE FACIALE                                  │
│     • Comparaison vecteur facial vs labeledDescriptors       │
│     • Score de similarité (threshold : 0.6)                  │
│     • Sélection du meilleur match                            │
└─────────────────────────────────────────────────────────────┘
                            │
                            ▼
┌─────────────────────────────────────────────────────────────┐
│  5. VALIDATION PRÉSENCE (API POST `/api/pointage`)          │
│     • Premier pointage → Enregistre heure_arrivee           │
│     • Deuxième pointage → Enregistre heure_depart           │
│     • Statut : "present" ou "retard" (selon horaire limite)  │
└─────────────────────────────────────────────────────────────┘
                            │
                            ▼
┌─────────────────────────────────────────────────────────────┐
│  6. SYNTHÈSE VOCALE PERSONNALISÉE                           │
│     • Détection sexe : "Monsieur" (M) ou "Madame" (F)        │
│     • Utilise le prénom de la base de données                │
│     • Messages :                                             │
│       - Arrivée : "Bienvenue, Monsieur Daniel.               │
│         Bonne journée."                                      │
│       - Départ : "Au revoir, Madame Marie. À bientôt,       │
│         et excellente journée." (ton descendant)            │
│     • Améliorations phonétiques : "U" → "OU", noms corrigés  │
└─────────────────────────────────────────────────────────────┘
```

---

## Gestion des Agents

### Structure d'un Agent
```php
{
  "id": 1,
  "nom": "Muela",           // Nom de famille
  "postnom": "Mutombo",     // Postnom (optionnel)
  "prenom": "Daniel",       // Prénom (obligatoire)
  "sexe": "M",              // M = Masculin, F = Féminin
  "matricule": "AS101",
  "fonction": "Directeur",
  "division": "Technique",
  "bureau": "Bureau 101",
  "cabinet": "president",   // ou null pour admin
  "photo": "photos/daniel.jpg",
  "descriptor": [0.123, -0.456, ...] // Vecteur facial 128D
}
```

### Affichage : `nom_complet` = nom + postnom + prénom
**Exemple** : "Muela Mutombo Daniel"

---

## Système de Rôles et Permissions

```
┌─────────────────────────────────────────────────────────────┐
│                    UTILISATEURS                              │
├─────────────────────────────────────────────────────────────┤
│                                                              │
│  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐         │
│  │   ADMIN     │  │     RH      │  │ CABINET_    │         │
│  │  (Super)    │  │             │  │   ADMIN     │         │
│  └──────┬──────┘  └──────┬──────┘  └──────┬──────┘         │
│         │                 │                 │               │
│         ▼                 ▼                 ▼               │
│  • Tout voir        • Agents sans      • Son cabinet       │
│  • Tout créer       cabinet uniquement  uniquement         │
│  • Tout modifier    • Gestion RH         • Gestion agents   │
│  • Supprimer        • Rapports RH        • Rapports filtrés │
│  • Paramètres       • Export CSV/PDF                        │
│  • Logs système                                             │
│                                                              │
└─────────────────────────────────────────────────────────────┘
```

---

## Module Rapports

### Périodes disponibles
| Période | Plage | Label affiché |
|---------|-------|---------------|
| `day` | Jour unique | 02/05/2026 |
| `week` | Semaine | Semaine du 28/04/2026 au 04/05/2026 |
| `month` | Mois | Mois de mai 2026 |
| `year` | Année | Année 2026 |

### Filtres
- **Par agent** : Liste déroulante (scopée selon rôle)
- **Par date** : Date de référence

### Exports
- **CSV** : UTF-8 avec BOM, séparateur `;`
- **PDF** : A4 paysage, avec en-tête institutionnel

---

## Dashboard - Indicateurs en temps réel

### Statistiques affichées
```
┌─────────────────────────────────────────────────────────────┐
│                     DASHBOARD                                │
├─────────────────────────────────────────────────────────────┤
│  [X] Agents        [Y] Présents Jour    [Z] Retards Jour    │
│  total             Taux présence %      Présents Mois        │
│                    Ponctualité %        Retards Mois         │
├─────────────────────────────────────────────────────────────┤
│  GRAPHE 14 JOURS : Présents vs Retards (barres)            │
├─────────────────────────────────────────────────────────────┤
│  RÉPARTITION PAR CABINET (camembert)                        │
├─────────────────────────────────────────────────────────────┤
│  TOP 5 RETARDATAIRES DU MOIS                                │
├─────────────────────────────────────────────────────────────┤
│  POINTAGES RÉCENTS (8 dernières entrées)                    │
└─────────────────────────────────────────────────────────────┘
```

**Tout est scopé** selon le cabinet de l'utilisateur connecté.

---

## Algorithmes Clés

### 1. Reconnaissance Faciale
```javascript
// FaceMatcher avec threshold permissif
const matcher = new faceapi.FaceMatcher(labeledDescriptors, 0.6);
const best = matcher.findBestMatch(descriptor);

if (best.distance < 0.6) {
  // Match trouvé → Valider pointage
}
```

### 2. Détection du Statut (Présent/Retard)
```php
$heureLimite = Setting::scheduleFor($agent)['heure_limite']; // "08:00"
$now = Carbon::now();

$statut = $now->greaterThan(Carbon::createFromFormat('H:i', $heureLimite)) 
    ? 'retard' 
    : 'present';
```

### 3. Calcul du Taux de Présence
```php
$tauxPresence = ($presentsJour / $totalAgents) * 100;
$tauxPonctualite = (($presentsMois - $retardsMois) / $presentsMois) * 100;
```

---

## Routes Principales

### Publiques
| Route | Méthode | Fonction |
|-------|---------|----------|
| `/` | GET | Page d'accueil |
| `/pointage` | GET | Interface pointage |
| `/api/agents/descriptors` | GET | Liste agents pour reconnaissance |
| `/api/pointage` | POST | Valider présence |
| `/api/pointage/echec` | POST | Logger échec/fraude |

### Authentifiées (Admin, RH, Cabinet_Admin)
| Route | Fonction |
|-------|----------|
| `/dashboard` | Tableau de bord |
| `/agents` | Liste agents |
| `/agents/create` | Créer agent (avec capture photo) |
| `/agents/{id}` | Détails agent |
| `/agents/{id}/edit` | Modifier agent |
| `/presences` | Liste présences du jour |
| `/rapports` | Rapports filtrés |
| `/rapports/csv` | Export CSV |
| `/rapports/pdf` | Export PDF |

### Admin uniquement
| Route | Fonction |
|-------|----------|
| `/parametres` | Configuration (horaires) |
| `/utilisateurs` | Gestion utilisateurs |
| `/logs` | Logs système |

---

## Fonctionnalités Spéciales

### 🎤 Synthèse Vocale (TTS)
- **Détection auto** du sexe → "Monsieur"/"Madame"
- **Prénom** utilisé pour personnalisation
- **Voix priorisée** : Google Français > Microsoft > autres
- **Corrections phonétiques** :
  - "U" → "OU"
  - "MIUELA" → "Mouéla"
  - "SIPIKA" → "Sipika"
  - "NTAMBWE" → "Ntamboué"
  - "MBUYI" → "Mbouyi"
  - "KABWE" → "Kaboué"

### 🌙 Dark Mode
- Détection préférence système
- Persistance localStorage
- Toggle manuel disponible
- Classes Tailwind `dark:`

### 📸 Capture Photo
- Canvas depuis flux webcam
- Redimensionnement 300x300
- Stockage `storage/app/public/photos/`
- Affichage circular border

---

## Schéma de Base de Données

```sql
agents
├── id, nom, postnom, prenom, sexe (M/F)
├── matricule, fonction, division, bureau
├── cabinet (enum ou null)
├── photo (path), descriptor (JSON 128 floats)
└── timestamps

presences
├── id, agent_id (FK)
├── date, heure_arrivee, heure_depart
└── statut (present/retard)

users
├── id, name, email, password
├── role (admin/rh/cabinet_admin)
└── cabinet (pour cabinet_admin)

settings
├── id, key, value, cabinet (nullable)
└── Gestion horaires spécifiques par cabinet
```

---

## Points Forts du Système

1. **Reconnaissance 100% locale** → Aucune donnée faciale ne quitte le réseau
2. **Multi-cabinet** → Isolation stricte des données par cabinet
3. **Anti-fraude** → Détection du clignement des yeux obligatoire
4. **Voix naturelle** → Synthèse avec prénom et ton adapté au sexe
5. **Exports professionnels** → PDF institutionnel avec logos officiels
6. **Responsive + Dark Mode** → Utilisable jour/nuit sur tous appareils

---

## Cas d'Usage Quotidien

### Matin - Premier Pointage
1. Agent arrive → Se place devant la caméra
2. Système détecte le visage + clignement
3. Reconnaissance : "Daniel Muela"
4. API enregistre : `heure_arrivee = 07:45`
5. Voix : "**Bienvenue, Monsieur Daniel. Bonne journée.**"
6. Affichage confirmation avec heure

### Soir - Départ
1. Même processus de reconnaissance
2. API détecte présence existante → Ajoute `heure_depart`
3. Voix : "**Au revoir, Monsieur Daniel. À bientôt, et excellente journée.**"

---

*Document généré le 2 mai 2026 - Système de Pointage Biométrique - Assemblée Provinciale du Lualaba*
