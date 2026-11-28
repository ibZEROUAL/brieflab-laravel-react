import { useEffect, useState } from 'react'
import { Link, useNavigate, useParams } from 'react-router'
import { createDocument, getDocument, updateDocument } from '../api/documents'
import Alert from '../components/Alert'
import Loader from '../components/Loader'
import { DOCUMENT_TYPES } from '../constants/labels'

const EMPTY_DOCUMENT = { title: '', type: 'autre', source: '', content: '' }

/** Création (/documents/new) et modification (/documents/:id/edit) d'un document. */
export default function DocumentFormPage() {
  const { id } = useParams()
  const isEdit = Boolean(id)
  const navigate = useNavigate()

  const [form, setForm] = useState(EMPTY_DOCUMENT)
  const [loading, setLoading] = useState(isEdit)
  const [pending, setPending] = useState(false)
  const [error, setError] = useState(null)

  useEffect(() => {
    if (!isEdit) return

    getDocument(id)
      .then((document) =>
        setForm({
          title: document.title,
          type: document.type,
          source: document.source ?? '',
          content: document.content,
        }),
      )
      .catch(setError)
      .finally(() => setLoading(false))
  }, [id, isEdit])

  function handleChange(event) {
    setForm({ ...form, [event.target.name]: event.target.value })
  }

  async function handleSubmit(event) {
    event.preventDefault()
    setPending(true)
    setError(null)

    const payload = { ...form, source: form.source.trim() || null }

    try {
      const saved = isEdit ? await updateDocument(id, payload) : await createDocument(payload)
      navigate(`/documents/${saved.id}`)
    } catch (caught) {
      setError(caught)
    } finally {
      setPending(false)
    }
  }

  if (loading) return <Loader />

  const fieldError = (field) => error?.errors?.[field]?.[0]

  return (
    <section>
      <p>
        <Link to={isEdit ? `/documents/${id}` : '/documents'}>← Annuler</Link>
      </p>
      <h1>{isEdit ? 'Modifier le document' : 'Nouveau document'}</h1>

      <form className="card form" onSubmit={handleSubmit} noValidate>
        <Alert error={error} />

        <label className="field">
          <span>Titre *</span>
          <input name="title" value={form.title} onChange={handleChange} maxLength={200} required />
          {fieldError('title') && <small className="field-error">{fieldError('title')}</small>}
        </label>

        <label className="field">
          <span>Type *</span>
          <select name="type" value={form.type} onChange={handleChange}>
            {Object.entries(DOCUMENT_TYPES).map(([value, label]) => (
              <option key={value} value={value}>
                {label}
              </option>
            ))}
          </select>
          {fieldError('type') && <small className="field-error">{fieldError('type')}</small>}
        </label>

        <label className="field">
          <span>Source</span>
          <input name="source" value={form.source} onChange={handleChange} />
          {fieldError('source') && <small className="field-error">{fieldError('source')}</small>}
        </label>

        <label className="field">
          <span>Contenu (markdown) *</span>
          <textarea name="content" value={form.content} onChange={handleChange} rows={18} required />
          {fieldError('content') && <small className="field-error">{fieldError('content')}</small>}
        </label>

        <div className="actions">
          <button type="submit" className="button button--primary" disabled={pending}>
            {pending ? 'Enregistrement…' : 'Enregistrer'}
          </button>
        </div>
      </form>
    </section>
  )
}
