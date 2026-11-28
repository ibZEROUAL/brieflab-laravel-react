import { BrowserRouter, Navigate, Route, Routes } from 'react-router'
import { AuthProvider } from './auth/AuthProvider'
import RequireAuth from './auth/RequireAuth'
import Layout from './components/Layout'
import AssistantPage from './pages/AssistantPage'
import BriefDetailPage from './pages/BriefDetailPage'
import BriefGeneratePage from './pages/BriefGeneratePage'
import BriefsPage from './pages/BriefsPage'
import CompetencesPage from './pages/CompetencesPage'
import DocumentDetailPage from './pages/DocumentDetailPage'
import DocumentFormPage from './pages/DocumentFormPage'
import DocumentsPage from './pages/DocumentsPage'
import LoginPage from './pages/LoginPage'
import NotFoundPage from './pages/NotFoundPage'

export default function App() {
  return (
    <AuthProvider>
      <BrowserRouter>
        <Routes>
          <Route path="/login" element={<LoginPage />} />

          <Route element={<RequireAuth />}>
            <Route element={<Layout />}>
              <Route index element={<Navigate to="/documents" replace />} />

              <Route path="documents" element={<DocumentsPage />} />
              <Route path="documents/new" element={<DocumentFormPage />} />
              <Route path="documents/:id" element={<DocumentDetailPage />} />
              <Route path="documents/:id/edit" element={<DocumentFormPage />} />

              <Route path="competences" element={<CompetencesPage />} />

              <Route path="briefs" element={<BriefsPage />} />
              <Route path="briefs/generate" element={<BriefGeneratePage />} />
              <Route path="briefs/:id" element={<BriefDetailPage />} />

              <Route path="assistant" element={<AssistantPage />} />

              <Route path="*" element={<NotFoundPage />} />
            </Route>
          </Route>
        </Routes>
      </BrowserRouter>
    </AuthProvider>
  )
}
