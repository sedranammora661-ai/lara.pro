<?php

namespace App\Service;

use App\Models\User;
use App\Support\HtmlSanitizer;

class servicesService
{

    public function __construct(private HtmlSanitizer $htmlSanitizer)
    {
        $this->htmlSanitizer = $htmlSanitizer;
    }
    public function index(User $user):array
    {
        $portfolio=$user->portfolio;

        if(!$portfolio){
            return [
                'success'=>true,
                'message'=>'No portfolio found for this user',
                'errors'=>null,
                'data'=>[],
                'status'=>200
            ];
        }

        $services=$portfolio->services()->latest()->get();

        return [
            'success'=>true,
            'message'=>'Success fetched Services',
            'errors'=>null,
            'data'=>$services,
            'status'=>200
        ];
    }

    public function store(User $user,array $data):array
    {
        $portfolio=$user->portfolio;

        if(!$portfolio) {
            return [
                'success' => false,
                'message' => 'No portfolio found',
                'errors' =>
                    [
                        'No Portfolio Found for this user',
                    ],
                'data' => null,
                'status' => 404,
            ];
        }
            $services=$portfolio->services()->create([
                'title'=>$data['title'],
                'description'=>$this->htmlSanitizer->sanitize($data['description']),
                'is_active'=>$data['is_active']??true,
            ]);

        return [
            'success' => true,
            'message' => 'Success created Service',
            'errors'=>null,
            'data' => $services,
            'status' => 201,
        ];

    }

    public function update(User $user,array $data,int $id):array
    {
        $portfolio=$user->portfolio;

        if(!$portfolio){
            return [
                'success' => false,
                'message' => 'No portfolio found for this user',
                'errors' =>
                [
                    'No Portfolio Found for this user',
                ],
                'data' => null,
                'status' => 404,
            ];
        }

        $services=$portfolio->services()->find($id);
        if(!$services){
            return [
                'success' => false,
                'message' => 'No services found for this user',
                'errors' =>
                [
                    'No Services Found for this user',
                ],
                'data' => null,
                'status' => 404,
            ];
        }
        $services->update([
            'title'=>$data['title'],
            'description'=>$this->htmlSanitizer->sanitize($data['description']),
            'is_active'=>$data['is_active']??$services->is_active,
        ]);

        return [
            'success' => true,
            'message' => 'Success updated Service',
            'errors'=>null,
            'data' => $services,
            'status' => 200,
        ];
    }

    public function destroy(User $user,int $id):array{
        $portfolio=$user->portfolio;

        if(!$portfolio){
            return [
                'success' => false,
                'message' => 'No portfolio found for this user',
                'errors' =>
                [
                    'No Portfolio Found for this user',
                ],
                'data' => null,
                'status' => 404,
            ];
        }
        $services=$portfolio->services()->find($id);
        if(!$services){
            return [
                'success' => false,
                'message' => 'No services found for this user',
                'errors' =>
                [
                    'No Services Found for this user',
                ],
                'data' => null,
                'status' => 404,
            ];
        }
        $services->delete();
        return [
            'success' => true,
            'message' => ' Service deleted successfully',
            'errors'=>null,
            'data' => null,
            'status' => 200,
        ];
    }
}
