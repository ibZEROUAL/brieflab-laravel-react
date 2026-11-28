import { Link } from 'react-router'

export default function NotFoundPage() {
  return (
    <section>
      <h1>Page introuvable</h1>
      <p>
        <Link to="/documents">Retour aux documents</Link>
      </p>
    </section>
  )
}
