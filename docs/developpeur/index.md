---
title: Documentation développeur
nav_order: 4
has_children: true
permalink: /developpeur/
---

# Documentation développeur

Pour qui reprend le code du plugin. Clé technique : `ticketmultiple` (dossier, tables, droit) ; nom affiché :
« TicketMultiple » dans la liste des plugins, « Tickets multiples » dans le menu.

| Page | Contenu |
|---|---|
| [Architecture](architecture.md) | Fichiers, classes, crochets GLPI, création d'un lot de tickets (schéma), tables |
| [Tests et CI](tests.md) | Ce que vérifie la CI, le test des règles, publier une version |

## Deux branches, deux versions de GLPI

| Branche | GLPI | Version | Particularités |
|---|---|---|---|
| `GLPI_11` | 11.0.x | 1.0.x | Branche par défaut ; ce site est publié depuis son dossier `docs/`. Jeton CSRF propre au formulaire (`plugin_ticketmultiple_csrf_token`) : le jeton partagé est consommé par les appels AJAX de l'éditeur avant l'envoi. |
| `GLPI_12` | 12.0.x | 1.1.x | Propriétés typées (`$rightname`), pas de jeton CSRF (contrôle d'origine du noyau), refus par `AccessDeniedHttpException`. |

Toute correction se fait sur les **deux** branches.
