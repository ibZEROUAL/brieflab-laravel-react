import { useCallback } from 'react'
import { Link, useNavigate, useParams } from 'react-router'
import { deleteBrief, getBrief, validateBrief } from '../api/briefs'
import { useAuth } from '../auth/useAuth'
import Alert from '../components/Alert'
import { BriefOriginBadge, BriefStatusBadge } from '../components/BriefBadges'
import Loader from '../components/Loader'
import { WORK_MODES } from '../constants/labels'
import { useApi } from '../hooks/useApi'
import { useAsyncAction } from '../hooks/useAsyncAction'
import { formatDate } from '../utils/format'

function ListSection({ title, items }) {
  return (
    <section className="brief-section">
      <h2>{title}</h2>
      <ul>
        {items.map((item, index) => (
          <li key={index}>{item}</li>
        ))}
      </ul>
    </section>
  )
}

export default function BriefDetailPage() {
  const { id } = useParams()
  const { user } = useAuth()
  const navigate = useNavigate()

  const fetchBrief = useCallback(() => getBrief(id), [id])
  const { data: brief, error, loading, reload } = useApi(fetchBrief)
  const validation = useAsyncAction(validateBrief)
  const deletion = useAsyncAction(deleteBrief)

  async function handleValidate() {
    const result = await validation.run(id)
    if (result !== undefined) reload()
  }

  async function handleDelete() {
    if (!window.confirm('Supprimer définitivement ce brief ?')) return
    const result = await deletion.run(id)
    if (result !== undefined) navigate('/briefs')
  }

  if (loading) return <Loader />
  if (error) return <Alert error={error} />

  return (
    <article>
      <p>
        <Link to="/briefs">← Retour aux briefs</Link>
      </p>

      <div className="page-header">
        <div>
          <h1>{brief.title}</h1>
          <div className="badges">
            <BriefStatusBadge status={brief.status} />
            <BriefOriginBadge origin={brief.origin} />
            <span className="muted small">
              par {brief.createdBy?.name}, le {formatDate(brief.createdAt)}
            </span>
          </div>
        </div>
        <div className="actions">
          {brief.status !== 'validated' && (
            <button type="button" className="button button--primary" disabled={validation.pending} onClick={handleValidate}>
              Valider
            </button>
          )}
          {brief.createdBy?.id === user.id && (
            <button type="button" className="button button--danger" disabled={deletion.pending} onClick={handleDelete}>
              Supprimer
            </button>
          )}
        </div>
      </div>

      <Alert error={validation.error} onClose={validation.clearError} />
      <Alert error={deletion.error} onClose={deletion.clearError} />

      <section className="brief-section">
        <h2>Contexte</h2>
        <p className="prewrap">{brief.context}</p>
      </section>

      <ListSection title="User stories" items={brief.userStories} />

      <section className="brief-section">
        <h2>Modalités pédagogiques</h2>
        <p>
          {WORK_MODES[brief.modalites.mode] ?? brief.modalites.mode} – {brief.modalites.dureeJours} jour(s)
        </p>
      </section>

      <ListSection title="Livrables attendus" items={brief.livrables} />
      <ListSection title="Critères de performance" items={brief.criteresPerformance} />

      <section className="brief-section">
        <h2>Modalités d’évaluation</h2>
        <p className="prewrap">{brief.modalitesEvaluation}</p>
      </section>

      <section className="brief-section">
        <h2>Compétences visées</h2>
        <table className="table table--compact">
          <thead>
            <tr>
              <th>Code</th>
              <th>Niveau</th>
            </tr>
          </thead>
          <tbody>
            {brief.competences.map((competence) => (
              <tr key={competence.code}>
                <td>{competence.code}</td>
                <td>{competence.niveau}</td>
              </tr>
            ))}
          </tbody>
        </table>
      </section>

      {brief.sources.length > 0 && (
        <section className="brief-section">
          <h2>Sources</h2>
          <pre className="code">{JSON.stringify(brief.sources, null, 2)}</pre>
        </section>
      )}
    </article>
  )
}
