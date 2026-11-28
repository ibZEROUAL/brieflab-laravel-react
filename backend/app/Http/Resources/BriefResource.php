<?php

namespace App\Http\Resources;

use App\Models\Brief;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Brief
 */
class BriefResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'context' => $this->context,
            'userStories' => $this->user_stories,
            'modalites' => $this->modalites,
            'livrables' => $this->livrables,
            'criteresPerformance' => $this->criteres_performance,
            'modalitesEvaluation' => $this->modalites_evaluation,
            'competences' => $this->competences,
            'status' => $this->status,
            'origin' => $this->origin,
            'sources' => $this->sources,
            'createdBy' => UserResource::make($this->whenLoaded('creator')),
            'createdAt' => $this->created_at,
            'updatedAt' => $this->updated_at,
        ];
    }
}
