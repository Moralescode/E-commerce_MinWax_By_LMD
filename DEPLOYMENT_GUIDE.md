# Guide de déploiement Kawsara SN

## Étape 1 : Créer le dépôt GitHub

1. Allez sur [github.com](https://github.com) et connectez-vous
2. Cliquez sur le bouton "+" en haut à droite > "New repository"
3. Configurez :
    - **Repository name** : `kawsara-ecommerce`
    - **Description** : E-commerce store for Kawsara SN
    - **Public** ou **Private** : Choisissez "Private" pour la sécurité
    - **Add a README file** : Non (nous avons déjà le code)
    - **Add .gitignore** : Non (nous avons déjà configured)
    - **Choose a license** : MIT
4. Cliquez sur "Create repository"

## Étape 2 : Connecter le dépôt local à GitHub

Une fois le dépôt créé, GitHub vous montrera les commandes. Utilisez ces commandes dans votre terminal :

```bash
git remote add origin https://github.com/VOTRE_NOM_UTILISATEUR/kawsara-ecommerce.git
git branch -M main
git push -u origin main
```

## Étape 3 : Déployer sur Render.com

### Option A : Déploiement automatique avec render.yaml

1. Créez un compte sur [render.com](https://render.com)
2. Cliquez sur "New +" > "Web Service"
3. Sélectionnez votre dépôt GitHub `kawsara-ecommerce`
4. Configurez :
    - **Name** : `kawsara-ecommerce`
    - **Environment** : PHP
    - **Build Command** : `composer install --no-interaction --prefer-dist --optimize-autoloader`
    - **Start Command** : `php artisan serve --host=0.0.0.0 --port=$PORT`
5. Cliquez sur "Create Web Service"

### Option B : Configuration manuelle

Ajoutez ces variables d'environnement dans Render :

```
APP_NAME=Kawsara SN
APP_ENV=production
APP_DEBUG=false
APP_URL=https://votre-site.onrender.com
APP_KEY=(générez avec php artisan key:generate)

DB_CONNECTION=pgsql
DB_HOST=db.sxtmwkqlwfjlllverxzr.supabase.co
DB_PORT=5432
DB_DATABASE=postgres
DB_USERNAME=postgres
DB_PASSWORD=e-commerce01#µ
```

## Étape 4 : Lancer les migrations

Une fois le déploiement terminé, exécutez dans le terminal Render :

```bash
php artisan migrate --force
php artisan db:seed --class=KawsaraSettingSeeder
```

## Félicitations ! 🎉

Votre site Kawsara SN est maintenant en ligne !
