import { useEffect, useState } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import { api } from '../api';
import { useApi, useSubmit } from '../hooks';
import { Field, FormCard, Loading, PageHeader } from '../components/ui';

export default function FiliereForm() {
  const { code } = useParams();
  const navigate = useNavigate();
  const [existing] = useApi(code && `/filiere/${code}`);
  const [values, setValues] = useState({ codefiliere: '', libelle: '', effectif: 30 });
  const { saving, error, errors, submit } = useSubmit();

  useEffect(() => {
    if (existing) setValues({ codefiliere: existing.Filiere.codefiliere, libelle: existing.Filiere.libelle, effectif: existing.Filiere.effectif });
  }, [existing]);

  if (code && !existing) return <Loading />;

  const change = (e) => setValues({ ...values, [e.target.name]: e.target.value });

  const onSubmit = (e) => {
    e.preventDefault();
    submit(async () => {
      const d = await api(code ? `/filiere/${code}` : '/filiere', { method: code ? 'PUT' : 'POST', body: values });
      navigate(`/filieres/${d.Filiere.codefiliere}`);
    });
  };

  return (
    <>
      <PageHeader title={code ? 'Edit Filiere' : 'Add Filiere'} />
      <FormCard onSubmit={onSubmit} cancel="/filieres" saving={saving} error={error} submitLabel={code ? 'Update' : 'Create'}>
        <Field label="Code" name="codefiliere" value={values.codefiliere} onChange={change} errors={errors} col="col-md-4" placeholder="DDOFS" required />
        <Field label="Libellé" name="libelle" value={values.libelle} onChange={change} errors={errors} col="col-md-8" required />
        <Field label="Places (effectif)" name="effectif" type="number" min="1" value={values.effectif} onChange={change} errors={errors} col="col-md-4" required />
      </FormCard>
    </>
  );
}
