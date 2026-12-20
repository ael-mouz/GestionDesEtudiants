import { useEffect, useState } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import { api } from '../api';
import { useApi, useSubmit } from '../hooks';
import { Field, FormCard, Loading, PageHeader } from '../components/ui';

export default function InscriptionForm() {
  const { id } = useParams();
  const navigate = useNavigate();
  const [existing] = useApi(id && `/inscription/${id}`);
  const [etudiants] = useApi('/etudiant');
  const [filieres] = useApi('/filiere');
  const [values, setValues] = useState({ etudiant_id: '', filiere_id: '', dateinscription: new Date().toISOString().slice(0, 10) });
  const { saving, error, errors, submit } = useSubmit();

  useEffect(() => {
    if (existing) {
      const { etudiant_id, filiere_id, dateinscription } = existing.inscription;
      setValues({ etudiant_id, filiere_id, dateinscription });
    }
  }, [existing]);

  if ((id && !existing) || !etudiants || !filieres) return <Loading />;

  const change = (e) => setValues({ ...values, [e.target.name]: e.target.value });

  const onSubmit = (e) => {
    e.preventDefault();
    submit(async () => {
      await api(id ? `/inscription/${id}` : '/inscription', { method: id ? 'PUT' : 'POST', body: values });
      navigate('/inscriptions');
    });
  };

  return (
    <>
      <PageHeader title={id ? 'Edit Inscription' : 'Enroll a Student'} subtitle="A filiere cannot take more students than its capacity." />
      <FormCard onSubmit={onSubmit} cancel="/inscriptions" saving={saving} error={error} submitLabel={id ? 'Update' : 'Enroll'}>
        <Field label="Etudiant" name="etudiant_id" type="select" value={values.etudiant_id} onChange={change} errors={errors} required
          options={etudiants.map((e) => [e.id, `${e.prenom} ${e.nom} · ${e.cne}`])} />
        <Field label="Filiere" name="filiere_id" type="select" value={values.filiere_id} onChange={change} errors={errors} required
          options={filieres.map((f) => [f.id, `${f.codefiliere} · ${f.inscriptions_count}/${f.effectif} places`])} />
        <Field label="Date d'inscription" name="dateinscription" type="date" value={values.dateinscription} onChange={change} errors={errors} required />
      </FormCard>
    </>
  );
}
