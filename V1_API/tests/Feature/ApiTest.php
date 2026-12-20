<?php

namespace Tests\Feature;

use App\Models\Etudiant;
use App\Models\Filiere;
use App\Models\Module;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use Laravel\Passport\Passport;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    private function login(): void
    {
        Passport::actingAs(User::first());
    }

    public function test_login_and_protected_routes(): void
    {
        Artisan::call('passport:client', ['--personal' => true, '--name' => 'Personal Access Client']);

        $this->getJson('/api/etudiant')->assertUnauthorized();
        $this->postJson('/api/login', ['email' => 'admin@example.com', 'password' => 'wrong'])->assertUnauthorized();
        $this->postJson('/api/login', ['email' => 'admin@example.com', 'password' => 'password'])
            ->assertOk()->assertJsonStructure(['success' => ['token']]);
        $nouveau = ['name' => 'new', 'email' => 'new@example.com', 'password' => 'secret123', 'c_password' => 'secret123'];
        $this->postJson('/api/register', $nouveau)->assertForbidden();
        config(['app.allow_registration' => true]);
        $this->postJson('/api/register', $nouveau)->assertCreated();
    }

    public function test_etudiant_crud_with_files(): void
    {
        Storage::fake('public');
        $this->login();

        $id = $this->post('/api/etudiant', [
            'cne' => 'X1', 'nom' => 'Zahra', 'prenom' => 'Lina', 'email' => 'lina@example.com',
            'ville' => 'Rabat', 'datenaissance' => '2002-05-01',
            'photo' => UploadedFile::fake()->image('p.jpg'),
            'cv' => UploadedFile::fake()->create('cv.pdf', 50, 'application/pdf'),
        ], ['Accept' => 'application/json'])->assertCreated()->json('etudiant.id');

        Storage::disk('public')->assertExists(Etudiant::find($id)->photo);
        $this->getJson('/api/etudiant?search=lina')->assertOk()->assertJsonCount(1);
        $this->getJson('/api/etudiant?per_page=4')->assertOk()->assertJsonCount(4, 'data')
            ->assertJsonPath('meta.per_page', 4)->assertJsonPath('meta.total', Etudiant::count());
        $this->putJson("/api/etudiant/$id", ['cne' => 'X1', 'nom' => 'Zahraoui', 'prenom' => 'Lina', 'email' => 'lina@example.com', 'datenaissance' => '2002-05-01'])
            ->assertOk()->assertJsonPath('etudiant.nom', 'Zahraoui');
        $this->postJson('/api/etudiant', ['cne' => 'X1'])->assertUnprocessable()->assertJsonValidationErrors(['cne', 'nom', 'email']);
        $this->deleteJson("/api/etudiant/$id")->assertOk();
        $this->getJson("/api/etudiant/$id")->assertNotFound();
    }

    public function test_uploads_can_be_stored_in_the_database(): void
    {
        config(['filesystems.uploads' => 'database']);
        $this->login();

        $etudiant = $this->post('/api/etudiant', [
            'cne' => 'X2', 'nom' => 'Amrani', 'prenom' => 'Sara', 'email' => 'sara@example.com', 'datenaissance' => '2001-03-04',
            'photo' => UploadedFile::fake()->image('p.png'),
        ], ['Accept' => 'application/json'])->assertCreated()->json('etudiant');

        $this->assertStringContainsString('/fichiers/photos/', $etudiant['photo_url']);
        $this->get(parse_url($etudiant['photo_url'], PHP_URL_PATH))->assertOk()->assertHeader('Content-Type', 'image/png');

        $this->deleteJson('/api/etudiant/'.$etudiant['id'])->assertOk();
        $this->assertDatabaseCount('fichiers', 0);
    }

    public function test_filiere_by_code_and_capacity(): void
    {
        $this->login();
        $this->postJson('/api/filiere', ['codefiliere' => 'TINY', 'libelle' => 'Tiny', 'effectif' => 1])->assertCreated();
        $this->getJson('/api/filiere/TINY')->assertOk()->assertJsonPath('Filiere.codefiliere', 'TINY');

        $filiere = Filiere::where('codefiliere', 'TINY')->first();
        [$a, $b] = Etudiant::take(2)->get();
        $this->postJson('/api/inscription', ['etudiant_id' => $a->id, 'filiere_id' => $filiere->id, 'dateinscription' => '2024-09-01'])->assertCreated();
        $this->postJson('/api/inscription', ['etudiant_id' => $a->id, 'filiere_id' => $filiere->id, 'dateinscription' => '2024-09-01'])->assertJsonValidationErrors('etudiant_id');
        $this->postJson('/api/inscription', ['etudiant_id' => $b->id, 'filiere_id' => $filiere->id, 'dateinscription' => '2024-09-01'])->assertJsonValidationErrors('filiere_id');
        $this->putJson('/api/filiere/TINY', ['codefiliere' => 'TINY', 'libelle' => 'Tiny', 'effectif' => 0])->assertJsonValidationErrors('effectif');
        $this->deleteJson('/api/filiere/TINY')->assertOk();
    }

    public function test_efm_needs_inscription(): void
    {
        $this->login();
        $etudiant = Etudiant::create(['cne' => 'N1', 'nom' => 'B', 'prenom' => 'A', 'email' => 'ab@example.com', 'datenaissance' => '2000-01-01']);
        $module = Module::first();

        $this->postJson('/api/efm', ['etudiant_id' => $etudiant->id, 'module_id' => $module->id, 'note' => 12])->assertJsonValidationErrors('module_id');
        $this->postJson('/api/efm', ['etudiant_id' => $etudiant->id, 'module_id' => $module->id, 'note' => 21])->assertJsonValidationErrors('note');
        $etudiant->inscriptions()->create(['filiere_id' => $module->filiere_id, 'dateinscription' => '2024-09-01']);
        $this->postJson('/api/efm', ['etudiant_id' => $etudiant->id, 'module_id' => $module->id, 'note' => 12.5])->assertCreated();
        $this->postJson('/api/module', ['filiere_id' => $module->filiere_id, 'codemodule' => $module->codemodule, 'libellemodule' => 'x', 'coef' => 1])
            ->assertJsonValidationErrors('codemodule');
    }

    public function test_results(): void
    {
        $this->login();
        $pv = $this->getJson('/api/pv/DDOFS')->assertOk()->json();
        $this->assertSame(1, $pv['etudiants'][0]['rang']);
        $this->getJson('/api/mg')->assertOk()->assertJsonCount(5, 'Filieres');
        $this->getJson('/api/dashboard')->assertOk()->assertJsonPath('totaux.filieres', 5);
        $this->getJson('/api/releve/'.Etudiant::first()->id)->assertOk()->assertJsonStructure(['releve' => [['efms', 'moyenne', 'decision']]]);
    }

    public function test_api_docs_are_public(): void
    {
        $this->get('/docs/api.json')->assertOk();
    }
}
