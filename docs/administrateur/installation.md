---
title: Installation et mise à jour
parent: Guide administrateur
nav_order: 1
---

# Installation et mise à jour

## Prérequis

| Composant | GLPI 11 (branche `GLPI_11`) | GLPI 12 (branche `GLPI_12`) |
|---|---|---|
| GLPI | 11.0.x | 12.0.x |
| Version du plugin | 1.0.x | 1.1.x |
| PHP | 8.2 ou plus | 8.3 ou plus |

## Installer

1. Téléchargez l'archive de la version qui correspond à votre GLPI, depuis les
   [releases du dépôt](https://jcd-forgejo.francecentral.cloudapp.azure.com/GLPI_PLUGIN_JORIS/ticketmultiple/releases).
2. Décompressez-la dans le dossier `plugins` de GLPI : le dossier doit s'appeler `ticketmultiple`.
3. **Configuration → Plugins** : **Installer**, puis **Activer** le plugin **TicketMultiple**.

L'installation crée deux tables (réglages, liste des utilisateurs autorisés) et donne le droit *Tickets multiples*
(lecture et création) au profil de la personne qui installe. Réglage de départ : accès **par profil**, demandeur
pris **sans** les entités parentes.

## Mettre à jour

1. Remplacez le dossier `plugins/ticketmultiple` par celui de la nouvelle version.
2. **Configuration → Plugins** : cliquez sur **Mettre à jour** en face du plugin, puis **Activer** si GLPI le demande.

En ligne de commande : `php bin/console plugin:install ticketmultiple --force`, puis
`php bin/console plugin:activate ticketmultiple` (en tant qu'utilisateur du serveur web).

Les réglages et les droits sont conservés.

## Désinstaller

**Configuration → Plugins** : **Désactiver**, puis **Désinstaller**. Les tables du plugin et son droit sont supprimés.
Les tickets déjà créés restent, ce sont des tickets GLPI ordinaires.
