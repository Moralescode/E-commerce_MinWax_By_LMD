# Guide de configuration Kawsara SN avec Supabase

## Étape 1 : Créer un compte Supabase

1. Allez sur [supabase.com](https://supabase.com)
2. Cliquez sur "Start your project"
3. Connectez-vous avec GitHub ou Google
4. Cliquez sur "New Project"

## Étape 2 : Configurer le projet Supabase

1. **Nom du projet** : `kawsara-ecommerce`
2. **Database Password** : Choisissez un mot de passe sécurisé (copiez-le, vous en aurez besoin)
3. **Region** : Choisir la région la plus proche (EU: Frankfurt ou Paris)
4. Cliquez sur "Create new project"
5. Attendez 2-3 minutes que le projet soit créé

## Étape 3 : Obtenir les identifiants de connexion

1. Dans le tableau de bord Supabase, allez dans **Settings** (icône ⚙️)
2. Cliquez sur **Database**
3. Dans la section "Connection string", copiez les informations :
    - **Host** : `db.xxxxxx.supabase.co` (remplacez xxxxxx par votre projet)
    - **Port** : `5432`
    - **Database** : `postgres`
    - **User** : `postgres`
    - **Password** : Votre mot de passe

## Étape 4 : Mettre à jour le fichier .env

Ouvrez le fichier `.env` et remplacez les valeurs :

```env
DB_HOST=votre-host-supabase.supabase.co
DB_DATABASE=postgres
DB_USERNAME=postgres
DB_PASSWORD=votre-mot-de-passe
```

## Étape 5 : Installer les dépendances et lancer les migrations

```bash
# Installer les dépendances
composer install

# Vider le cache
php artisan config:clear

# Lancer les migrations
php artisan migrate:fresh --seed
```

## Déploiement en ligne

### Option A : Render.com (Gratuit)

1. Créez un compte sur [render.com](https://render.com)
2. Connectez votre dépôt GitHub
3. Créez un nouveau "Web Service"
4. Configurez :
    - **Build Command** : `composer install --optimize-autoloader --no-dev`
    - **Start Command** : `php artisan serve`
5. Ajoutez les variables d'environnement (DB_HOST, DB_PASSWORD, etc.)

### Option B : Railway.app (Gratuit)

1. Créez un compte sur [railway.app](https://railway.app)
2. Cliquez sur "New Project" > "Deploy from GitHub repo"
3. Ajoutez les variables d'environnement dans l'onglet "Variables"

### Option C : Coolify (Auto-hébergement)

1. Installez Coolify sur votre serveur
2. Créez un nouveau projet
3. Connectez votre dépôt GitHub
4. Configurez la base de données PostgreSQL

## Commandes utiles

```bash
# Tester la connexion à la base de données
php artisan db:show

# Créer un nouveau seeder
php artisan make:seeder NomDuSeeder

# Recharger les seeders
php artisan db:seed --class=NomDuSeeder

# Ouvrir Tinker pour tester
php artisan tinker
```

## Résolution des problèmes

### Erreur de connexion à la base de données

- Vérifiez que le host Supabase est correct
- Assurez-vous que le mot de passe est correct
- Vérifiez que le pare-feu autorise les connexions

### Erreur de migration

- Si vous avez des erreurs avec les clés étrangères, vérifiez l'ordre des migrations
- Certaines migrations peuvent nécessiter des adjustments pour PostgreSQL

## Support

Pour toute question, consultez la documentation Laravel : https://laravel.com/docs
