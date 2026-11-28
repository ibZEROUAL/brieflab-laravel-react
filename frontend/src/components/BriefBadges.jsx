import { BRIEF_ORIGINS, BRIEF_STATUSES } from '../constants/labels'
import Badge from './Badge'

export function BriefStatusBadge({ status }) {
  return (
    <Badge variant={status === 'validated' ? 'success' : 'warning'}>{BRIEF_STATUSES[status] ?? status}</Badge>
  )
}

export function BriefOriginBadge({ origin }) {
  return <Badge variant={origin === 'ai' ? 'info' : 'neutral'}>{BRIEF_ORIGINS[origin] ?? origin}</Badge>
}
