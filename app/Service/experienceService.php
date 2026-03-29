<?php

namespace App\Service;

use App\Models\User;

use App\Support\HtmlSanitizer;
use function Illuminate\Events\queueable;

class experienceService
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
            'success'=>false,
            'message'=>'No portfolio found',
            'errors'=>null,
            'data'=>[],
            'status'=>404
        ];
    }
    $experiences=$portfolio->experiences()->latest()->get();
    return [
        'success'=>true,
        'message'=>'Experiences found',
        'errors'=>null,
        'data'=>$experiences,
        'status'=>200
    ];

}

 public function store(User $user,array $data):array
 {
     $portfolio=$user->portfolio;
     if(!$portfolio){
         return [
             'success'=>false,
             'message'=>'No portfolio found',
             'errors'=>[
                 'No portfolio found',
             ],
             'data'=>null,
             'status'=>404
         ];
     }
     $experiences=$portfolio->experiences()->create([
         'job_title'=>$data['job_title'],
         'company_name'=>$data['company_name'],
         'description'=>$this->htmlSanitizer->sanitize($data['description']),
         'start_date'=>$data['start_date']??null,
         'end_date'=>$data['end_date']??null,

         'is_current'=>$data['is_current']??false,
         'is_active'=>$data['is_active']??true,

     ]);
     return [
         'success'=>true,
         'message'=>'Experiences created',
         'errors'=>null,
         'data'=>$experiences,
         'status'=>200
     ];
 }
 public function update(User $user,array $data,int $id):array{
    $portfolio=$user->portfolio;

    if(!$portfolio){
        return [
            'success'=>false,
            'message'=>'No portfolio found',
            'errors'=>null,
            'data'=>null,
            'status'=>404
        ];
    }
    $experiences=$portfolio->experiences()->find($id);
    if(!$experiences){
        return [
            'success'=>false,
            'message'=>'No experiences found',
            'errors'=>[
                'No experiences found',
            ],
            'data'=>null,
            'status'=>404

        ];
    }
    $experiences->update([
        'job_title'=>$data['job_title'],
        'company_name'=>$data['company_name'],
        'description'=>$this->htmlSanitizer->sanitize($data['description']),
        'start_date'=>$data['start_date']??null,
        'end_date'=>$data['end_date']??null,
        'is_active'=>$data['is_active']??true,
        'is_current'=>$data['is_current']??false,
    ]);
    return [
        'success'=>true,
        'message'=>'Experiences updated',
        'errors'=>null,
        'data'=>$experiences,
        'status'=>200
    ];
 }

 public function destroy(User $user,int $id):array
 {
     $portfolio=$user->portfolio;
     if(!$portfolio){
         return [
             'success'=>false,
             'message'=>'No portfolio found',
             'errors'=>[
                 'No portfolio found',
             ],
             'data'=>null,
             'status'=>404

         ];
     }
     $experiences=$portfolio->experiences()->find($id);
     if(!$experiences) {
         return [
             'success' => false,
             'message' => 'No experiences found',
             'errors' => [
                 'No experiences found',
             ],
             'data' => null,
             'status' => 404
         ];

     }
         $experiences->delete();
         return [
             'success' => true,
             'message' => 'Experiences deleted',
             'errors' => null,
             'data' => [],
             'status' => 200
         ];

 }
}

