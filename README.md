# 🏠 Immo Manager V2

Application web de gestion d'agence immobilière construite avec **Laravel 11**, **Tailwind CSS** (design glassmorphism) et **MySQL**.

## ✨ Fonctionnalités

- 🔐 Authentification multi-rôles : **admin / gestionnaire / agent**
- 📊 Tableau de bord avec statistiques + graphiques (revenus, répartition des biens)
- 🏘️ Gestion complète des **biens immobiliers** (location/vente, photo, statuts, filtres)
- 👥 Gestion des **clients/propriétaires** (particuliers & professionnels)
- 🧾 Gestion des **locataires** avec garant, revenu, pièce d'identité
- 📑 **Contrats** (location ou vente) avec référence unique, caution, fréquence de paiement
- 💰 **Paiements** liés aux contrats avec méthodes multiples et historique
- 📅 Planification de **visites** avec statut (planifiée, effectuée, annulée, convertie)
- 🛡️ Administration des **utilisateurs** (admin uniquement)
- 🎨 Design moderne : **glassmorphism**, dégradés, blobs animés, dark sidebar

## 🛠️ Stack technique

| Brique | Techno |
|--------|--------|
| Backend | Laravel 11 (PHP 8.3) |
| Base de données | MySQL (utf8mb4) |
| Frontend | Tailwind CSS (CDN), Bootstrap Icons, Chart.js |
| Templates | Blade |
| Auth | Auth native Laravel |

## 🚀 Installation

### 1. Prérequis

- PHP 8.2+
- Composer
- MySQL ou MariaDB (via WAMP, XAMPP, Laragon…)
- Navigateur moderne

### 2. Installation

```powershell
# Cloner ou se placer dans le dossier
cd "Immo-Manager-V2"

# Installer les dépendances
composer install

# Copier le .env (déjà fait si vous avez créé via composer create-project)
copy .env.example .env
php artisan key:generate
```

### 3. Configuration `.env`

Adapter ces lignes selon votre installation MySQL :

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=immo_manager_v2
DB_USERNAME=root
DB_PASSWORD=votre_mot_de_passe
```

### 4. Démarrer MySQL puis créer la base + données

```powershell
# Créer la base
mysql -uroot -p -e "CREATE DATABASE immo_manager_v2 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# Lancer migrations + seeders
php artisan migrate:fresh --seed

# Créer le lien symbolique pour les images
php artisan storage:link
```

### 5. Lancer le serveur

```powershell
php artisan serve --host=127.0.0.1 --port=8080
```

Ouvrir `http://127.0.0.1:8080`

## 🔑 Comptes par défaut

| Rôle | Email | Mot de passe |
|------|-------|--------------|
| Admin | `admin@immo-manager.com` | `Admin123!` |
| Gestionnaire | `gestionnaire@immo-manager.com` | `Gest123!` |
| Agent | `agent@immo-manager.com` | `Agent123!` |

## 📂 Structure du projet

```
Immo-Manager-V2/
├── app/
│   ├── Http/Controllers/   # Controllers ressources + Auth + Dashboard
│   └── Models/             # Eloquent : User, Bien, Client, Locataire, Contrat, Paiement, Visiteur
├── database/
│   ├── migrations/         # Schémas de toutes les tables
│   └── seeders/            # Données de démo
├── resources/views/
│   ├── layouts/app.blade.php   # Layout principal (sidebar + navbar + flash)
│   ├── partials/               # sidebar, navbar, flash
│   ├── auth/login.blade.php    # Page de connexion glassmorphism
│   ├── dashboard.blade.php     # Tableau de bord avec graphiques
│   ├── biens/                  # CRUD biens (index, create, edit, show, _form)
│   ├── clients/, locataires/, contrats/, paiements/, visiteurs/, users/
└── routes/web.php          # 57 routes RESTful
```

## 🎨 Charte visuelle

- **Police** : Plus Jakarta Sans
- **Palette** : Indigo / Violet / Rose en dégradés
- **Effets** : `backdrop-filter: blur(20px)`, blobs animés, ombres douces
- **Composants** : cartes arrondies (rounded-2xl), boutons gradient avec hover-lift

## 📋 Modules CRUD

| Module | Route | Description |
|--------|-------|-------------|
| Dashboard | `/dashboard` | Statistiques globales + graphiques |
| Biens | `/biens` | Liste filtrable (type/statut/transaction) + cartes |
| Clients | `/clients` | Propriétaires/acheteurs particuliers ou professionnels |
| Locataires | `/locataires` | Avec infos garant, revenu, profession |
| Contrats | `/contrats` | Location ou vente, génération auto de référence |
| Paiements | `/paiements` | Liés à un contrat, multi-méthodes |
| Visites | `/visiteurs` | Planning calendaire |
| Utilisateurs | `/users` | (Admin) gestion des agents |

## 🔧 Commandes utiles

```powershell
# Réinitialiser la base et regénérer les données de démo
php artisan migrate:fresh --seed

# Vider tous les caches
php artisan optimize:clear

# Lister toutes les routes
php artisan route:list
```

## 📝 Notes

- Tailwind utilisé via **CDN** pour simplifier — pour la production, compiler via Vite (`npm install && npm run build`).
- Les images uploadées sont stockées dans `storage/app/public/biens` et accessibles via `/storage/biens/...`.
- Toutes les routes (sauf `/login`) sont protégées par le middleware `auth`.

---

© 2026 — Projet de fin d'études · Refonte moderne du projet Immo-Manager.
