# Installation de la plateforme Odin

## Pré-requis

- Un serveur Linux avec Apache
- PHP avec l’extension `mysqli`
- MariaDB (ou MySQL compatible)
- Composer

## 1) Récupérer le code

Dans le dossier servi par Apache, clonez le dépôt :

```bash
git clone <url-du-depot> odin_v2
cd odin_v2
```

En production, vous pouvez cloner directement la branche principale :

```bash
git clone -b main <url-du-depot> odin_v2
cd odin_v2
```

## 2) Préparer le fichier `.env` de l’installateur

L’installateur lit son fichier de configuration dans `install/.env`.
Après le clone, renommez le modèle :

```bash
mv install/.env.example install/.env
```

## 3) Installer les dépendances PHP

```bash
composer install --no-dev --optimize-autoloader
```

## 4) Préparer les droits d’écriture

L’installateur doit pouvoir écrire un fichier `.env` dans chaque dossier applicatif
(par exemple `perso/`).

Exemple (à adapter à votre environnement) :

```bash
sudo chown -R www-data:www-data /var/www/odin_v2
sudo chmod -R u+rwX,go-rwx /var/www/odin_v2
```

## 5) Préparer la base de données

Créez une base nommée `odin_v2` (vide).

```sql
CREATE DATABASE odin_v2 CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
```

> L’installateur supprime puis recrée cette base.
> Utilisez un compte SQL ayant les droits nécessaires.

## 6) Lancer l’installateur web

Accédez à l’URL de l’installateur depuis votre navigateur :

`https://<votre-hote>/install/`

Renseignez le formulaire :

- **Application** : utilisateur de développement et chemin de log
- **Base MariaDB** : hôte, utilisateur, mot de passe
- **LDAP** (optionnel)
- **ADE** (optionnel)

Puis validez.

## 7) Vérifier le résultat

Quand l’installation se termine, la page affiche `INSTALLATION COMPLETE.`.

L’installateur génère alors un fichier `.env` dans chaque application et initialise
la base `odin_v2`.

Vous pouvez ensuite ouvrir l’application, par exemple :

`https://<votre-hote>/perso/`

## 8) Restaurer / durcir les droits après installation

Une fois l’installation terminée, appliquez le principe du moindre privilège :

- retirez les droits d’écriture non nécessaires ;
- limitez l’accès en écriture aux seuls fichiers réellement modifiables en production
  (par exemple les logs).

Exemple :

```bash
sudo chown -R <utilisateur-admin>:www-data /var/www/odin_v2
sudo find /var/www/odin_v2 -name ".env" -type f -exec chmod 640 {} \;
sudo find /var/www/odin_v2 -maxdepth 1 -mindepth 1 -type d -exec chmod 750 {} \;
```

Adaptez ces commandes à votre politique de sécurité et au compte utilisé par Apache.

## Dépannage

- Si la page indique que l’installation a déjà été faite, vérifiez la présence d’un
  fichier `.env` dans les dossiers applicatifs.
- Si des dossiers sont signalés non inscriptibles, corrigez les droits puis relancez.
- En cas d’erreur SQL, vérifiez l’hôte, les identifiants, et les privilèges du compte
  de base de données (création/suppression de schéma, tables, contraintes).