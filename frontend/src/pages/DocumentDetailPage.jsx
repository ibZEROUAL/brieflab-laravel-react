import { useCallback } from 'react'
import { Link, useNavigate, useParams } from 'react-router'
import { deleteDocument, getDocument, indexDocument } from '../api/documents'
import { useAuth } from '../auth/useAuth'
import Alert from '../components/Alert'
import IndexStatusBadge from '../components/IndexStatusBadge'
import Loader from '../components/Loader'
import { DOCUMENT_TYPES } from '../constants/labels'
import { useApi } from '../hooks/useApi'
import { useAsyncAction } from '../hooks/useAsyncAction'
import { formatDate } from '../utils/format'

export default function DocumentDetailPage() {
  const { id } = useParams()
  const { user } = useAuth()
  const navigate = useNavigate()

  const fetchDocument = useCallback(() => getDocument(id), [id])
  const { data: document, error, loading, reload } = useApi(fetchDocument)
  const indexing = useAsyncAction(indexDocument)
  const deletion = useAsyncAction(deleteDocument)

  async function handleIndex() {
    const result = await indexing.run(id)
    if (result !== undefined) reload()
  }

  async function handleDelete() {
    if (!window.confirm('Supprimer définitivement ce document ?')) return
    const result = await deletion.run(id)
    if (result !== undefined) navigate('/documents')
  }

  if (loading) return <Loader />
  if (error) return <Alert error={error} />

  const isOwner = document.createdBy?.id === user.id

  return (
    <article>
      <p>
        <Link to="/documents">← Retour aux documents</Link>
      </p>

      <div className="page-header">
        <h1>{document.title}</h1>
        <div className="actions">
          <button type="button" className="button" disabled={indexing.pending} onClick={handleIndex}>
            Indexer
          </button>
          {isOwner && (
            <>
              <Link to={`/documents/${document.id}/edit`} className="button">
                Modifier
              </Link>
              <button
                type="button"
                className="button button--danger"
                disabled={deletion.pending}
                onClick={handleDelete}
              >
                Supprimer
              </button>
            </>
          )}
        </div>
      </div>

      <Alert error={indexing.error} onClose={indexing.clearError} />
      <Alert error={deletion.error} onClose={deletion.clearError} />

      <dl className="meta">
        <dt>Type</dt>
        <dd>{DOCUMENT_TYPES[document.type] ?? document.type}</dd>
        <dt>Source</dt>
        <dd>{document.source ?? '—'}</dd>
        <dt>Indexation</dt>
        <dd>
          <IndexStatusBadge status={document.indexStatus} />
          {document.indexedAt && <span className="muted"> le {formatDate(document.indexedAt)}</span>}
        </dd>
        <dt>Auteur</dt>
        <dd>{document.createdBy?.name}</dd>
        <dt>Mis à jour</dt>
        <dd>{formatDate(document.updatedAt)}</dd>
      </dl>

      <div className="markdown-content">{document.content}</div>
    </article>
  )
}
