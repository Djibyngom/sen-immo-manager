# 🚀 Déploiement sur Railway (gratuit)

Railway offre **5$ de crédit gratuit/mois** — largement suffisant pour cette application. Le déploiement prend ~10 minutes.

## 📋 Pré-requis

- Un compte **GitHub** (gratuit) → https://github.com/signup
- Un compte **Railway** (gratuit) → https://railway.app (connexion via GitHub)

---

## Étape 1 — Pousser le projet sur GitHub

### 1.1 Initialiser git et créer un repo

Ouvre un terminal dans le dossier `Immo-Manager-V2` :

```powershell
cd "C:\Users\bmd tech\OneDrive\Bureau\Jebreel\COURS\Semestre 5\Projet Final\Immo-Manager-V2"

git init
git add .
git commit -m "Initial commit - Immo Manager V2"
git branch -M main
```

### 1.2 Créer un dépôt sur GitHub

1. Va sur https://github.com/new
2. Nom du repo : `immo-manager`
3. **Ne coche RIEN** (pas de README, pas de .gitignore, pas de licence — on a déjà tout)
4. Clique **Create repository**

GitHub te montre une commande à exécuter, du genre :

```powershell
git remote add origin https://github.com/TON-PSEUDO/immo-manager.git
git push -u origin main
```

→ Copie-colle ces commandes dans ton terminal.

---

## Étape 2 — Créer le projet sur Railway

1. Va sur https://railway.app/dashboard
2. Clique **New Project** → **Deploy from GitHub repo**
3. Autorise Railway à accéder à ton compte GitHub si demandé
4. Sélectionne le repo `immo-manager`
5. Railway commence le build automatiquement (Nixpacks détecte Laravel)

⏳ Premier build : ~3-5 min. Le build va **échouer** la première fois car la base n'est pas encore configurée — c'est normal.

---

## Étape 3 — Ajouter la base MySQL

1. Dans ton projet Railway, clique **+ New** (en haut)
2. **Database** → **Add MySQL**
3. Railway provisionne une base MySQL en quelques secondes

---

## Étape 4 — Configurer les variables d'environnement

1. Clique sur le **service de ton app** (pas la base)
2. Onglet **Variables** → **Raw Editor**
3. Colle ces variables (remplace ce qui est entre `<>`) :

```env
APP_NAME=Immo Manager
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_URL=https://${{RAILWAY_PUBLIC_DOMAIN}}

APP_LOCALE=fr
APP_FALLBACK_LOCALE=fr

LOG_CHANNEL=stderr
LOG_LEVEL=error

DB_CONNECTION=mysql
DB_HOST=${{MySQL.MYSQLHOST}}
DB_PORT=${{MySQL.MYSQLPORT}}
DB_DATABASE=${{MySQL.MYSQLDATABASE}}
DB_USERNAME=${{MySQL.MYSQLUSER}}
DB_PASSWORD=${{MySQL.MYSQLPASSWORD}}

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=sync
FILESYSTEM_DISK=local
```

> Les `${{MySQL.XXX}}` sont des références Railway qui s'auto-remplissent.

4. **Générer l'APP_KEY** :
   - Sur ta machine locale, lance : `php artisan key:generate --show`
   - Copie le résultat (commence par `base64:...`) et colle-le dans la variable `APP_KEY` sur Railway

5. Clique **Update Variables** → Railway redéploie automatiquement.

---

## Étape 5 — Exposer le service publiquement

1. Dans le service de l'app, onglet **Settings**
2. Section **Networking** → **Generate Domain**
3. Railway te donne une URL du type `https://immo-manager-production.up.railway.app`

---

## Étape 6 — Initialiser la base avec les données de démo

Une fois le déploiement réussi, il faut **lancer le seeder** une seule fois :

1. Dans Railway, ouvre le service de ton app
2. Onglet **Settings** → **Service** → **Custom Start Command** (ou utilise la console)
3. **Option A — Via la console Railway** (recommandé) :
   - Clique sur **Logs** puis l'icône terminal (≥) en haut à droite si disponible
   - Lance : `php artisan db:seed --force`

3. **Option B — Modifier temporairement le Procfile** :
   - Edite `Procfile` localement :
     ```
     web: php artisan migrate --force && php artisan db:seed --force && php -S 0.0.0.0:$PORT -t public
     ```
   - `git add Procfile && git commit -m "seed once" && git push`
   - Une fois déployé et testé, remettre la version originale et re-push.

---

## ✅ Vérification

Va sur ton URL Railway (ex: `https://immo-manager-production.up.railway.app`) :

- Tu dois voir la **page de login glassmorphism**
- Identifiants : `admin@immo-manager.com` / `Admin123!`

---

## 🔧 Dépannage

### Le build échoue
Vérifie les logs dans Railway → onglet **Deployments** → clique sur le build → **View Logs**

### Erreur 500 sur le site
- Mets temporairement `APP_DEBUG=true` dans les variables Railway pour voir l'erreur
- **Remets `false` après avoir corrigé** pour ne pas exposer de stack traces

### Erreur "No application encryption key"
Tu as oublié de générer/coller `APP_KEY`. Refais l'étape 4.4.

### Erreur de connexion MySQL
Vérifie que les variables `DB_*` utilisent bien la syntaxe `${{MySQL.MYSQLHOST}}` (Railway les remplit dynamiquement).

### Les images uploadées disparaissent
Le stockage local de Railway n'est pas persistant. Pour la prod sérieuse, configure un **S3** (ou Cloudflare R2 / Bunny Storage) via le driver `s3` de Laravel.

---

## 💰 Coûts

- **Crédit gratuit Railway** : 5$/mois (sans carte bancaire au début)
- **Cette app consomme** : ~1-2$/mois en utilisation modérée
- Si tu dépasses, ajoute une carte (Hobby plan à 5$/mois fixe, ou pay-as-you-go)

---

## 🌐 Alternatives gratuites

Si Railway ne te convient pas :

| Plateforme | Free tier | Note |
|------------|-----------|------|
| **Render** | 750h/mois gratuit | DB PostgreSQL gratuite limitée, app s'endort après 15 min d'inactivité |
| **Fly.io** | 3 petites machines | Plus technique, mais très performant |
| **Vercel** | Gratuit | ❌ Ne supporte pas PHP nativement (pas adapté Laravel) |
| **InfinityFree** | 100% gratuit illimité | ⚠️ Performance variable, MySQL ok, idéal pour démo |

---

## 📚 Pour aller plus loin

- **Domaine personnalisé** : Railway → Settings → Custom Domain → ajoute ton domaine (gratuit avec Namecheap.me ou Cloudflare)
- **HTTPS** : automatique (Railway gère les certificats)
- **CI/CD** : à chaque `git push origin main`, Railway redéploie automatiquement
