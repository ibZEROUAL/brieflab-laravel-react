export function formatDate(isoDate) {
  if (!isoDate) return '—'

  return new Date(isoDate).toLocaleDateString('fr-FR', {
    day: '2-digit',
    month: 'long',
    year: 'numeric',
  })
}
