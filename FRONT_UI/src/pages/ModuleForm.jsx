import { useEffect, useState } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import { api } from '../api';
import { useApi, useSubmit } from '../hooks';
import { Field, FormCard, Loading, PageHeader } from '../components/ui';

export default function ModuleForm() {
  const { id } = useParams();
  const navigate = useNavigate();
  const [existing] = useApi(id && `/module/${id}`);
  const [filieres] = useApi('/filiere');
  const [values, setValues] = useState({ filiere_id: '', codemodule: '', libellemodule: '', coef: 1 });
  const { saving, error, errors, submit } = useSubmit();

  useEffect(() => {
    if (existing) {
      const { filiere_id, codemodule, libellemodule, coef } = existing.Module;
      setValues({ filiere_id, codemodule, libellemodule, coef });
    }
  }, [existing]);

  if ((id && !existing) || !filieres) return <Loading />;

  const change = (e) => setValues({ ...values, [e.target.name]: e.target.value });

  const onSubmit = (e) => {
    e.preventDefault();
    submit(async () => {
      await api(id ? `/module/${id}` : '/module', { method: id ? 'PUT' : 'POST', body: values });
      navigate('/modules');
    });
  };

  return (
    <>
      <PageHeader title={id ? 'Edit Module' : 'Add Module'} />
      <FormCard onSubmit={onSubmit} cancel="/modules" saving={saving} error={error} submitLabel={id ? 'Update' : 'Create'}>
        <Field label="Filiere" name="filiere_id" type="select" value={values.filiere_id} onChange={change} errors={errors} col="col-12" required
          options={filieres.map((f) => [f.id, `${f.codefiliere} · ${f.libelle}`])} />
        <Field label="Code module" name="codemodule" value={values.codemodule} onChange={change} errors={errors} col="col-md-4" placeholder="M101" required />
        <Field label="Libellé" name="libellemodule" value={values.libellemodule} onChange={change} errors={errors} required />
        <Field label="Coef" name="coef" type="number" min="1" max="10" value={values.coef} onChange={change} errors={errors} col="col-md-2" required />
      </FormCard>
    </>
  );
}
