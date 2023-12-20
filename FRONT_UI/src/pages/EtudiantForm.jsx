import { useEffect, useState } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import { api } from '../api';
import { useApi, useSubmit } from '../hooks';
import { Avatar, Field, FormCard, Loading, PageHeader } from '../components/ui';

const empty = { cne: '', nom: '', prenom: '', email: '', ville: '', datenaissance: '' };

export default function EtudiantForm() {
  const { id } = useParams();
  const navigate = useNavigate();
  const [existing] = useApi(id && `/etudiant/${id}`);
  const [values, setValues] = useState(empty);
  const [preview, setPreview] = useState(null);
  const { saving, error, errors, submit } = useSubmit();

  useEffect(() => {
    if (existing) setValues(Object.fromEntries(Object.keys(empty).map((k) => [k, existing.etudiant[k] ?? ''])));
  }, [existing]);

  if (id && !existing) return <Loading />;

  const change = (e) => setValues({ ...values, [e.target.name]: e.target.value });

  const onSubmit = (e) => {
    e.preventDefault();
    const form = new FormData(e.target);
    ['photo', 'cv'].forEach((f) => { if (!form.get(f)?.size) form.delete(f); });
    submit(async () => {
      const d = await api(id ? `/etudiant/${id}` : '/etudiant', { method: id ? 'PUT' : 'POST', form });
      navigate(`/etudiants/${d.etudiant.id}`);
    });
  };

  return (
    <>
      <PageHeader title={id ? 'Edit Etudiant' : 'Add Etudiant'} />
      <FormCard onSubmit={onSubmit} cancel={id ? `/etudiants/${id}` : '/etudiants'} saving={saving} error={error} submitLabel={id ? 'Update' : 'Create'}>
        <div className="col-12 d-flex align-items-center gap-3">
          {preview ? <img src={preview} alt="" className="avatar avatar-lg" /> : <Avatar etudiant={existing?.etudiant ?? values} large />}
          <div className="flex-grow-1">
            <Field label="Photo" name="photo" type="file" accept="image/*" col="" errors={errors}
              onChange={(e) => e.target.files[0] && setPreview(URL.createObjectURL(e.target.files[0]))} />
          </div>
        </div>
        <Field label="CNE" name="cne" value={values.cne} onChange={change} errors={errors} col="col-md-4" required />
        <Field label="Nom" name="nom" value={values.nom} onChange={change} errors={errors} col="col-md-4" required />
        <Field label="Prénom" name="prenom" value={values.prenom} onChange={change} errors={errors} col="col-md-4" required />
        <Field label="Email" name="email" type="email" value={values.email} onChange={change} errors={errors} required />
        <Field label="Ville" name="ville" value={values.ville} onChange={change} errors={errors} col="col-md-3" />
        <Field label="Date de naissance" name="datenaissance" type="date" value={values.datenaissance} onChange={change} errors={errors} col="col-md-3" required />
        <Field label={existing?.etudiant.cv_url ? 'CV (PDF) · leave empty to keep the current one' : 'CV (PDF)'} name="cv" type="file" accept="application/pdf" errors={errors} col="col-12" />
      </FormCard>
    </>
  );
}
