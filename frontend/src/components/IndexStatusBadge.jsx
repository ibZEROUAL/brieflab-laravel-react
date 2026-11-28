import { INDEX_STATUSES } from '../constants/labels'
import Badge from './Badge'

const VARIANTS = {
  not_indexed: 'neutral',
  pending: 'warning',
  indexed: 'success',
  failed: 'danger',
}

export default function IndexStatusBadge({ status }) {
  return <Badge variant={VARIANTS[status] ?? 'neutral'}>{INDEX_STATUSES[status] ?? status}</Badge>
}
