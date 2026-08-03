# Karting Tipazia Parc — Application de Gestion

Application complète de gestion pour le karting de Tipazia Parc (Tipaza, Algérie) :
réservations, karts, personnel, caisse, statistiques et stocks.

## Stack technique
- **Backend** : Laravel 11 (PHP 8.2+) + MySQL, API RESTful, authentification JWT
- **Frontend** : React 18 + Vite + Tailwind CSS, react-router-dom, recharts, sweetalert2

## Structure du projet
```
karting-app/
├── database/schema.sql        # Script SQL complet (tables, clés, index)
├── backend/                   # API Laravel
│   ├── app/Models/
│   ├── app/Http/Controllers/Api/
│   ├── app/Http/Requests/
│   ├── app/Http/Resources/
│   ├── app/Http/Middleware/RoleMiddleware.php
│   ├── app/Exports/SessionsExport.php
│   ├── database/seeders/
│   ├── resources/views/tickets/session.blade.php
│   ├── routes/api.php
│   ├── bootstrap/app.php
│   ├── config/{auth,cors,jwt}.php
│   └── composer.json / .env.example
└── frontend/                  # Application React
    ├── src/pages/              (Login, Dashboard, Reservations, Karts,
    │                            Personnel, Caisse, Statistiques, Stocks)
    ├── src/components/layout/Layout.jsx
    ├── src/components/ui/     (StatCard, Modal)
    ├── src/context/AuthContext.jsx
    ├── src/services/api.js
    └── package.json / vite.config.js / .env.example
```

## Installation — Backend

1. Créer un projet Laravel neuf, puis copier le contenu du dossier `backend/`
   par-dessus (ou fusionner) :
   ```bash
   composer create-project laravel/laravel karting-backend
   cd karting-backend
   # copier app/, database/, routes/, resources/, config/, bootstrap/app.php,
   # composer.json et .env.example fournis dans ce livrable
   ```

2. Installer les dépendances :
   ```bash
   composer install
   ```

3. Configurer l'environnement :
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Renseigner `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` dans `.env`.

4. Créer la base de données puis importer le schéma SQL :
   ```bash
   mysql -u root -p -e "CREATE DATABASE karting_tipazia CHARACTER SET utf8mb4"
   mysql -u root -p karting_tipazia < ../database/schema.sql
   ```
   *(Alternative : utiliser `php artisan migrate` si vous préférez convertir le
   schéma SQL en migrations Laravel.)*

5. Générer la clé JWT :
   ```bash
   php artisan jwt:secret
   ```

6. Peupler la base avec les données de test (10 karts, 10 employés, 6 clients,
   4 comptes de connexion) :
   ```bash
   php artisan db:seed
   ```

7. Lancer le serveur :
   ```bash
   php artisan serve
   ```
   L'API est disponible sur `http://localhost:8000/api`.

### Comptes de test (mot de passe : `password123`)
| Rôle | Email |
|---|---|
| Superviseur | superviseur@tipaziaparc.dz |
| Accueil | accueil@tipaziaparc.dz |
| Pistard | pistard@tipaziaparc.dz |
| Mécanicien | mecanicien@tipaziaparc.dz |

## Installation — Frontend

```bash
cd frontend
npm install
cp .env.example .env
npm run dev
```
L'application est disponible sur `http://localhost:5173`.

## Fonctionnalités principales
- Attribution automatique du kart disponible le moins usé lors d'une réservation
- Calcul automatique du tarif selon le type de session (grille officielle)
- Chrono départ/arrêt avec mise à jour automatique des heures moteur
- Alerte automatique dès qu'un kart atteint 40h depuis sa dernière révision
- Tableau de bord avec KPIs (CA du jour, sessions, taux de remplissage)
- Historique client consultable par numéro de téléphone
- Impression de tickets PDF (format ticket de caisse 80mm)
- Export des rapports de sessions en Excel
- Contrôle d'accès par rôle (superviseur / accueil / pistard / mécanicien)

## Notes de déploiement
- Changer immédiatement les mots de passe des comptes de test en production
- Adapter `FRONTEND_URL` dans `.env` du backend pour la configuration CORS
- Adapter `VITE_API_URL` dans `.env` du frontend pour pointer vers l'API de production
