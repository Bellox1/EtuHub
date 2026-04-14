<?php

namespace App\Imports;

use App\Models\User;
use App\Models\Classe;
use App\Models\Groupe;
use App\Models\Matiere;
use App\Models\Note;
use App\Models\ImportSession;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Facades\Hash;

class AcademicResultsImport implements ToCollection, WithHeadingRow
{
    protected $etablissementId;
    protected $sessionName;

    public function __construct($etablissementId, $sessionName)
    {
        $this->etablissementId = $etablissementId;
        $this->sessionName = $sessionName;
    }

    public function collection(Collection $rows)
    {
        $session = ImportSession::create([
            'nom' => $this->sessionName,
            'etablissement_id' => $this->etablissementId,
        ]);

        foreach ($rows as $row) {
            $row = $row->toArray();
            // 1. Gérer la Classe
            $classe = Classe::firstOrCreate([
                'nom' => $row['classe'],
                'etablissement_id' => $this->etablissementId,
            ]);

            // Créer le canal de classe si inexistant
            \App\Models\ChatChannel::firstOrCreate([
                'type' => 'classe',
                'classe_id' => $classe->id,
                'etablissement_id' => $this->etablissementId,
            ], ['name' => $classe->nom]);

            // 2. Gérer le Groupe
            $groupe = null;
            if (isset($row['groupe']) && $row['groupe']) {
                $groupe = Groupe::firstOrCreate([
                    'nom' => $row['groupe'],
                    'classe_id' => $classe->id,
                ]);

                // Créer le canal de groupe si inexistant
                \App\Models\ChatChannel::firstOrCreate([
                    'type' => 'groupe',
                    'groupe_id' => $groupe->id,
                    'etablissement_id' => $this->etablissementId,
                ], ['name' => $groupe->nom]);
            }

            // 3. Gérer l'Étudiant
            $user = User::updateOrCreate(
                ['identifiant' => $row['identifiant']],
                [
                    'name' => $row['nom_complet'],
                    'email' => $row['email'],
                    'etablissement_id' => $this->etablissementId,
                    'classe_id' => $classe->id,
                    'groupe_id' => $groupe ? $groupe->id : null,
                    'role' => 'student',
                ]
            );

            // 4. Gérer la Matière
            $matiere = Matiere::firstOrCreate(
                ['code' => $row['code_matiere']],
                ['nom' => $row['nom_matiere']]
            );

            // 5. Créer la Note
            Note::create([
                'user_id' => $user->id,
                'matiere_id' => $matiere->id,
                'import_session_id' => $session->id,
                'valeur' => $row['note'],
                'moyenne_classe' => $row['moyenne_classe'] ?? null,
                'statut' => $row['statut'] ?? 'validated',
                'is_new' => true,
            ]);
        }
    }
}
