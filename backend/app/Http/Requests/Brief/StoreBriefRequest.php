<?php

namespace App\Http\Requests\Brief;

use App\Enums\CompetenceLevel;
use App\Enums\WorkMode;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Création manuelle d'un brief (origin = human).
 *
 * L'API reçoit les champs en camelCase (userStories, criteresPerformance…) ;
 * toModelAttributes() les convertit vers les colonnes de la table briefs.
 */
class StoreBriefRequest extends FormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:200'],
            'context' => ['required', 'string'],
            'userStories' => ['required', 'array', 'min:1'],
            'userStories.*' => ['required', 'string'],
            'modalites' => ['required', 'array:mode,dureeJours'],
            'modalites.mode' => ['required', Rule::enum(WorkMode::class)],
            'modalites.dureeJours' => ['required', 'integer', 'min:1', 'max:100'],
            'livrables' => ['required', 'array', 'min:1'],
            'livrables.*' => ['required', 'string'],
            'criteresPerformance' => ['required', 'array', 'min:1'],
            'criteresPerformance.*' => ['required', 'string'],
            'modalitesEvaluation' => ['required', 'string'],
            'competences' => ['required', 'array', 'min:1'],
            'competences.*' => ['required', 'array:code,niveau'],
            'competences.*.code' => ['required', 'string', 'distinct', 'exists:competences,code'],
            'competences.*.niveau' => ['required', Rule::enum(CompetenceLevel::class)],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'title' => 'titre',
            'context' => 'contexte',
            'userStories' => 'user stories',
            'userStories.*' => 'user story',
            'modalites' => 'modalités',
            'modalites.mode' => 'mode de travail',
            'modalites.dureeJours' => 'durée (jours)',
            'livrables' => 'livrables',
            'livrables.*' => 'livrable',
            'criteresPerformance' => 'critères de performance',
            'criteresPerformance.*' => 'critère de performance',
            'modalitesEvaluation' => 'modalités d\'évaluation',
            'competences' => 'compétences',
            'competences.*' => 'compétence',
            'competences.*.code' => 'code de compétence',
            'competences.*.niveau' => 'niveau de compétence',
        ];
    }

    /**
     * Données validées, au format des colonnes du modèle Brief.
     *
     * @return array<string, mixed>
     */
    public function toModelAttributes(): array
    {
        return [
            'title' => $this->validated('title'),
            'context' => $this->validated('context'),
            'user_stories' => $this->validated('userStories'),
            'modalites' => [
                'mode' => $this->validated('modalites.mode'),
                'dureeJours' => (int) $this->validated('modalites.dureeJours'),
            ],
            'livrables' => $this->validated('livrables'),
            'criteres_performance' => $this->validated('criteresPerformance'),
            'modalites_evaluation' => $this->validated('modalitesEvaluation'),
            'competences' => $this->validated('competences'),
        ];
    }
}
