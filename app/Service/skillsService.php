<?php
namespace App\Service;

use App\Models\portfolio;
use App\Models\skills;
use App\Models\User;
use Illuminate\Support\Str;

class skillsService
{
    public function index(User $user):array
    {
        $portfolio = $user->portfolio;

        if (!$portfolio) {
            return [
                'success' => true,
                'message' => 'No porfolios found',
                'errors' => null,
                'data' => [],
                'status' => 200
            ];
        }
        $skills = $portfolio->skills()->latest()->get();

        return [
            'success' => true,
            'message' => 'skills fetched successfully',
            'errors' => null,
            'data' => $skills,
            'status' => 201
        ];
    }

    public function store(User $user,array $data):array
    {
        $portfolio = $user->portfolio;
        if (!$portfolio) {
            return [
                'success' => false,
                'message' => 'No portfolio found',
                'errors' => null,
                'data' => [],
                'status' => 404
            ];
        }
        $skills= $portfolio->skills()->create([
                'name' => $data['name'],
                'level' => $data['level']??null,
                'is_active' => $data['is_active']??true,
            ]);
        return [
            'success' => true,
            'message' => 'skills created successfully',
            'errors' => null,
            'data' => $skills,
            'status' => 201
        ];

    }

    public function update(User $user,array $data,int $id):array
    {
        $portfolio = $user->portfolio;

        if (!$portfolio) {
            return [
                'success' => false,
                'message' => 'No porfolios found',
                'errors' => null,
                'data' => [],
                'status' => 404

            ];
        }
            $skill = $portfolio->skills()->find($id);

            if (!$skill) {
                return [
                    'success' => true,
                    'message' => 'no skills found',
                    'errors' => null,
                    'data' => [],
                    'status' => 200
                ];
            }
            $skill->update([
                'name' => $data['name'],
                'level' => $data['level']??null,
                'is_active' => $data['is_active']??$skill->is_active,

            ]);

        return [
            'success' => true,
            'message' => 'skill update successfully',
            'errors' => null,
            'data' => $skill,
            'status' => 200
        ];
    }
    public function destroy(User $user,int $id):array
    {
        $portfolio = $user->portfolio;
        if (!$portfolio) {
            return [
                'success' => false,
                'message' => 'No porfolios found',
                'errors' => null,
                'data' => [],
                'status' => 404
            ];
        }
        $skills=$portfolio->skills()->find($id);
        if (!$skills) {
            return [
                'success' => true,
                'message' => 'no skills found',
                'errors' => null,
                'data' => [],
                'status' => 200
            ];
        }
        $skills->delete();
        return [
            'success' => true,
            'message' => 'skills deleted successfully',
            'errors' => null,
            'data' => null,
            'status' => 200
        ];
    }
}
