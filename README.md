# SAE Site PHP

Site marchand pour la société "Lego".

## Membres du projet

- Chianti GALLY
- Andy MÉTHION
- Pacôme MORICEAU-MOINARD
- Matys RACAPÉ
- Angelo SALGUEIRO-FRÉMONT

## Structure du projet

- **analyse/** : Rendu analyse
- **anglais/** : Lien vers la diapositive pour l'oral
- **app_php/** : Configuration de l'environnement Docker (Dockerfile, vhost Apache, etc.).
- **communication/** : Rendu Communication.
- **data/CI4/** : Code source du site avec CodeIgniter 4
- **design-pattern/** : Rendu design pattern
- **dev-efficace/** : Rendu dev efficace
- **figma/** : Maquettes de l'interface utilisateur.
- **réseau/** : Rendu réseau.
- **scripts/** : Scripts podman/docker
- **UML/** : Diagrammes UML

## Installation et Démarrage

### 1. Démarrer l'environnement

Utilisez le script fourni pour lancer les conteneurs  (à la racine):

```bash
scripts/create.sh
```

### 2. Copie des fichiers

Une fois le conteneur lancé :

```bash
scripts/push.sh
```

### 2. Initialisation de la base de données

Une fois le conteneur lancé, vous devez initialiser la base de données (migrations et seeds).

Accédez au terminal du conteneur :

```bash
scripts/terminal.sh
```

Une fois dans le conteneur (`/var/www/html`), exécutez les commandes suivantes :

```bash
cd CI4
```

```bash
# Installation des dépendances (si nécessaire)
composer install

# Migrations de la base de données
php spark migrate

# Remplissage de la base de données (Seeds)
php spark db:seed AllSeeder
```