# 🏠 Plateforme de Gestion Immobilière

Une application web complète pour la gestion et la location de biens immobiliers, développée avec **Laravel 12**. 
Cette plateforme met en relation les propriétaires et les futurs locataires, avec une administration robuste pour gérer le contenu.

---

## ✨ Fonctionnalités Principales

### 🌍 Partie Publique (Front-Office)
- **Catalogue de biens** : Consultation des logements disponibles avec photos et détails.
- **Filtres de recherche** : Trouvez facilement un logement selon vos critères.
- **Prise de contact dashboard** : Formulaire de contact direct pour chaque annonce.
- **Pages institutionnelles** : À propos, Contact général.

### 👤 Espace Propriétaire
- **Tableau de bord** : Vue synthétique de vos propriétés.
- **Gestion des annonces** : 
  - Création et modification de biens.
  - Gestion de la galerie photos.
  - Suivi du statut de publication (En attente, Publié).
- **Statut d'occupation** : Marquage des biens comme "Loués".

### 🛡️ Espace Administrateur (Back-Office)
- **Dashboard Global** : Statistiques et vue d'ensemble de l'activité.
- **Modération** : Système d'approbation ou de rejet des nouvelles annonces soumises par les propriétaires.
- **Gestion des Utilisateurs** : Vue détaillée des propriétaires inscrits.
- **Gestion des Biens** : Contrôle total sur toutes les annonces (édition, suppression, photos).
- **Gestion des Contacts** : Suivi des demandes de contact reçues via le site.

---

## 🛠️ Stack Technique

- **Framework Backend** : [Laravel 12](https://laravel.com)
- **Langage** : PHP 8.2+
- **Frontend** : 
  - [Blade Templates](https://laravel.com/docs/blade) (Moteur de template)
  - [Tailwind CSS](https://tailwindcss.com) (Styling)
  - [Alpine.js](https://alpinejs.dev) (Interactivité légère)
- **Build Tool** : [Vite](https://vitejs.dev)
- **Base de données** : SQLite (par défaut) / MySQL / PostgreSQL

---

## 🚀 Installation et Configuration

Suivez ces étapes pour lancer le projet en local :

### 1. Prérequis
Assurez-vous d'avoir installé :
- PHP >= 8.2
- Composer
- Node.js & NPM

### 2. Cloner le projet
```bash
git clone https://github.com/votre-utilisateur/votre-projet.git
cd immobilier
```

### 3. Installer les dépendances
Backend (PHP) :
```bash
composer install
```

Frontend (JS/CSS) :
```bash
npm install
```

### 4. Configuration de l'environnement
Copiez le fichier d'exemple et générez la clé d'application :
```bash
cp .env.example .env
php artisan key:generate
```

### 5. Base de données
Configurez votre fichier `.env` si nécessaire (par défaut SQLite est configuré), puis lancez les migrations :
```bash
php artisan migrate
```
*(Optionnel) Si vous avez des seeders pour des données de test :*
```bash
php artisan db:seed
```

### 6. Lancer l'application
Vous aurez besoin de deux terminaux :

Term 1 (Serveur Laravel) :
```bash
php artisan serve
```

Term 2 (Compilation des assets Vite) :
```bash
npm run dev
```

L'application sera accessible sur `http://localhost:8000`.

---

## 🔑 Rôles et Accès (Développement)

Si vous utilisez les seeders par défaut, les comptes suivants peuvent être disponibles (à adapter selon votre `DatabaseSeeder`) :

- **Admin** : Accès au dashboard d'administration (`/admin/dashboard`)
- **Propriétaire** : Accès à la gestion des biens (`/owner/dashboard`)
- **Utilisateur** : Accès public uniquement

---

## 📄 Licence

Ce projet est sous licence [MIT](https://opensource.org/licenses/MIT).
