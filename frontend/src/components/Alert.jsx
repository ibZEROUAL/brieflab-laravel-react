/**
 * Message d'erreur ou d'information. Accepte une erreur (ApiError) ou un texte.
 */
export default function Alert({ error, children, variant = 'error', onClose }) {
  if (!error && !children) return null

  const status = error?.status ? ` (HTTP ${error.status})` : ''

  return (
    <div className={`alert alert--${variant}`} role={variant === 'error' ? 'alert' : 'status'}>
      <span>{children ?? `${error.message}${status}`}</span>
      {onClose && (
        <button type="button" className="alert__close" onClick={onClose} aria-label="Fermer">
          ×
        </button>
      )}
    </div>
  )
}
