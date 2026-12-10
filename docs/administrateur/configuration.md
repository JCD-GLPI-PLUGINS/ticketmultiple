---
title: Configuration et accès
parent: Guide administrateur
nav_order: 2
---

# Configuration et accès

**Configuration → Plugins → TicketMultiple** (lien *Configurer*). Il faut le droit *Configuration : mettre à jour*
de GLPI.

La carte **Configuration des tickets multiples** regroupe le mode d’accès, les utilisateurs autorisés et l’option liée aux sous-entités. Cliquez sur **Sauvegarder** en bas à droite.

![La configuration du plugin](../images/config.png)

## Qui a accès : le mode d'accès

| Mode | Qui voit **Assistance → Tickets multiples** et peut créer |
|---|---|
| **Tous les utilisateurs des profils autorisés** (par défaut) | Les profils qui ont le droit *Tickets multiples* : **Lecture** pour voir la page, **Créer** pour créer les tickets. |
| **Uniquement les utilisateurs choisis** | Les seuls utilisateurs de la liste **Utilisateurs autorisés**, quel que soit leur profil. |

En mode par profil, le droit se règle dans **Administration → Profils → (le profil) → onglet Tickets multiples**.
Les utilisateurs déjà connectés voient le changement après avoir changé de profil ou s'être reconnectés.

Dans les deux modes, un utilisateur ne crée de tickets que dans les **entités de son profil actif** ; une entité hors
de ce périmètre est refusée.

## Comment le demandeur est trouvé

Pour chaque ticket, le plugin prend un utilisateur **actif** habilité sur l'entité, au hasard s'il y en a plusieurs ;
s'il n'y en a aucun, le demandeur est la personne qui crée les tickets.

| Réglage *Choix du demandeur : utilisateurs des entités parentes (récursif)* | Utilisateurs retenus |
|---|---|
| **Non** (par défaut) | Ceux qui ont une habilitation directement sur l'entité. |
| **Oui** | En plus, ceux qui ont une habilitation **récursive** sur une entité parente. |

Avec **Oui**, un technicien habilité sur l'entité racine en récursif peut se retrouver demandeur des tickets des
clients : gardez **Non** si vos clients ont leurs propres comptes.
