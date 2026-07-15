<?php

namespace Database\Seeders;

use App\Models\Absence;
use App\Models\Department;
use App\Models\Parametre;
use App\Models\Pointage;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Parametre::create([
            'heure_debut_travail' => '08:00:00',
            'heure_fin_travail' => '17:00:00',
            'tolerance_retard_minutes' => 10,
            'nom_entreprise' => 'SHINYGOLD-CI',
        ]);

        $admin = User::create([
            'matricule' => 'ADM-0001',
            'name' => 'Koné Mamadou',
            'email' => 'admin@shinygold-ci.com',
            'password' => 'password',
            'role' => 'admin',
            'telephone' => '0102030405',
        ]);

        $rh = User::create([
            'matricule' => 'ADM-0002',
            'name' => 'Penea Gina',
            'email' => 'rh@shinygold-ci.com',
            'password' => 'password',
            'role' => 'admin',
            'telephone' => '0102030406',
        ]);

        $managerHebergement = User::create([
            'matricule' => 'MAN-0001',
            'name' => 'Mike Accaoui',
            'email' => 'manager.hebergement@shinygold-ci.com',
            'password' => 'password',
            'role' => 'manager',
            'telephone' => '0102030407',
        ]);

        $managerFinance = User::create([
            'matricule' => 'MAN-0002',
            'name' => 'Koné Mohamed',
            'email' => 'manager.finance@shinygold-ci.com',
            'password' => 'password',
            'role' => 'manager',
            'telephone' => '0102030408',
        ]);

        $hebergement = Department::create(['nom' => 'Hébergement', 'responsable_id' => $managerHebergement->id]);
        $finance = Department::create(['nom' => 'Finance', 'responsable_id' => $managerFinance->id]);

        $managerHebergement->update(['department_id' => $hebergement->id]);
        $managerFinance->update(['department_id' => $finance->id]);

        $employes = [
            ['matricule' => 'EMP-0001', 'name' => 'Awa Traoré', 'email' => 'awa.traore@shinygold-ci.com', 'department_id' => $hebergement->id],
            ['matricule' => 'EMP-0002', 'name' => 'Yao Kouadio', 'email' => 'yao.kouadio@shinygold-ci.com', 'department_id' => $hebergement->id],
            ['matricule' => 'EMP-0003', 'name' => 'Fatou Diabaté', 'email' => 'fatou.diabate@shinygold-ci.com', 'department_id' => $finance->id],
            ['matricule' => 'EMP-0004', 'name' => 'Ibrahim Ouattara', 'email' => 'ibrahim.ouattara@shinygold-ci.com', 'department_id' => $finance->id],
        ];

        $employesCrees = [];
        foreach ($employes as $employe) {
            $employesCrees[] = User::create([
                ...$employe,
                'password' => 'password',
                'role' => 'employe',
                'telephone' => '01000000'.random_int(10, 99),
            ]);
        }

        // Historique de pointage sur les 10 derniers jours ouvrés pour peupler le dashboard et les rapports.
        for ($jour = 10; $jour >= 1; $jour--) {
            $date = Carbon::today()->subDays($jour);

            if ($date->isWeekend()) {
                continue;
            }

            foreach ($employesCrees as $employe) {
                $rand = random_int(1, 100);

                if ($rand <= 10) {
                    Pointage::create([
                        'user_id' => $employe->id,
                        'date' => $date->toDateString(),
                        'statut' => 'absent',
                    ]);

                    continue;
                }

                $enRetard = $rand <= 30;
                $heureArrivee = $enRetard
                    ? '08:'.random_int(11, 40).':00'
                    : '07:'.random_int(45, 59).':00';

                Pointage::create([
                    'user_id' => $employe->id,
                    'date' => $date->toDateString(),
                    'heure_arrivee' => $heureArrivee,
                    'heure_depart' => '17:'.random_int(0, 30).':00',
                    'statut' => $enRetard ? 'retard' : 'present',
                    'retard_minutes' => $enRetard ? random_int(1, 30) : 0,
                ]);
            }
        }

        Absence::create([
            'user_id' => $employesCrees[0]->id,
            'type' => 'conge',
            'date_debut' => Carbon::today()->addDays(3)->toDateString(),
            'date_fin' => Carbon::today()->addDays(7)->toDateString(),
            'motif' => 'Congés annuels',
            'statut' => 'en_attente',
        ]);
    }
}
