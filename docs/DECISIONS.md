# Décisions techniques

> À compléter par le candidat : explique et justifie tes choix.

## Découpage (chunking)
** J'ai choisi de découper les documents par sections, paragraphes, phrases et mots pour garder le contexte (Structure-aware Chunking).
** La taille maximale est de 500 tokens estimés, avec un overlap adaptatif de 80 tokens maximum.
** Ces valeurs sont configurables dans le fichier .env. Le découpage est réalisé en PHP sans appel à une IA.

## Modèle d'embeddings et dimensions
** J'ai choisi gemini-embedding-001 avec 768 dimensions pour avoir un bon compromis entre la qualité de recherche et la taille de stockage.
** Le même modèle et le même nombre de dimensions seront utilisés pour les documents et les questions.

## Stockage vectoriel et index
** J'ai choisi PostgreSQL avec l'extension pgvector pour stocker les embeddings sans utiliser une base de données externe.
** Les embeddings sont stockés dans une colonne VECTOR de 768 dimensions.
** J'utilise un index HNSW avec la distance cosinus pour accélérer la recherche par similarité.
** J'ai utilisé le Job Laravel pour effectuer l'indexation en arrière-plan sans bloquer la requête HTTP.
** J'utilise une transaction pour remplacer les anciens chunks et mettre à jour le statut du document. En cas d'erreur pendant le stockage, les anciennes données sont conservées.

## Paramètres de recherche (k, seuil)
Pour commencer, j'ai choisi un Top K de 5 et similarity_threshold de 0.7. Ces valeurs peuvent etre modifier après les tests.

## Modèle de langage et fournisseur
**J'ai choisi Gemini(free tier) comme LLM et embedding model

## Prompt système (versions)

_À compléter._

## Validation et gestion des erreurs de l'IA

_À compléter._

## Coûts et quotas

_À compléter._

## Limites connues
** L'estimation du nombre de tokens repose sur une approximation de 4 caractères par token.
** L'overlap peut couper des mots et contenir des fragments de mots sans sens ou des symboles isolés.
** Le temps de réponse reste supérieur à une seconde dans mon environnement Docker sous Windows, un test sous Linux reste nécessaire.
