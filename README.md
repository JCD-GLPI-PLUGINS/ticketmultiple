# Tickets multiples

[![Documentation](https://img.shields.io/badge/documentation-en%20ligne-1f6feb?style=for-the-badge)](https://glpi-jcd.github.io/ticketmultiple/) ![GLPI](https://img.shields.io/badge/GLPI-11%20%7C%2012-0e8a16) ![Licence](https://img.shields.io/badge/licence-GPL%20v3-6e7781)

> 📖 **Documentation complète : [glpi-jcd.github.io/ticketmultiple](https://glpi-jcd.github.io/ticketmultiple/)**
>
> Guide utilisateur pas à pas, guide administrateur et documentation développeur, avec des captures.

Tickets multiples (*ticketmultiple*) est un plugin pour GLPI qui crée **en une seule fois un ticket identique dans plusieurs entités** : une mise à jour à déployer chez tous les clients, une campagne de maintenance, une alerte de sécurité… Le ticket se remplit une fois, les entités se cochent, et le plugin crée un ticket par entité, avec sa tâche et son temps passé.

![Le formulaire des tickets multiples](https://glpi-jcd.github.io/ticketmultiple/images/formulaire.png)

## Ce que fait le plugin

- **Un formulaire, plusieurs tickets** : statut, type, catégorie, titre, description, puis les entités cibles.
- **Tâche facultative** ajoutée à chaque ticket, avec sa durée, au nom du technicien.
- **Statut gardé** tel que choisi, même avec un technicien attribué.
- **Demandeur trouvé** parmi les utilisateurs habilités sur chaque entité (entités parentes au choix).
- **Accès** par droit de profil ou par liste d'utilisateurs ; entités limitées au profil actif.
- **Liste cliquable** des tickets créés.

## Versions

| GLPI | Branche | Version du plugin | Téléchargement |
|---|---|---|---|
| 12.0.x | [`GLPI_12`](https://github.com/GLPI-JCD/ticketmultiple/tree/GLPI_12) | 1.1.1 | [ticketmultiple-1.1.1_glpi12](https://github.com/GLPI-JCD/ticketmultiple/releases/tag/ticketmultiple-1.1.1_glpi12) |
| 11.0 à 11.2 | [`GLPI_11`](https://github.com/GLPI-JCD/ticketmultiple/tree/GLPI_11) | 1.0.1 | [ticketmultiple-1.0.1_glpi11](https://github.com/GLPI-JCD/ticketmultiple/releases/tag/ticketmultiple-1.0.1_glpi11) |

Prenez la version qui correspond à votre GLPI : une version prévue pour une série de GLPI ne s'installe pas sur une autre.

## Prérequis

- GLPI : la série indiquée dans le tableau des versions, avec la version de PHP qu'elle demande.

## Installation

1. Téléchargez l'archive de la version qui correspond à votre GLPI (tableau ci-dessus).
2. Décompressez-la dans le dossier `plugins` de GLPI : le dossier doit s'appeler `ticketmultiple`.
3. Dans GLPI, ouvrez **Configuration > Plugins**, cliquez sur **Installer**, puis sur **Activer**.

Pour une mise à jour, les droits et les réglages, suivez le [guide administrateur](https://glpi-jcd.github.io/ticketmultiple/administrateur/).

## Documentation

- [Guide utilisateur](https://glpi-jcd.github.io/ticketmultiple/utilisateur/) : remplir le formulaire, ce que contient chaque ticket créé
- [Guide administrateur](https://glpi-jcd.github.io/ticketmultiple/administrateur/) : installation, accès, choix du demandeur, dépannage
- [Documentation développeur](https://glpi-jcd.github.io/ticketmultiple/developpeur/) : architecture, données, tests
- [Journal des modifications](CHANGELOG.md)

## Licence

Distribué sous licence GNU GPL v3. © JCD Groupe — Joris Reinert.
