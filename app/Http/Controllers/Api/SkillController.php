<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\SkillRequest;
use App\Http\Requests\SkillIndexRequest;
use App\Models\Models\Skill;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\JsonResource;


class SkillController extends Controller
{
    
    /** GET /api/skills */
    public function index(SkillIndexRequest $request): JsonResource
    {
        $q = Skill::query();

        if ($search = $request->query('q')) {
            $q->where('name', 'like', "%{$search}%");
        }

        $per = $request->integer('per_page', 10);

        return JsonResource::collection(
            $q->latest()->paginate($per)
        );
    }

    /** POST /api/skills */
    public function store(SkillRequest $request): JsonResponse
    {
        $skill = Skill::create([
            'name'        => $request->name,
            'description' => $request->description,
            'created_by'  => $request->user()->id ?? null,
        ]);

        return response()->json($skill, 201);
    }

    /** GET /api/skills/{skill} */
    public function show(Skill $skill): JsonResource
    {
        return new JsonResource($skill);
    }

    /** PUT /api/skills/{skill} */
    public function update(SkillRequest $request, Skill $skill): JsonResponse
    {
        $skill->update($request->only('name', 'description'));
        return response()->json($skill);
    }

    /** DELETE /api/skills/{skill} */
    public function destroy(Skill $skill): JsonResponse
    {
        $skill->delete();
        return response()->json(['message' => 'Skill deleted']);
    }
}
