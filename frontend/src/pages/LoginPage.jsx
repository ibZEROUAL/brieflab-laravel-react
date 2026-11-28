import { useState } from 'react'
import { Navigate, useLocation, useNavigate } from 'react-router'
import { useAuth } from '../auth/useAuth'
import Alert from '../components/Alert'

export default function LoginPage() {
  const { user, login } = useAuth()
  const navigate = useNavigate()
  const location = useLocation()
  const [form, setForm] = useState({ email: '', password: '' })
  const [error, setError] = useState(null)
  const [pending, setPending] = useState(false)

  const redirectTo = location.state?.from?.pathname ?? '/documents'

  if (user) {
    return <Navigate to={redirectTo} replace />
  }

  function handleChange(event) {
    setForm({ ...form, [event.target.name]: event.target.value })
  }

  async function handleSubmit(event) {
    event.preventDefault()
    setPending(true)
    setError(null)
    try {
      await login(form.email, form.password)
      navigate(redirectTo, { replace: true })
    } catch (caught) {
      setError(caught)
    } finally {
      setPending(false)
    }
  }

  return (
    <div className="login-page">
      <form className="card login-card" onSubmit={handleSubmit}>
        <h1>BriefLab</h1>
        <p className="muted">Connectez-vous pour accéder aux documents et aux briefs.</p>

        <Alert error={error} />

        <label className="field">
          <span>Adresse e-mail</span>
          <input
            type="email"
            name="email"
            autoComplete="username"
            value={form.email}
            onChange={handleChange}
            required
            autoFocus
          />
        </label>

        <label className="field">
          <span>Mot de passe</span>
          <input
            type="password"
            name="password"
            autoComplete="current-password"
            value={form.password}
            onChange={handleChange}
            required
          />
        </label>

        <button type="submit" className="button button--primary" disabled={pending}>
          {pending ? 'Connexion…' : 'Se connecter'}
        </button>

        <p className="muted small">Compte de démo : formateur@brieflab.test / password</p>
      </form>
    </div>
  )
}
