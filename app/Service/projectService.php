<?php

namespace App\Service;

use App\Models\User;
use App\Support\HtmlSanitizer;
use Illuminate\Support\Str;

class projectService
{
    public function __construct(private HtmlSanitizer $htmlSanitizer)
    {
        $this->htmlSanitizer = $htmlSanitizer;
    }
    public function index(User $user): array
    {
        $portfolio = $user->portfolio();


        if (!$portfolio) {
            return [
                'success' => true,
                'message' => 'No portfolio found',
                'error' => null,
                'data' => [],
                'status' => 200
            ];
        }

        $projects = $portfolio->projects()->latest()->get();

        return [
            'success' => true,
            'message' => 'Projects found',
            'error' => null,
            'data' => $projects,
            'status' => 200

        ];
    }

    public function store(User $user, array $data): array
    {
        $portfolio = $user->portfolio;

        if (!$portfolio) {
            $portfolio = $user->portfolio()->create([
                'title' => $user->name . ' Portfolio',
                'slug' => Str::slug($user->name . '-' . $user->id),
                'job_title' => null,
                'bio' => null,
                'phone' => null,
                'linkedin' => null,
                'website' => null,
                'github' => null,
                'location' => null,
                'is_published' => false,
            ]);
        }

        $project = $portfolio->projects()->create([

            'title' => $data['title'],
            'slug' => Str::slug($data['title'] . '-' . Str::random(5)),
            'description' =>  $this->htmlSanitizer->sanitize($data['description']),
            'project_url' => $data['project_url'] ?? null,
            'image' => $data['image'] ?? null,
            'is_active' => $data['is_active'] ?? true,
        ]);

        return [
            'success' => true,
            'message' => 'Project created successfully.',
            'errors' => null,
            'data' => $project,
            'status' => 201,
        ];
    }

    public function update(User $user, int $id, array $data): array
    {
        $portfolio = $user->portfolio;

        if (!$portfolio) {
            return [
                'success' => false,
                'message' => 'Portfolio not found.',
                'errors' => [
                    'portfolio' => ['No portfolio found for this user.'],
                ],
                'data' => null,
                'status' => 404,
            ];
        }

        $project = $portfolio->projects()->find($id);

        if (!$project) {
            return [
                'success' => false,
                'message' => 'Project not found.',
                'errors' => [
                    'project' => ['The requested project does not exist.'],
                ],
                'data' => null,
                'status' => 404,
            ];
        }

        $project->update([
            'title' => $data['title'],
            'description' => $this->htmlSanitizer->sanitize($data['description']),
            'project_url' => $data['project_url'] ?? null,
            'image' => $data['image'] ?? null,
            'is_active' => $data['is_active'] ?? $project->is_active,
        ]);

        return [
            'success' => true,
            'message' => 'Project updated successfully.',
            'errors' => null,
            'data' => $project,
            'status' => 200,
        ];
    }
    public function destroy(User $user, int $id): array
    {
        $portfolio = $user->portfolio;

        if (!$portfolio) {
            return [
                'success' => false,
                'message' => 'Portfolio not found.',
                'errors' => [
                    'portfolio' => ['No portfolio found for this user.'],
                ],
                'data' => null,
                'status' => 404,
            ];
        }

        $project = $portfolio->projects()->find($id);

        if (!$project) {
            return [
                'success' => false,
                'message' => 'Project not found.',
                'errors' => [
                    'project' => ['The requested project does not exist.'],
                ],
                'data' => null,
                'status' => 404,
            ];
        }

        $project->delete();

        return [
            'success' => true,
            'message' => 'Project deleted successfully.',
            'errors' => null,
            'data' => null,
            'status' => 200,
        ];
    }

}
