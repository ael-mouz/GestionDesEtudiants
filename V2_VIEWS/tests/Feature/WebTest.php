<?php

namespace Tests\Feature;

use App\Models\Efm;
use App\Models\Etudiant;
use App\Models\Filiere;
use App\Models\Inscription;
use App\Models\Module;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class WebTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    public function test_guests_are_sent_to_login_and_can_sign_in(): void
    {
        $this->get('/')->assertRedirect('/login');
        $this->get('/login')->assertOk()->assertSee('Sign in');
        $this->post('/login', ['email' => 'admin@example.com', 'password' => 'wrong'])->assertSessionHasErrors('email');
        $this->post('/login', ['email' => 'admin@example.com', 'password' => 'password'])->assertRedirect('/');
    }

    public function test_every_page_renders(): void
    {
        $this->actingAs(User::first());
        $etudiant = Etudiant::first();
        $filiere = Filiere::first();

        foreach ([
            '/', '/etudiants', '/etudiants?search=fadili', '/etudiants/create', "/etudiants/{$etudiant->id}", "/etudiants/{$etudiant->id}/edit",
            '/filieres', '/filieres/create', "/filieres/{$filiere->id}", "/filieres/{$filiere->id}/edit",
            '/inscriptions', '/inscriptions/create', '/inscriptions/'.Inscription::first()->id, '/inscriptions/'.Inscription::first()->id.'/edit',
            '/modules', '/modules/create', '/modules/'.Module::first()->id.'/edit',
            '/efms', '/efms/create', '/efms/'.Efm::first()->id, '/efms/'.Efm::first()->id.'/edit',
            '/users', '/users/create', '/profile',
        ] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_etudiant_crud_with_photo_and_cv(): void
    {
        Storage::fake('public');
        $this->actingAs(User::first());

        $this->post('/etudiants', [
            'cne' => 'X1', 'nom' => 'Zahra', 'prenom' => 'Lina', 'email' => 'lina@example.com', 'datenaissance' => '2002-05-01',
            'photo' => UploadedFile::fake()->image('p.jpg'),
            'cv' => UploadedFile::fake()->create('cv.pdf', 50, 'application/pdf'),
        ])->assertSessionHasNoErrors();

        $etudiant = Etudiant::where('cne', 'X1')->first();
        Storage::disk('public')->assertExists([$etudiant->photo, $etudiant->cv]);

        $this->put("/etudiants/{$etudiant->id}", [
            'cne' => 'X1', 'nom' => 'Zahraoui', 'prenom' => 'Lina', 'email' => 'lina@example.com', 'datenaissance' => '2002-05-01',
            'photo' => UploadedFile::fake()->image('new.jpg'),
        ])->assertSessionHasNoErrors();
        $old = $etudiant->photo;
        $etudiant->refresh();
        $this->assertSame('Zahraoui', $etudiant->nom);
        Storage::disk('public')->assertMissing($old);

        $this->delete("/etudiants/{$etudiant->id}")->assertRedirect('/etudiants');
        $this->assertNull(Etudiant::find($etudiant->id));
    }

    public function test_uploads_can_be_stored_in_the_database(): void
    {
        config(['filesystems.uploads' => 'database']);
        $this->actingAs(User::first());

        $this->post('/etudiants', [
            'cne' => 'W2', 'nom' => 'Amrani', 'prenom' => 'Sara', 'email' => 'sara@example.com', 'datenaissance' => '2001-03-04',
            'photo' => UploadedFile::fake()->image('p.png'),
        ])->assertRedirect();

        $etudiant = Etudiant::where('cne', 'W2')->first();
        $this->get(parse_url($etudiant->photo_url, PHP_URL_PATH))->assertOk()->assertHeader('Content-Type', 'image/png');
        $this->get("/etudiants/{$etudiant->id}")->assertSee($etudiant->photo_url, false);

        $this->delete("/etudiants/{$etudiant->id}")->assertRedirect();
        $this->assertDatabaseCount('fichiers', 0);
    }

    public function test_profile_and_user_accounts(): void
    {
        $admin = User::first();
        $this->actingAs($admin);

        $this->get('/profile')->assertOk()->assertSee($admin->email);
        $this->put('/profile', ['name' => 'Chef', 'email' => $admin->email, 'current_password' => 'wrong', 'password' => 'nouveau123', 'password_confirmation' => 'nouveau123'])
            ->assertSessionHasErrors('current_password');
        $this->put('/profile', ['name' => 'Chef', 'email' => $admin->email, 'current_password' => 'password', 'password' => 'nouveau123', 'password_confirmation' => 'nouveau123'])
            ->assertRedirect('/profile');
        $this->assertTrue(Hash::check('nouveau123', $admin->fresh()->password));

        $this->post('/users', ['name' => 'Prof', 'email' => 'prof@example.com', 'password' => 'secret123', 'password_confirmation' => 'secret123'])->assertRedirect('/users');
        $this->get('/users')->assertOk()->assertSee('prof@example.com');
        $this->delete("/users/{$admin->id}")->assertSessionHasErrors('user');
        $this->delete('/users/'.User::where('email', 'prof@example.com')->value('id'))->assertRedirect('/users');
        $this->assertDatabaseMissing('users', ['email' => 'prof@example.com']);
    }

    public function test_same_business_rules_as_the_api(): void
    {
        $this->actingAs(User::first());
        $filiere = Filiere::create(['codefiliere' => 'TINY', 'libelle' => 'Tiny', 'effectif' => 1]);
        [$a, $b] = Etudiant::take(2)->get();

        $this->post('/inscriptions', ['etudiant_id' => $a->id, 'filiere_id' => $filiere->id, 'dateinscription' => '2024-09-01'])->assertSessionHasNoErrors();
        $this->post('/inscriptions', ['etudiant_id' => $b->id, 'filiere_id' => $filiere->id, 'dateinscription' => '2024-09-01'])->assertSessionHasErrors('filiere_id');

        $module = Module::create(['filiere_id' => $filiere->id, 'codemodule' => 'T1', 'libellemodule' => 'Test', 'coef' => 2]);
        $this->post('/efms', ['etudiant_id' => $b->id, 'module_id' => $module->id, 'note' => 12])->assertSessionHasErrors('module_id');
        $this->post('/efms', ['etudiant_id' => $a->id, 'module_id' => $module->id, 'note' => 15])->assertSessionHasNoErrors();

        $this->get("/filieres/{$filiere->id}")->assertSee('15.00')->assertSee('Admis');
    }
}
