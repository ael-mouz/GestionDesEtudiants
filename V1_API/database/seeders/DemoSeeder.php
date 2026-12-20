<?php

namespace Database\Seeders;

use App\Models\Efm;
use App\Models\Etudiant;
use App\Models\Filiere;
use App\Models\Inscription;
use App\Models\Module;
use Illuminate\Database\Seeder;

/**
 * Demo data (from the original PFE data set). Identical in both apps
 * and safe to run more than once.
 */
class DemoSeeder extends Seeder
{
    private const FILIERES = [
        'DDOFS' => ['Developpement digital option full stack', 30, [
            ['M101', 'Front-end', 3], ['M102', 'FrameWork Laravel', 4], ['M103', 'Spring', 3], ['M104', 'Bases de donnees', 2],
        ]],
        'DDOAM' => ['Developpement digital option application mobile', 25, [
            ['M201', 'Android', 4], ['M202', 'Swift', 3], ['M203', 'Flutter', 3],
        ]],
        'ID' => ['Infrastructure Digital', 34, [
            ['M301', 'Reseaux', 4], ['M302', 'Administration Linux', 3], ['M303', 'Cloud', 3],
        ]],
        'VR' => ['Virtual Reality', 20, [
            ['M401', 'Modelisation 3D', 3], ['M402', 'Unity', 4],
        ]],
        'GE' => ['Gestion Entreprise', 34, [
            ['M501', 'Comptabilite', 3], ['M502', 'Marketing', 2], ['M503', 'Droit des affaires', 2],
        ]],
    ];

    private const ETUDIANTS = [
        ['R130245871', 'Allaoui', 'Sarah', 'Casa', '2000-12-22', 'DDOFS'],
        ['R130245872', 'Fadili', 'Ahmed', 'Casa', '2000-10-16', 'DDOFS'],
        ['R130245873', 'Hamdaoui', 'Kamal', 'Casa', '1999-12-05', 'VR'],
        ['R130245874', 'Fahmaoui', 'Said', 'Casa', '1998-06-22', 'GE'],
        ['R130245875', 'Kandour', 'Rachid', 'Rabat', '1997-02-03', 'ID'],
        ['R130245876', 'Farid', 'Dalila', 'Rabat', '2000-12-22', 'DDOAM'],
        ['R130245877', 'Hamdoun', 'Saad', 'Fes', '1999-11-22', 'DDOFS'],
        ['R130245878', 'Fadili', 'Soukaina', 'Fes', '1998-01-22', 'VR'],
        ['R130245879', 'Bennani', 'Yassine', 'Tanger', '2001-04-09', 'DDOAM'],
        ['R130245880', 'El Amrani', 'Imane', 'Marrakech', '2001-08-30', 'ID'],
    ];

    public function run(): void
    {
        mt_srand(2023);

        $filieres = [];
        foreach (self::FILIERES as $code => [$libelle, $effectif, $modules]) {
            $filiere = Filiere::updateOrCreate(['codefiliere' => $code], ['libelle' => $libelle, 'effectif' => $effectif]);
            foreach ($modules as [$codemodule, $libellemodule, $coef]) {
                Module::updateOrCreate(
                    ['filiere_id' => $filiere->id, 'codemodule' => $codemodule],
                    ['libellemodule' => $libellemodule, 'coef' => $coef],
                );
            }
            $filieres[$code] = $filiere;
        }

        foreach (self::ETUDIANTS as $i => [$cne, $nom, $prenom, $ville, $datenaissance, $code]) {
            $etudiant = Etudiant::updateOrCreate(['cne' => $cne], [
                'nom' => $nom,
                'prenom' => $prenom,
                'email' => strtolower(str_replace(' ', '', "{$prenom}.{$nom}")).'@example.com',
                'ville' => $ville,
                'datenaissance' => $datenaissance,
            ]);

            $filiere = $filieres[$code];
            Inscription::updateOrCreate(
                ['etudiant_id' => $etudiant->id, 'filiere_id' => $filiere->id],
                ['dateinscription' => sprintf('2023-09-%02d', 4 + $i)],
            );

            $modules = $filiere->modules()->get();
            foreach ($modules as $index => $module) {
                // Every second student is still missing the last EFM.
                if ($i % 2 === 1 && $index === $modules->count() - 1) {
                    continue;
                }
                Efm::updateOrCreate(
                    ['etudiant_id' => $etudiant->id, 'module_id' => $module->id],
                    ['note' => mt_rand(600, 1950) / 100],
                );
            }
        }
    }
}
