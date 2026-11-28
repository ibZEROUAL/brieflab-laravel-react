import { useCallback } from 'react'
import { Link, useSearchParams } from 'react-router'
import { deleteBrief, listBriefs, validateBrief } from '../api/briefs'
import { useAuth } from '../auth/useAuth'
import Alert from '../components/Alert'
import { BriefOriginBadge, BriefStatusBadge } from '../components/BriefBadges'
import Loader from '../components/Loader'
import Pagination from '../components/Pagination'
import { BRIEF_ORIGINS, BRIEF_STATUSES, WORK_MODES } from '../constants/labels'
import { useApi } from '../hooks/useApi'
import { useAsyncAction } from '../hooks/useAsyncAction'

export default function BriefsPage() {
  const { user } = useAuth()
  const [searchParams, setSearchParams] = useSearchParams()
  const status = searchParams.get('status') ?? ''
  const origin = searchParams.get('origin') ?? ''
  const page = searchParams.get('page') ?? '1'

  const fetchBriefs = useCallback(() => listBriefs({ status, origin, page }), [status, origin, page])
  const { data, error, loading, reload } = useApi(fetchBriefs)
  const validation = useAsyncAction(validateBrief)
  const deletion = useAsyncAction(deleteBrief)

  function updateFilters(changes) {
    const next = new URLSearchParams(searchParams)
    Object.entries(changes).forEach(([key, value]) => (value ? next.set(key, value) : next.delete(key)))
    if (!('page' in changes)) next.delete('page')
    setSearchParams(next)
  }

  async function handleValidate(brief) {
    const result = await validation.run(brief.id)
    if (result !== undefined) reload()
  }

  async function handleDelete(brief) {
    if (!window.confirm(`Supprimer le brief « ${brief.title} » ?`)) return
    const result = await deletion.run(brief.id)
    if (result !== undefined) reload()
  }

  return (
    <section>
      <div className="page-header">
        <h1>Briefs</h1>
      </div>

      <div className="toolbar">
        <label className="field field--inline">
          <span>Statut</span>
          <select value={status} onChange={(event) => updateFilters({ status: event.target.value })}>
            <option value="">Tous</option>
            {Object.entries(BRIEF_STATUSES).map(([value, label]) => (
              <option key={value} value={value}>
                {label}
              </option>
            ))}
          </select>
        </label>
        <label className="field field--inline">
          <span>Origine</span>
          <select value={origin} onChange={(event) => updateFilters({ origin: event.target.value })}>
            <option value="">Toutes</option>
            {Object.entries(BRIEF_ORIGINS).map(([value, label]) => (
              <option key={value} value={value}>
                {label}
              </option>
            ))}
          </select>
        </label>
      </div>

      <Alert error={validation.error} onClose={validation.clearError} />
      <Alert error={deletion.error} onClose={deletion.clearError} />
      <Alert error={error} />

      {loading && <Loader />}

      {data && data.data.length === 0 && <p className="muted">Aucun brief.</p>}

      <div className="card-list">
        {data?.data.map((brief) => (
          <article key={brief.id} className="card">
            <div className="card__header">
              <h2>
                <Link to={`/briefs/${brief.id}`}>{brief.title}</Link>
              </h2>
              <div className="badges">
                <BriefStatusBadge status={brief.status} />
                <BriefOriginBadge origin={brief.origin} />
              </div>
            </div>
            <p className="muted">
              {WORK_MODES[brief.modalites?.mode] ?? brief.modalites?.mode} · {brief.modalites?.dureeJours} jour(s) ·{' '}
              {brief.competences.map((competence) => `${competence.code} ${competence.niveau}`).join(', ')}
            </p>
            <div className="actions">
              {brief.status !== 'validated' && (
                <button
                  type="button"
                  className="button button--small"
                  disabled={validation.pending}
                  onClick={() => handleValidate(brief)}
                >
                  Valider
                </button>
              )}
              {brief.createdBy?.id === user.id && (
                <button
                  type="button"
                  className="button button--small button--danger"
                  disabled={deletion.pending}
                  onClick={() => handleDelete(brief)}
                >
                  Supprimer
                </button>
              )}
            </div>
          </article>
        ))}
      </div>

      <Pagination meta={data?.meta} onPageChange={(nextPage) => updateFilters({ page: String(nextPage) })} />
    </section>
  )
}
