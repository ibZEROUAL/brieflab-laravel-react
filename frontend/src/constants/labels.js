// Libellés français des valeurs renvoyées par l'API.

export const DOCUMENT_TYPES = {
  referentiel: 'Référentiel',
  fiche_sprint: 'Fiche sprint',
  brief: 'Brief',
  guide: 'Guide',
  autre: 'Autre',
}

export const INDEX_STATUSES = {
  not_indexed: 'Non indexé',
  pending: 'Indexation en cours',
  indexed: 'Indexé',
  failed: 'Échec d’indexation',
}

export const BRIEF_STATUSES = {
  draft: 'Brouillon',
  validated: 'Validé',
}

export const BRIEF_ORIGINS = {
  human: 'Rédigé par un humain',
  ai: 'Généré par IA',
}

export const WORK_MODES = {
  individuel: 'Individuel',
  groupe: 'En groupe',
}

export const COMPETENCE_TYPES = {
  technique: 'Technique',
  transversale: 'Transversale',
}
