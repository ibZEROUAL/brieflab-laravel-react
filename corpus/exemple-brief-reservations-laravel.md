---
titre: Exemple de brief – Application Laravel de réservation de matériel (Sprint 7 DWWM)
type: brief
source: Exemple validé par l'équipe pédagogique
---

# Brief – Réservation de matériel pour un fablab « TadlaLab »

## Contexte du projet
Le fablab « TadlaLab » de Béni Mellal prête du matériel (imprimantes 3D, kits Arduino, caméras) à ses membres. Les réservations se font aujourd'hui sur papier et le matériel est souvent réservé deux fois. Tu es développeur web chez un prestataire local : tu dois développer l'application Laravel qui gère les réservations.

## User stories
- En tant que membre, je veux consulter le matériel disponible à une date afin de choisir quoi réserver.
- En tant que membre, je veux réserver un matériel sur une période afin de l'utiliser pour mon projet.
- En tant que membre, je veux annuler ma réservation afin de libérer le matériel.
- En tant que gestionnaire, je veux ajouter, modifier et retirer du matériel afin de tenir l'inventaire à jour.
- En tant que gestionnaire, je veux voir toutes les réservations de la semaine afin de préparer le matériel.
- En tant que système, je veux refuser une réservation qui chevauche une réservation existante afin d'éviter les doubles réservations.

## Modalités pédagogiques
Travail individuel – 8 jours.

## Livrables attendus
- Dépôt GitHub avec migrations, seeders et factories.
- Vues Blade avec layout et composants.
- Tests Pest des parcours principaux.
- Pipeline CI GitHub Actions.
- Guide de déploiement vérifié par un pair.

## Critères de performance
- L'application démarre depuis une copie propre en suivant le README.
- Les modèles et les migrations concordent ; les relations Eloquent sont correctes.
- La validation (Form Requests) refuse les données invalides avec des messages en français.
- Les policies empêchent un membre de modifier la réservation d'un autre membre.
- Une réservation qui chevauche une autre est refusée (règle métier testée).
- Un problème N+1 sur la liste des réservations est identifié et corrigé avec l'eager loading.

## Modalités d'évaluation
Soutenance de 45 minutes : démonstration (10 min), présentation du code (15 min), mise en situation (10 min), questions (10 min).

## Compétences visées
C5 N2, C6 N2, C7 N2, C8 N1 – CT1 N2, CT6 N2.
