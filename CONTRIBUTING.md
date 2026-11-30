# Guide de contribution

Merci de l’intérêt que vous portez à ce projet. Toutes les contributions sont les bienvenues, qu’il s’agisse de signalements de bugs, d’améliorations de la documentation, de propositions de fonctionnalités, de tests, de refactorisation ou de modifications du code.

Veuillez lire ces directives avant d’ouvrir une issue ou une pull request. Elles permettent aux mainteneurs d’examiner efficacement les contributions et contribuent à la bonne santé du projet.

## Table des matières

- [Code de conduite](#code-de-conduite)
- [Avant de commencer](#avant-de-commencer)
- [Signaler des bugs](#signaler-des-bugs)
- [Proposer des fonctionnalités](#proposer-des-fonctionnalités)
- [Soumettre des pull requests](#soumettre-des-pull-requests)
- [Nommer les branches](#nommer-les-branches)
- [Rédiger les messages de commit](#rédiger-les-messages-de-commit)
- [Flux de travail de développement](#flux-de-travail-de-développement)
- [Documentation](#documentation)
- [Problèmes de sécurité](#problèmes-de-sécurité)
- [Processus de revue par les mainteneurs](#processus-de-revue-par-les-mainteneurs)

## Code de conduite

En participant à ce projet, vous acceptez de respecter notre [code de conduite](CODE_OF_CONDUCT.md). Nous vous demandons de faire preuve de respect, d’adopter une attitude constructive et de favoriser la collaboration.

## Avant de commencer

Avant de créer une issue ou une pull request :

1. Recherchez parmi les issues et les pull requests existantes afin d’éviter les doublons.
2. Assurez-vous que votre modification correspond au périmètre du projet.
3. Pour toute modification importante, ouvrez d’abord une issue afin d’échanger sur votre proposition avec les mainteneurs.
4. Ne créez pas d’issue publique pour signaler une vulnérabilité de sécurité. Consultez la section [Problèmes de sécurité](#problèmes-de-sécurité).

## Signaler des bugs

Lorsque vous signalez un bug, veuillez fournir les éléments suivants :

- un titre clair et descriptif ;
- la version, le commit ou la version publiée que vous utilisez ;
- votre système d’exploitation et les informations utiles concernant votre environnement ;
- les étapes permettant de reproduire le problème ;
- le comportement attendu ;
- le comportement réellement observé ;
- si possible, les journaux, les traces d’appels, les captures d’écran ou un exemple minimal permettant de reproduire le problème.

Un rapport de bug bien rédigé permet aux mainteneurs de reproduire et de corriger le problème plus rapidement.

## Proposer des fonctionnalités

Les propositions de fonctionnalités sont les bienvenues. Veuillez expliquer :

- le problème que vous cherchez à résoudre ou le cas d’usage concerné ;
- pourquoi cette fonctionnalité devrait être intégrée au projet ;
- les solutions alternatives ou les moyens de contournement que vous avez envisagés ;
- si vous êtes disposé à participer à son implémentation ou à ses tests.

Évitez d’ouvrir une pull request pour une fonctionnalité importante avant d’en avoir discuté dans une issue.

## Soumettre des pull requests

Les pull requests doivent porter sur un objectif précis, être faciles à examiner et, si possible, être associées à une issue.

Avant d’ouvrir une pull request :

1. Faites un fork du dépôt
2. Créez une branche dédiée à partir de `main`.
2. Apportez vos modifications sous la forme de petits commits cohérents.
3. Ajoutez ou mettez à jour les tests lorsque cela est nécessaire.
4. Mettez à jour la documentation en cas de modification du comportement.
5. Exécutez localement les contrôles du projet, s’ils sont disponibles.
6. Ouvrez une pull request vers la branche `main`.

La pull request doit comporter :

- une description claire de la modification ;
- un lien vers l’issue correspondante, le cas échéant ;
- des captures d’écran ou des exemples pour les modifications visibles par les utilisateurs ;
- des précisions concernant les changements incompatibles, les migrations nécessaires ou les éventuels messages de commit clairs. Privilégiez le format suivant :

```text
[type] description courte
```

Types recommandés :

```text
[FEATURE]   ajout d’une fonctionnalité
[FIX]       correction d’un bug
[DOC]       modification de la documentation uniquement
[FRONT]     modification de la mise en forme uniquement
[REFACTOR]  modification du code sans correction de bug ni ajout de fonctionnalité
[TEST]      ajout ou mise à jour de tests
[CHORE]     tâche de maintenance
[PERF]      amélioration des performances
[REVERT]    annulation d’une modification précédente
```

Exemples :

```text
[FIX] gérer l’absence du fichier de configuration
[FEATURE] ajouter une option d’exportation JSON
[DOC] clarifier les étapes d’installation
[TEST] couvrir les cas limites de l’analyseur
```

Il est possible d'agrémenter son message avec une gitmoji, mais uniquement si elle est positionnée avant le type.

## Flux de travail de développement

Voici un exemple de flux de travail :

```bash
git clone https://github.com/[...]/odin
cd odin
git checkout -b fix/short-description

# Apporter les modifications
# Exécuter les tests et les contrôles

git commit -m "[FIX] description courte"
git push origin fix/short-description
```

Ouvrez ensuite une pull request sur GitHub.

## Documentation

Veuillez mettre à jour la documentation lorsque votre modification concerne :

- la procédure d’installation ;
- la configuration ;
- les API publiques ;
- le comportement visible par les utilisateurs ;
- les options de la ligne de commande ;
- les recommandations relatives à la sécurité ou au déploiement.

## Problèmes de sécurité

Ne signalez pas les vulnérabilités de sécurité dans des issues publiques. Veuillez suivre les instructions fournies dans le fichier [SECURITY.md](SECURITY.md).

## Processus de revue par les mainteneurs

Les mainteneurs peuvent demander des modifications avant de fusionner une pull request. Veuillez veiller à ce que les échanges restent ciblés et respectueux.

Une pull request peut être fermée si elle :

- ne correspond pas au périmètre du projet ;
- fait double emploi avec un travail existant ;
- ne peut pas être examinée en raison d’informations manquantes ;
- introduit des risques inacceptables en matière de maintenance, de sécurité ou de compatibilité ;
- reste inactive pendant une période prolongée après une demande de modification.

Merci de contribuer à l’amélioration de ce projet.