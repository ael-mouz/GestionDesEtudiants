import { useEffect, useState } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import { api } from '../api';
import { useApi, useSubmit } from '../hooks';
import { Field, FormCard, Loading, PageHeader } from '../components/ui';

export default function NoteForm() {
  const { id } = useParams();
  const navigate = useNavigate();
  const [existing] = useApi(id && `/efm/${id}`);
  const [etudiants] = useApi('/etudiant');
  const [modules] = useApi('/module');
  const [values, setValues] = useState({ etudiant_id: '', module_id: '', note: '' });
  const { saving, error, errors, submit } = useSubmit();

  useEffect(() => {
    if (existing) {
      const { etudiant_id, module_id, note } = existing.efm;
      setValues({ etudiant_id, module_id, note });
    }
  }, [existing]);

  if ((id && !existing) || !etudiants || !modules) return <Loading />;

  const change = (e) => setValues({ ...values, [e.target.name]: e.target.value });

  // Only offer the modules of the filieres the student is enrolled in.
  const etudiant = etudiants.find((e) => String(e.id) === String(values.etudiant_id));
  const filiereIds = etudiant?.filieres?.map((f) => f.id);
  const choices = filiereIds ? modules.filter((m) => filiereIds.includes(m.filiere_id)) : modules;

  const onSubmit = (e) => {
    e.preventDefault();
    submit(async () => {
      await api(id ? `/efm/${id}` : '/efm', { method: id ? 'PUT' : 'POST', body: values });
      navigate('/notes');
    });
  };

  return (
    <>
      <PageHeader title={id ? 'Edit Note' : 'Add Note'} subtitle="The student must be enrolled in the module's filiere." />
      <FormCard onSubmit={onSubmit} cancel="/notes" saving={saving} error={error} submitLabel={id ? 'Update' : 'Create'}>
        <Field label="Etudiant" name="etudiant_id" type="select" value={values.etudiant_id} onChange={change} errors={errors} required
          options={etudiants.map((e) => [e.id, `${e.prenom} ${e.nom} · ${e.cne}`])} />
        <Field label="Module" name="module_id" type="select" value={values.module_id} onChange={change} errors={errors} required
          options={choices.map((m) => [m.id, `${m.filiere?.codefiliere} · ${m.codemodule} ${m.libellemodule}`])} />
        <Field label="Note / 20" name="note" type="number" min="0" max="20" step="0.01" value={values.note} onChange={change} errors={errors} col="col-md-4" required />
      </FormCard>
    </>
  );
}
