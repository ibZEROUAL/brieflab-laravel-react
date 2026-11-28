import { useCallback, useState } from 'react'
import { listCompetences } from '../api/competences'
import Alert from '../components/Alert'
import Badge from '../components/Badge'
import Loader from '../components/Loader'
import { COMPETENCE_TYPES } from '../constants/labels'
import { useApi } from '../hooks/useApi'

export default function CompetencesPage() {
  const [type, setType] = useState('')

  const fetchCompetences = useCallback(() => listCompetences(type), [type])
  const { data: competences, error, loading } = useApi(fetchCompetences)

  return (
    <section>
      <div className="page-header">
        <h1>Référentiel de compétences</h1>
      </div>

      <div className="toolbar">
        <label className="field field--inline">
          <span>Type</span>
          <select value={type} onChange={(event) => setType(event.target.value)}>
            <option value="">Toutes</option>
            {Object.entries(COMPETENCE_TYPES).map(([value, label]) => (
              <option key={value} value={value}>
                {label}
              </option>
            ))}
          </select>
        </label>
      </div>

      <Alert error={error} />
      {loading && <Loader />}

      {competences && (
        <table className="table">
          <thead>
            <tr>
              <th>Code</th>
              <th>Type</th>
              <th>Libellé</th>
            </tr>
          </thead>
          <tbody>
            {competences.map((competence) => (
              <tr key={competence.id}>
                <td>
                  <strong>{competence.code}</strong>
                </td>
                <td>
                  <Badge variant={competence.type === 'technique' ? 'info' : 'neutral'}>
                    {COMPETENCE_TYPES[competence.type] ?? competence.type}
                  </Badge>
                </td>
                <td>{competence.libelle}</td>
              </tr>
            ))}
          </tbody>
        </table>
      )}
    </section>
  )
}
