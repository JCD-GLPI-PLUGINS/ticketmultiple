---
title: Créer des tickets multiples
parent: Guide utilisateur
nav_order: 1
---

# Créer des tickets multiples

**Assistance → Tickets multiples**.

![Le formulaire, rempli avec des valeurs fictives](../images/formulaire.png)

## Le formulaire

Les champs marqués d'un astérisque rouge sont obligatoires.

| Champ | Contenu |
|---|---|
| **Statut** | Le statut des tickets créés : *Nouveau* par défaut, parmi ceux que votre profil peut donner à un ticket neuf. Il est gardé tel quel, même si un technicien est attribué. |
| **Type** | *Incident* ou *Demande*. |
| **Catégorie** | La catégorie ITIL des tickets. |
| **Titre**, **Description** | Le titre et la description, identiques dans chaque ticket. |
| **Ajouter une tâche à chaque ticket** | Activé par défaut. Désactivé, les champs de la tâche disparaissent et aucune tâche n'est créée. |
| **Description de la tâche**, **Durée** | La tâche ajoutée à chaque ticket, et son temps passé. |
| **Entités cibles** | Les entités où créer un ticket ; une par ticket. La liste propose les entités de votre profil, avec **Tout** et **Aucun**. |

Cliquez sur **Créer les tickets**. Si un champ manque, un message le dit et le formulaire garde ce que vous aviez
saisi.

## Le résultat

![La liste des tickets créés](../images/resultat.png)

La liste des tickets créés s'affiche : numéro, entité, titre, chacun cliquable (il s'ouvre dans un nouvel onglet).
**Créer d'autres tickets** revient à un formulaire vide.

## Ce que contient chaque ticket

| Élément | Valeur |
|---|---|
| **Entité** | Une des entités cochées. |
| **Statut, type, catégorie, titre, description** | Ceux du formulaire. |
| **Attribué à** | Vous, qui créez les tickets. |
| **Demandeur** | Un utilisateur habilité sur l'entité, tiré au hasard s'il y en a plusieurs ; s'il n'y en a aucun, vous. L'administrateur choisit si les habilitations des entités parentes comptent. |
| **Tâche** | La description et la durée du formulaire, à votre nom, à l'état *Fait*. Elle ne change pas le statut du ticket. |

Les notifications de GLPI partent comme pour un ticket créé à la main (nouveau ticket, attribution…), selon les
règles de votre GLPI.
