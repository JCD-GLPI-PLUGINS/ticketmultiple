---
title: Accueil
nav_order: 1
permalink: /
---

# Tickets multiples

Tickets multiples (*ticketmultiple*) est un plugin pour GLPI qui crée **en une seule fois un ticket identique dans
plusieurs entités** : une mise à jour à déployer chez tous les clients, une campagne de maintenance, une alerte de
sécurité… Vous remplissez le ticket une fois, cochez les entités, et le plugin crée un ticket par entité, avec sa
tâche et son temps passé.

![Le formulaire des tickets multiples](images/formulaire.png)

## Par où commencer ?

| Vous êtes… | Lisez | Ce que vous y trouverez |
|---|---|---|
| **Utilisateur** : technicien | [Guide utilisateur](utilisateur/index.md) | Remplir le formulaire, ce que contient chaque ticket créé |
| **Administrateur** : vous installez et réglez le plugin | [Guide administrateur](administrateur/index.md) | Installation, qui a accès, choix du demandeur, dépannage |
| **Développeur** : vous reprenez le code | [Documentation développeur](developpeur/index.md) | Architecture, données, tests |

## Le parcours, en une image

```mermaid
flowchart LR
    A["Assistance →<br/>Tickets multiples"] --> B["Un formulaire :<br/>statut, type, catégorie,<br/>titre, description, tâche"]
    B --> C["Entités cibles<br/>(une ou plusieurs)"]
    C --> D["Un ticket par entité,<br/>avec sa tâche"]
    D --> E["Liste cliquable<br/>des tickets créés"]
```

## Versions

| GLPI | Version du plugin | Branche |
|---|---|---|
| GLPI 11.0.x | 1.0.1 | `GLPI_11` |
| GLPI 12.0.x | 1.1.1 | `GLPI_12` |

Les écrans sont les mêmes dans les deux versions. Les captures de cette documentation viennent d'une instance de
test : **toutes les données sont fictives**.
