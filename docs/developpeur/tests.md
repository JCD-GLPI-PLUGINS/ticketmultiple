---
title: Tests et CI
parent: Documentation développeur
nav_order: 2
---

# Tests et CI

Le workflow `.github/workflows/ci.yml` tourne à chaque poussée sur la branche (`GLPI_11` ou `GLPI_12`), sur les
demandes de fusion, et à la demande (*workflow_dispatch*).

| Tâche | Ce qu'elle vérifie |
|---|---|
| **Syntaxe** | `php -l` sur chaque fichier, PHP 8.2 à 8.5 (GLPI 11) ou 8.3 à 8.5 (GLPI 12). |
| **GLPI — installation** | Vrai GLPI (11.0.12 ou 12.0.1) sur MariaDB, plugin installé et activé. |
| **GLPI — mise à jour** | Même chose en partant de la dernière release de la branche, puis `plugin:install --force`. |
| **Chargement des classes** | `.github/ci/load_classes.php`. |
| **Parcours des pages** | `.github/ci/smoke.py` : pages de GLPI et du plugin ; échoue sur une erreur 500 ou une ligne nouvelle dans `php-errors.log`. |
| **Règles du plugin** | `.github/ci/test_regles.php` (ci-dessous). |

## Le test des règles

| Règle | Contrôle |
|---|---|
| Entités | Le formulaire refuse une entité hors du périmètre de l'utilisateur (`Session::haveAccessToEntity`), avant toute création. |
| Demandeur | Sur la base de la CI : un utilisateur habilité sur l'entité racine ; l'utilisateur de repli pour une entité sans personne. |
| Statut | Le drapeau natif `_do_not_compute_status` est posé sur le ticket et sur la tâche. |
| Textes | Plus de textes sans accents connus ; libellés de GLPI (`Entity`, `Title`) pour la liste des tickets créés ; lien vers la documentation. |

Le formulaire lui-même se vérifie à la main sur le GLPI 12 de test : un lot sur MAIRIEEXEMPLE et CABINETDEMO, puis
une entité active réduite à MAIRIEEXEMPLE et un envoi forcé sur CABINETDEMO, qui doit être refusé.

## Avant de pousser

- `php -l` sur les fichiers touchés ;
- les fichiers sont en LF : contrôler avec `git ls-files --eol` ;
- appliquer d'abord sur `GLPI_12`, puis sur `GLPI_11`.

## Publier une version

1. Monter `PLUGIN_TICKETMULTIPLE_VERSION` dans `setup.php` et écrire la section du `CHANGELOG.md`.
2. Si la base change : compléter `plugin_ticketmultiple_install()` sans recréer les tables.
3. Pousser, attendre la CI verte, créer la release (`ticketmultiple-x.y.z_glpi11` et `_glpi12`, même numéro sur les deux branches).
