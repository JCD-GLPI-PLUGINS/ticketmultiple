---
title: Dépannage
parent: Guide administrateur
nav_order: 3
---

# Dépannage

## Le menu Assistance → Tickets multiples n'apparaît pas

- Mode par profil : le profil n'a pas le droit *Tickets multiples* en lecture.
- Mode utilisateurs choisis : l'utilisateur n'est pas dans la liste.
- Le plugin est *À mettre à jour* ou désactivé dans **Configuration → Plugins**.

## « Vous n'avez pas les droits requis » en cliquant sur Créer les tickets

Mode par profil : le profil a la **lecture** mais pas la **création**.

## « Ce statut n'est pas autorisé pour votre profil »

Le statut choisi n'est pas permis à ce profil pour un ticket neuf (matrice du cycle de vie des tickets, dans le
profil). Choisissez un autre statut ou ouvrez la transition dans le profil.

## Le demandeur est toujours la personne qui crée les tickets

Aucun utilisateur actif n'est habilité directement sur ces entités. Habilitez les comptes clients sur leur entité, ou
passez le réglage du demandeur à **Oui** (voir [Configuration](configuration.md)).

## Journaux

| Fichier | Contenu |
|---|---|
| `files/_log/php-errors.log` | Erreurs PHP de GLPI et des plugins. |
| `files/_log/plugin_ticketmultiple.log` | Échec de création d'une table à l'installation. |
