# RESLVD Easy Backup – Guide de sauvegarde et de restauration

Sauvegardes manuelles pour **des installations WordPress uniques**. Aucun Bash, aucune commande `mysqldump`, aucun job planifié sur serveur, aucun inscription externe et aucune dépendance cloud.

## Installation

[Voir le flux de sauvegarde et les captures d’écran](https://reslvd.com/reslvd-easy-backup/#tour-title)

1. Dans WordPress, allez dans **Extensions → Ajouter une extension → Téléverser une extension** et sélectionnez `reslvd-easy-backup.2.0.1.zip`.
2. Activez l’extension, puis sélectionnez **Easy Backup** en haut de la barre latérale de l’administration de WordPress.
3. Vérifiez le dossier de sauvegarde suggéré. Il doit être **en dehors du répertoire racine public** et accessible par PHP. Si WordPress ne peut pas créer automatiquement le dossier, entrez un chemin absolu sur le serveur approprié et cliquez sur **Enregistrer les réglages**.
4. Choisissez d’exporter uniquement les tables portant le préfixe de WordPress ou toutes les tables de la base de données. Vous pouvez modifier l’adresse e-mail de notification. Par défaut, RESLVD Easy Backup utilise l’adresse d’administration de WordPress. Pour désactiver les notifications, ouvrez la rubrique Réglages.
5. Cliquez sur **Sauvegarder** et gardez l’onglet du navigateur ouvert. Une fois la sauvegarde terminée, téléchargez le fichier ZIP. Si la connexion est interrompue, rouvrez la page et cliquez sur **Reprendre**. Si le serveur détecte une interruption de l’écriture, la sauvegarde partielle est supprimée et vous devez recommencer.

## Qu’est-ce qui est inclus dans la sauvegarde ?

- `site/` : Tous les fichiers réguliers et dossiers vides **dans `ABSPATH`** (le répertoire d’installation de WordPress).
- `database.sql.gz` contient un export SQL des tables portant le préfixe de WordPress ou, si vous le souhaitez, de toutes les tables de base de la même base de données.
- `external-config/wp-config.php` : Inclu en plus lorsque le fichier de configuration WordPress se trouve un répertoire au-dessus de `ABSPATH`.
- `manifest.json` : Données de base sur la sauvegarde, telles que l’URL du site, la date de création, la version de WordPress, l’ensemble des tables et le nombre de fichiers.

**Important** : Les fichiers réguliers du site sont stockés sans compression supplémentaire afin que l’archive puisse être écrite en étapes courtes et reprendre. L’export SQL est compressé avec gzip et techniquement se compose de plusieurs membres gzip standards. Pour décompresser l’export de la base de données, vous pouvez utiliser une commande comme `gzip -dc database.sql.gz > database.sql` sur un système disposant de gzip. Les fichiers du site externes en dehors de `ABSPATH` (sauf pour un `wp-config.php` externe détecté) ne sont pas inclus.

## Restauration manuelle

**Testez d’abord la restauration dans un environnement de préproduction ou de développement.** La version 2.0.1 **ne propose pas** de bouton de restauration et n’a pas été vérifiée en production.

1. Décompressez le fichier ZIP sur votre ordinateur et consultez `manifest.json`. Vérifiez que l’archive correspond au bon site et contient les tables souhaitées.
2. Avant toute modification, créez une sauvegarde supplémentaire du site cible et de sa base de données.
3. Recopiez le contenu de `site/` dans le répertoire d’installation de WordPress approprié. Si `wp-config.php` se trouvait un niveau au-dessus, remettez `external-config/wp-config.php` à son emplacement d’origine. **Ne le déplacez pas automatiquement vers la racine web publique.**
4. Décompressez entièrement `database.sql.gz` avec un logiciel compatible avec gzip. Importez l’export SQL dans la bonne base de données MySQL ou MariaDB à l’aide d’un client adapté. L’export contient des instructions `DROP TABLE IF EXISTS` et **remplace les tables incluses**. Un import sur un site en production peut écraser des données de manière irréversible.
5. Vérifiez les identifiants de connexion à la base de données, le préfixe des tables et les URL. En cas de changement de domaine, utilisez un outil de recherche et de remplacement qui prend en charge les données sérialisées.

La base de données WordPress peut changer pendant les différentes étapes de la sauvegarde. L’export **ne constitue pas un instantané transactionnel de la base de données**. Si l’intégrité des transactions est cruciale pour votre site, activez le mode maintenance ou suspendez les écritures et effectuez une sauvegarde externe cohérente du serveur.

## Conditions d’utilisation et limites

- WordPress 6.4+ et PHP 7.4+.
- Une version **PHP à 64 bits** est requise car le support ZIP64 est nécessaire pour des sauvegardes plus grandes.
- L’extension PHP **zlib** doit être disponible pour les exports de bases de données au format gzip.
- Un répertoire local accessible en écriture, **en dehors du répertoire public du site web**, avec suffisamment d’espace disponible est requis. Les permissions de fichiers réels et l’accès possible via des alias de serveur web dépendent de l’environnement d’hébergement.
- **Pas de liens symboliques** – Si un lien symbolique est détecté dans le répertoire d’installation, le processus s’arrête pour éviter de signaler à tort la réussite d’une sauvegarde incomplète.
- L’export des vues de la base de données n’est pas encore pris en charge. Si la sélection comprend une vue, un message d’erreur s’affiche.
- Des champs de base de données très volumineux, des tables énormes, des limites de proxy, une mémoire PHP faible ou des listes de répertoires très longues peuvent empêcher la sauvegarde malgré le design par blocs.
- Les sommes de contrôle ZIP CRC sont calculées lors de l’écriture des fichiers. L’extension ne réalise **pas** de vérification automatique de la restauration des données.
- Aucune sauvegarde automatique, aucun stockage dans le cloud, aucune sauvegarde incrémentale, aucune sauvegarde multisite ni restauration en un clic dans la version 2.0.1.
- Les permissions administratives (`manage_options`) sont requises pour exécuter, télécharger et supprimer des sauvegardes. Des nonces de WordPress sont également utilisés.
- Le dossier des sauvegardes reste sur le serveur après la désactivation ou la suppression de l’extension. **Ne supprimez les sauvegardes que si vous en avez une copie externe.**

## Remarques techniques

- L’extension enregistre les fichiers temporaires et l’état de la tâche uniquement dans le dossier privé des sauvegardes. La nouvelle sauvegarde est disponible dès que l’archive a été écrite en totalité. La sauvegarde précédente est alors supprimée.
- Les données de l’archive sont écrites en blocs. En cas de perte de connexion réseau, les tâches interrompues peuvent être reprises. Si l’extension détecte une écriture incomplète, la sauvegarde partielle est supprimée.
- La consommation de disque est d’environ la taille des fichiers WordPress non comprimés **plus** les données de sauvegarde SQL et de l’archive temporaire. Comme les contenus des fichiers ne sont pas compressés dans l’archive ZIP, il faut disposer d’espace libre suffisant.
- Les notifications de succès et d’erreur utilisent `wp_mail()`. Utilisez le bouton **Envoyer un e-mail de test** pour vérifier si WordPress accepte un message. Un résultat réussi ne garantit pas la réception dans le boîtier ; configurez un transport SMTP fiable et vérifiez le filtre des spams si l’e-mail est manquant.

## Assistance privée

RESLVD propose une assistance uniquement en anglais et en allemand.

Les sauvegardes s’exécutent localement sans connexion avec un service de support. Pour contacter RESLVD via HTTPS, ouvrez **Easy Backup → Assistance**. L’envoi d’un formulaire de support envoie l’URL du site, un identifiant administrateur anonymisé et les détails de la demande vers RESLVD. L’extension ne joint pas les sauvegardes ni les journaux. Ne collez jamais de mots de passe ou d’autres secrets dans un ticket.

L’inclusion de détails système est facultative. Ouvrez **Mes tickets** pour lire les réponses et suivre les démarches, ou envoyez un e-mail à [hello@reslvd.com](mailto:hello@reslvd.com). Voir [Assistance et confidentialité](https://reslvd.com/support/).

## Soutenir Easy Backup

**[Offrez-moi un café… ou deux !](https://www.paypal.com/donate/?business=reslvd%40proton.me&item_name=RESLVD%20Easy%20Backup&currency_code=CHF)** Un grand merci ♥

## Licence

GPL-2.0-or-later · [LICENSE.txt](../LICENSE.txt)

## Plugin Check et nom du répertoire de l’extension

Si Plugin Check attend `reslvd-manual-backup` alors que le domaine de traduction est `reslvd-easy-backup`, vérifiez que vous avez sélectionné la nouvelle extension dans **Outils → Plugin Check**. Le fichier doit se trouver dans `wp-content/plugins/reslvd-easy-backup/reslvd-easy-backup.php`. Désactivez l’ancienne extension et installez le fichier ZIP actuel via **Extensions → Ajouter une extension → Téléverser une extension**. Après avoir vérifié que la nouvelle installation fonctionne, supprimez le dossier de l’ancienne extension inactive. Ne supprimez jamais le dossier privé des sauvegardes.

Lors de la soumission à WordPress.org, l’équipe de validation doit attribuer le permalien demandé, `reslvd-easy-backup`. Un fichier ZIP ne peut pas modifier le permalien réservé sur WordPress.org. Le nom de l’extension reste **RESLVD Easy Backup** et son domaine de traduction reste `reslvd-easy-backup`.
