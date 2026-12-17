# RESLVD Easy Backup – Sauvegarde et restauration

Avant une mise à jour, sauvegardez les fichiers et la base de données de WordPress dans un seul ZIP, sur votre ordinateur ou votre serveur.

[Voir la visite guidée de 20 secondes](https://reslvd.com/reslvd-easy-backup/#tour-title)

## Configuration initiale

1. Installez **RESLVD Easy Backup** depuis le répertoire WordPress ou téléversez `reslvd-easy-backup.2.1.2.zip` via **Extensions → Ajouter une extension → Téléverser une extension**. Activez l’extension.
2. Ouvrez **Easy Backup → Réglages**. Pour sauvegarder sur le serveur, laissez **Choisir automatiquement le dossier de sauvegarde** activé. Pour choisir le chemin, désactivez cette option et indiquez sous **Dossier de sauvegarde** un dossier privé accessible en écriture hors de WordPress et de la racine web publique.
3. Sous **Tables de la base de données**, **Avec préfixe WordPress** suffit généralement. L’option **Toutes les tables** inclut les tables des autres applications de cette base. L’importation les remplacera aussi.
4. Pour recevoir les notifications, vérifiez l’adresse et cochez la case. **Envoyer un e-mail de test** permet de tester l’envoi sans enregistrer les modifications.
5. Cliquez sur **Enregistrer les réglages**.

## Enregistrer le ZIP sur l’ordinateur

**Easy Backup → Sauvegardes → Enregistrer le ZIP sur l’ordinateur**. Gardez cet onglet ouvert et attendez la fin de la sauvegarde avant de modifier le site. Conservez le ZIP non chiffré en lieu sûr.

Utilisez HTTPS et un navigateur récent. Sans accès direct aux fichiers, le navigateur peut garder jusqu’à 256 Mio en mémoire. Pour les sauvegardes plus volumineuses, utilisez un navigateur avec accès direct ou enregistrez le ZIP sur le serveur.

## ZIP sur votre serveur

1. Ouvrez **Easy Backup → Sauvegardes** et vérifiez le contenu prévu sous **Sauvegarder votre site**.
2. Cliquez sur **Sauvegarder**. Gardez cet onglet ouvert et attendez la fin de la sauvegarde avant de modifier le site.
3. Cliquez sur **Télécharger la sauvegarde**. Par la suite, utilisez **Dernière sauvegarde → Télécharger le ZIP**.
4. Gardez une copie en lieu sûr hors du serveur. Le ZIP peut contenir des identifiants et des données personnelles.

**Connexion interrompue ?** Rouvrez Easy Backup et cliquez sur **Reprendre**. En cas d’écriture interrompue, il faudra peut-être recommencer.

**Annuler** abandonne la sauvegarde en cours. **Supprimer** retire le ZIP du serveur. Les copies téléchargées restent intactes.

## Contenu du ZIP

- `site/` contient les fichiers ordinaires et les dossiers de `ABSPATH`, même vides.
- `database.sql.gz` contient l’export SQL compressé des tables choisies.
- `manifest.json` précise le site, la date, la version de WordPress, la sélection de tables et le nombre de fichiers.
- `external-config/wp-config.php` est inclus si le fichier de configuration est détecté juste au-dessus de `ABSPATH`. Les autres fichiers externes sont exclus.

## Restaurer le site manuellement

**Testez d’abord sur une installation distincte.**

**Sauvegardez d’abord les fichiers et la base de données de destination.** L’importation utilise `DROP TABLE IF EXISTS` pour remplacer les tables du même nom. Les données plus récentes risquent d’être perdues définitivement.

1. Décompressez le ZIP. Vérifiez le site, la date et la sélection dans `manifest.json`.
2. Copiez le contenu de `site/` dans le dossier WordPress. Si `wp-config.php` se trouvait un niveau au-dessus, replacez `external-config/wp-config.php` à cet endroit.
3. Décompressez **tous** les flux gzip de `database.sql.gz`. Dans un dossier vide, exécutez `gzip -dc database.sql.gz > database.sql`.
4. Vérifiez la **base de destination**. Importez le fichier SQL avec un client MySQL ou MariaDB.
5. Vérifiez les identifiants et le préfixe des tables dans `wp-config.php` ainsi que les URL du site. Pour changer de domaine, utilisez un outil de recherche et de remplacement compatible avec les données sérialisées.
6. Connectez-vous. Vérifiez les pages, les articles, les images et les fonctions principales.

## Prérequis et limites

- WordPress 6.4 ou version ultérieure en site unique, PHP 7.4 ou version ultérieure en 64 bits et zlib avec `gzencode()`. Les grandes archives utilisent ZIP64.
- **ZIP sur votre serveur** — Dossier privé accessible en écriture. Sous Unix, les droits `0700` doivent être possibles. Vérifiez que les alias du serveur web ne rendent pas le dossier public.
- Droits d’administration (`manage_options`). Les nonces de WordPress protègent aussi les requêtes. **Enregistrer le ZIP sur l’ordinateur** (`install_plugins`).
- La version gratuite crée des sauvegardes complètes manuelles, sans planification, sauvegarde incrémentielle, stockage cloud ni multisite.
- Les liens symboliques et les vues sélectionnées interrompent la sauvegarde. Des tables, champs ou dossiers volumineux peuvent dépasser les limites de mémoire ou de temps.
- Le dossier reste en place après la désinstallation. Conservez une copie externe avant de le supprimer.

## Notes techniques

**ZIP sur votre serveur** · **Espace.** Prévoyez de la place pour les fichiers non compressés, l’export SQL gzip, les fichiers temporaires et la sauvegarde précédente.

**ZIP sur votre serveur** · **Déroulement.** Le traitement se fait par étapes, sans Bash, `mysqldump` ni cron. Les fichiers de travail restent dans le dossier privé. L’identifiant de la tâche en cours est exclu de l’export.

**Cohérence.** Les tables sont lues successivement. De nouvelles commandes peuvent modifier les données. Au besoin, suspendez les écritures et faites aussi une sauvegarde cohérente du serveur. Les contrôles CRC du ZIP ne remplacent pas un test de restauration.

**E-mail.** L’acceptation par `wp_mail()` ne garantit pas la livraison. Vérifiez l’adresse, les indésirables et les réglages SMTP.

## Assistance

Assistance uniquement en anglais et en allemand.

Ouvrez **Easy Backup → Assistance** ou écrivez à [hello@reslvd.com](mailto:hello@reslvd.com). Consultez les réponses sous **Mes tickets**.

Le formulaire transmet à RESLVD par HTTPS l’URL du site, un identifiant de compte pseudonyme et les données du ticket. RESLVD vérifie la demande auprès du site. Les versions de l’extension, de WordPress et de PHP et l’état de zlib sont facultatifs. Les sauvegardes ne nécessitent aucun accès à l’assistance.

Aucune sauvegarde ni aucun journal n’est joint. N’envoyez ni mots de passe, ni journaux, ni fichiers privés. [Assistance et confidentialité](https://reslvd.com/support/)

## Soutenir Easy Backup

**[Offrez-moi un café… ou deux !](https://www.paypal.com/donate/?business=reslvd%40proton.me&item_name=RESLVD%20Easy%20Backup&currency_code=CHF)** Merci beaucoup ! ♥

## Licence

GPL-2.0-or-later · [Texte de la licence](../LICENSE.txt)

## Plugin Check signale l’ancien nom du dossier

Si Plugin Check attend `reslvd-manual-backup`, sélectionnez l’installation actuelle dans **Outils → Plugin Check**. Le chemin correct est `wp-content/plugins/reslvd-easy-backup/reslvd-easy-backup.php`.

Désactivez l’ancienne version et installez le ZIP actuel. Vérifiez l’installation avant de supprimer l’ancien dossier de l’extension. **Conservez le dossier privé des sauvegardes.**

Le nom reste **RESLVD Easy Backup** et le domaine de traduction `reslvd-easy-backup`. L’équipe de WordPress.org attribue le nom du répertoire. Renommer le ZIP ne le modifie pas.
