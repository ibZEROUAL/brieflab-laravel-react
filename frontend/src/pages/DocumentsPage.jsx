import { useCallback, useState } from 'react'
import { Link, useSearchParams } from 'react-router'
import { indexDocument, listDocuments } from '../api/documents'
import Alert from '../components/Alert'
import IndexStatusBadge from '../components/IndexStatusBadge'
import Loader from '../components/Loader'
import Pagination from '../components/Pagination'
import { DOCUMENT_TYPES } from '../constants/labels'
import { useApi } from '../hooks/useApi'
import { useAsyncAction } from '../hooks/useAsyncAction'

export default function DocumentsPage() {
  const [searchParams, setSearchParams] = useSearchParams()
  const type = searchParams.get('type') ?? ''
  const q = searchParams.get('q') ?? ''
  const page = searchParams.get('page') ?? '1'
  const [search, setSearch] = useState(q)

  const fetchDocuments = useCallback(() => listDocuments({ type, q, page }), [type, q, page])
  const { data, error, loading, reload } = useApi(fetchDocuments)
  const indexing = useAsyncAction(indexDocument)

  function updateFilters(changes) {
    const next = new URLSearchParams(searchParams)
    Object.entries(changes).forEach(([key, value]) => (value ? next.set(key, value) : next.delete(key)))
    if (!('page' in changes)) next.delete('page')
    setSearchParams(next)
  }

  function handleSearch(event) {
    event.preventDefault()
    updateFilters({ q: search.trim() })
  }

  async function handleIndex(document) {
    const result = await indexing.run(document.id)
    if (result !== undefined) reload()
  }

  return (
    <section>
      <div className="page-header">
        <h1>Documents</h1>
        <Link to="/documents/new" className="button button--primary">
          Nouveau document
        </Link>
      </div>

      <div className="toolbar">
        <label className="field field--inline">
          <span>Type</span>
          <select value={type} onChange={(event) => updateFilters({ type: event.target.value })}>
            <option value="">Tous</option>
            {Object.entries(DOCUMENT_TYPES).map(([value, label]) => (
              <option key={value} value={value}>
                {label}
              </option>
            ))}
          </select>
        </label>
        <form className="search" onSubmit={handleSearch}>
          <input
            type="search"
            placeholder="Rechercher dans les titres…"
            value={search}
            onChange={(event) => setSearch(event.target.value)}
          />
          <button type="submit" className="button">
            Rechercher
          </button>
        </form>
      </div>

      <Alert error={indexing.error} onClose={indexing.clearError} />
      <Alert error={error} />

      {loading && <Loader />}

      {data && data.data.length === 0 && <p className="muted">Aucun document.</p>}

      {data && data.data.length > 0 && (
        <table className="table">
          <thead>
            <tr>
              <th>Titre</th>
              <th>Type</th>
              <th>Indexation</th>
              <th>Auteur</th>
              <th aria-label="Actions" />
            </tr>
          </thead>
          <tbody>
            {data.data.map((document) => (
              <tr key={document.id}>
                <td>
                  <Link to={`/documents/${document.id}`}>{document.title}</Link>
                </td>
                <td className="nowrap">{DOCUMENT_TYPES[document.type] ?? document.type}</td>
                <td>
                  <IndexStatusBadge status={document.indexStatus} />
                </td>
                <td className="nowrap">{document.createdBy?.name}</td>
                <td className="actions">
                  <button
                    type="button"
                    className="button button--small"
                    disabled={indexing.pending}
                    onClick={() => handleIndex(document)}
                  >
                    Indexer
                  </button>
                </td>
              </tr>
            ))}
          </tbody>
        </table>
      )}

      <Pagination meta={data?.meta} onPageChange={(nextPage) => updateFilters({ page: String(nextPage) })} />
    </section>
  )
}
