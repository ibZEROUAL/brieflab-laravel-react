/**
 * Pagination à partir du bloc `meta` renvoyé par Laravel.
 */
export default function Pagination({ meta, onPageChange }) {
  if (!meta || meta.last_page <= 1) return null

  return (
    <nav className="pagination" aria-label="Pagination">
      <button
        type="button"
        className="button button--ghost"
        disabled={meta.current_page <= 1}
        onClick={() => onPageChange(meta.current_page - 1)}
      >
        ← Précédent
      </button>
      <span>
        Page {meta.current_page} / {meta.last_page} · {meta.total} élément(s)
      </span>
      <button
        type="button"
        className="button button--ghost"
        disabled={meta.current_page >= meta.last_page}
        onClick={() => onPageChange(meta.current_page + 1)}
      >
        Suivant →
      </button>
    </nav>
  )
}
