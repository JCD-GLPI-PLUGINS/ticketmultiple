# Journal des changements

## 1.0.2 — 2026-12-10

Les réglages des droits pour les tickets multiples sont présentés dans une carte, avec les champs et le bouton de sauvegarde natifs de GLPI.

Copier le dossier de la version prévue pour votre GLPI, puis choisir « Mettre à jour » et « Activer » dans **Configuration → Plugins**.

## 1.0.1 — 2026-11-20

Licence (20/11/2026) : GNU GPL v3 ou ultérieure, la même pour tous les plugins ; texte complet dans `LICENSE`.

**Numéro commun avec GLPI 11.** La version pour GLPI 12 porte désormais le même numéro que celle pour GLPI 11 : **1.0.1** (elle s'appelait 1.1.1). Seule l'étiquette dit la série : `ticketmultiple-1.0.1_glpi11` et `ticketmultiple-1.0.1_glpi12`.

Depuis la 1.1.1 : liens vers la documentation sur le Forgejo de JCD.

Aucun changement de base. Mise à jour : remplacer le dossier du plugin, puis « Mettre à jour » dans Configuration → Plugins (GLPI le propose, le numéro ayant changé), puis « Activer ».

## 1.1.1 — 2026-11-05

### Republication du 08/11/2026 (même numéro de version)

Copier les fichiers suffit : pas de « Mettre à jour » à lancer.

- **Entités cibles** : seulement celles du profil actif de l'utilisateur. La liste du formulaire n'en proposait
  pas d'autres, mais une requête modifiée pouvait créer des tickets dans n'importe quelle entité ; elle est
  maintenant refusée, avant toute création.
- **Textes accentués** : formulaire, messages d'erreur, résultat, configuration ; colonnes *Entité* et *Titre* de
  la liste des tickets créés traduites par GLPI.
- Le lien du plugin (Configuration → Plugins) mène à sa documentation (il était vide).
- **Documentation** : https://jcd-glpi-plugins.github.io/ticketmultiple/ (guides utilisateur, administrateur et développeur).
- CI : les règles ci-dessus sont vérifiées sur un vrai GLPI (`.github/ci/test_regles.php`).

**Après la mise à jour : cliquer « Mettre à jour » dans Configuration → Plugins.** Aucune migration de base.

- **Statut des tickets créés**, choisi tout en haut du formulaire : **Nouveau** par défaut, parmi les statuts que le
  profil autorise à la création (liste native de GLPI). Le statut choisi est conservé : GLPI ne le recalcule pas
  (drapeau natif `_do_not_compute_status`), sinon un ticket « Nouveau » avec un technicien attribué passerait de
  lui-même en « En cours (Attribué) ». Avant : toujours « En cours (Attribué) ».
- **Tâche facultative** : interrupteur « Ajouter une tâche à chaque ticket », activé par défaut. Désactivé, les
  champs de la tâche sont masqués et aucune tâche n'est créée ; activé, sa description et sa durée sont
  obligatoires. Après une erreur, l'interrupteur garde sa position.
- **Entités cibles** : liste native de GLPI à choix multiples, avec les boutons « Tout » / « Aucun » (la liste
  des entités chargée au fil de la saisie n'en a pas). Entités actives de la session, nom complet.
- **Champs obligatoires** : astérisque rouge, celui des formulaires natifs de GLPI (`span.required`).
- README : compatibilité GLPI 12.0.x (il indiquait encore GLPI 11).

## 1.1.0 — 2026-10-12

Première version pour GLPI 12 (12.0.x). La série 1.0.x reste celle de GLPI 11 (branche `GLPI_11`).

- Propriétés typées de GLPI 12 (`$rightname`, `$dohistory`…) et API retirées remplacées.
- Plus de jeton CSRF : GLPI 12 contrôle l'origine de la requête.

## 1.0.0 — 2026-06-17

Première version (GLPI 11) : création en une fois d'un ticket identique par entité sélectionnée, avec sa tâche.
