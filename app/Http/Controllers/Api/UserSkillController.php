<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Models\Employee;
use App\Models\Models\Skill;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserSkillController extends Controller
{
    /** GET /api/user-skills
     *  Tampilkan semua user beserta skill-nya
     */
    public function index(): JsonResponse
    {
        $users = Employee::with([
                    'division:id,name',
                    'role:id,name',
                    'skills:id,name'
                 ])
                 ->select('id','code','name','email','phone',
                          'divisi_id','roles_id','active')
                 ->get();

        return response()->json($users);
    }

    /** POST /api/user-skills
     *  Body: { employee_id: 7, skill_ids: [1,"Frontend","Backend"] }
     */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'employee_id' => 'required|exists:m_employee,id',
            'skill_ids'   => 'array',
            'skill_ids.*' => 'max:100',                // bisa id numerik **atau** nama baru
        ]);

        $user = Employee::findOrFail($data['employee_id']);

        /* simpan dalam transaksi agar rapi */
        DB::transaction(function () use ($user, $data) {
            $ids = collect($data['skill_ids'])->map(function ($item) {
                // numeric? pakai saja
                if (is_numeric($item)) return (int) $item;

                // string baru → buat/ambil id-nya
                $skill = Skill::firstOrCreate(
                    ['name' => trim($item)],
                    ['created_by' => auth()->id()]
                );
                return $skill->id;
            });

            $user->skills()->sync($ids);
        });

        return response()->json([
            'message' => 'Skills saved',
            'user'    => $user->load('skills:id,name')
        ]);
    }
}
