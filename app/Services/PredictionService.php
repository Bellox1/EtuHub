<?php

namespace App\Services;

use App\Models\Note;
use App\Models\User;
use Illuminate\Support\Collection;

class PredictionService
{
    /**
     * Analyse la performance d'un étudiant et génère des prédictions.
     */
    public function analyze(User $user): array
    {
        $notes = Note::where('user_id', '=', $user->id)->with('matiere')->get();
        
        if ($notes->isEmpty()) {
            return $this->getEmptyData();
        }

        $subjectPerformance = $notes->groupBy('matiere_id')->map(function ($subjectNotes) {
            $average = $subjectNotes->avg('valeur');
            $count = $subjectNotes->count();
            
            // Calcul de la tendance (compare la dernière note à la moyenne précédente)
            $trend = 0;
            if ($count > 1) {
                $lastNote = $subjectNotes->sortByDesc('created_at')->first()->valeur;
                $prevAverage = $subjectNotes->sortByDesc('created_at')->skip(1)->avg('valeur');
                $trend = $lastNote - $prevAverage;
            }

            // Prédiction : moyenne actuelle + 20% de la tendance positive ou 10% de la tendance négative
            $prediction = $average + ($trend > 0 ? $trend * 0.2 : $trend * 0.1);
            $prediction = max(0, min(20, $prediction));

            return [
                'matiere' => $subjectNotes->first()->matiere->nom,
                'current_average' => $average,
                'predicted_average' => $prediction,
                'trend' => $trend,
                'mastery' => ($average / 20) * 100,
                'status' => $this->getStatus($average),
            ];
        });

        $globalAverage = $subjectPerformance->avg('current_average');
        $globalPredicted = $subjectPerformance->avg('predicted_average');

        return [
            'global_average' => $globalAverage,
            'global_predicted' => $globalPredicted,
            'subjects' => $subjectPerformance,
            'alerts' => $this->generateAlerts($subjectPerformance),
            'mastery_index' => ($globalAverage / 20) * 100,
        ];
    }

    private function getStatus(float $average): string
    {
        if ($average >= 14) return 'excellent';
        if ($average >= 12) return 'good';
        if ($average >= 10) return 'average';
        return 'warning';
    }

    private function generateAlerts(Collection $subjectPerformance): array
    {
        $alerts = [];
        foreach ($subjectPerformance as $data) {
            $data = (object) $data;
            if ($data->current_average < 10) {
                $alerts[] = [
                    'type' => 'danger',
                    'message' => "Performance critique en {$data->matiere} (" . number_format($data->current_average, 2) . ")",
                    'recommendation' => "Révision intensive requise."
                ];
            } elseif ($data->trend < -1) {
                $alerts[] = [
                    'type' => 'warning',
                    'message' => "Baisse de régime en {$data->matiere}",
                    'recommendation' => "Rechercher la cause du décrochage."
                ];
            }
        }
        return $alerts;
    }

    private function getEmptyData(): array
    {
        return [
            'global_average' => 0,
            'global_predicted' => 0,
            'subjects' => collect(),
            'alerts' => [],
            'mastery_index' => 0,
        ];
    }
}
