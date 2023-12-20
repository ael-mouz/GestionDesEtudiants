import { Navigate, Route, Routes } from 'react-router-dom';
import { useAuth } from './auth';
import Layout from './components/Layout';
import { Loading } from './components/ui';
import Login from './pages/Login';
import Dashboard from './pages/Dashboard';
import Etudiants from './pages/Etudiants';
import EtudiantForm from './pages/EtudiantForm';
import EtudiantShow from './pages/EtudiantShow';
import Filieres from './pages/Filieres';
import FiliereForm from './pages/FiliereForm';
import FiliereShow from './pages/FiliereShow';
import Inscriptions from './pages/Inscriptions';
import InscriptionForm from './pages/InscriptionForm';
import Modules from './pages/Modules';
import ModuleForm from './pages/ModuleForm';
import Notes from './pages/Notes';
import NoteForm from './pages/NoteForm';

function Protected({ children }) {
  const { user, ready } = useAuth();
  if (!ready) return <Loading />;
  return user ? children : <Navigate to="/login" replace />;
}

export default function App() {
  const { user } = useAuth();

  return (
    <Routes>
      <Route path="/login" element={user ? <Navigate to="/" replace /> : <Login />} />
      <Route element={<Protected><Layout /></Protected>}>
        <Route index element={<Dashboard />} />
        <Route path="etudiants" element={<Etudiants />} />
        <Route path="etudiants/new" element={<EtudiantForm />} />
        <Route path="etudiants/:id" element={<EtudiantShow />} />
        <Route path="etudiants/:id/edit" element={<EtudiantForm />} />
        <Route path="filieres" element={<Filieres />} />
        <Route path="filieres/new" element={<FiliereForm />} />
        <Route path="filieres/:code" element={<FiliereShow />} />
        <Route path="filieres/:code/edit" element={<FiliereForm />} />
        <Route path="inscriptions" element={<Inscriptions />} />
        <Route path="inscriptions/new" element={<InscriptionForm />} />
        <Route path="inscriptions/:id/edit" element={<InscriptionForm />} />
        <Route path="modules" element={<Modules />} />
        <Route path="modules/new" element={<ModuleForm />} />
        <Route path="modules/:id/edit" element={<ModuleForm />} />
        <Route path="notes" element={<Notes />} />
        <Route path="notes/new" element={<NoteForm />} />
        <Route path="notes/:id/edit" element={<NoteForm />} />
        <Route path="*" element={<Navigate to="/" replace />} />
      </Route>
    </Routes>
  );
}
