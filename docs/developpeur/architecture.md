---
title: Architecture
parent: Documentation développeur
nav_order: 1
---

# Architecture

## Les fichiers

| Fichier | Rôle |
|---|---|
| `setup.php` | Version, bornes GLPI, crochets (`plugin_init_ticketmultiple`). |
| `hook.php` | Installation (droit du profil courant, tables) et désinstallation. |
| `front/ticketmultiple.php` | La page : contrôles d'accès, validation, création, formulaire et liste des tickets créés. L'adresse du formulaire est écrite en dur : sous le routeur de GLPI, `PHP_SELF` vaut `/index.php`. |
| `inc/ticketmultiple.class.php` | `PluginTicketmultipleTicketmultiple` : accès (`canUserAccess`), demandeur (`getEntityRequester`), création (`createTickets`). |
| `inc/config.class.php`, `front/config.form.php` | Réglages : mode d'accès, utilisateurs autorisés, demandeur récursif. |
| `inc/profile.class.php` | Droit `plugin_ticketmultiple_use` (lecture, création), onglet des profils. |
| `inc/menu.class.php` | Entrée **Assistance → Tickets multiples**. |

## Crochets GLPI

| Crochet | Effet |
|---|---|
| `menu_toadd` (`helpdesk`) | L'entrée de menu, ajoutée seulement si l'utilisateur a accès. |
| `config_page` | Lien *Configurer* de la liste des plugins. |
| `registerClass` (`Profile`) | Onglet *Tickets multiples* dans les profils. |

## La création d'un lot

```mermaid
sequenceDiagram
    participant U as Technicien
    participant P as front/ticketmultiple.php
    participant C as PluginTicketmultipleTicketmultiple
    participant G as GLPI (Ticket, TicketTask)
    U->>P: formulaire (POST)
    P->>P: accès, droit Créer, champs, statut permis,<br/>entités accessibles (haveAccessToEntity)
    loop une fois par entité
        P->>C: createTickets()
        C->>C: getEntityRequester(entité)
        C->>G: Ticket::add (_do_not_compute_status)
        C->>G: TicketTask::add (si tâche demandée)
    end
    P-->>U: liste des tickets créés
```

Le statut choisi est gardé grâce au drapeau natif `_do_not_compute_status`, posé sur le ticket et sur la tâche :
sans lui, un ticket *Nouveau* avec un technicien attribué passerait en *En cours (Attribué)*.

## Tables

| Table | Contenu |
|---|---|
| `glpi_plugin_ticketmultiple_configs` | Une ligne : `access_mode` (0 = par profil, 1 = utilisateurs choisis), `recursive_users` (0 ou 1). |
| `glpi_plugin_ticketmultiple_users` | Les utilisateurs autorisés du mode « utilisateurs choisis » (`users_id`, unique). |

Droit : `plugin_ticketmultiple_use`, `READ` (voir la page) et `CREATE` (créer les tickets).
