<?php
namespace App\Service;

use App\Models\contactMessage;
use App\Models\portfolio;
class publicContactMessageService{

    public function store(string $slug,array $data):array{

        $portfolio=portfolio::query()->where('slug',$slug)->where('is_published',true)->first();
        if(!$portfolio){
            return [
                'success'=>false,
                'message'=>'Portfolio not found',
                'errors'=>[
                    'portfolio'=>'Portfolio not found'
                        ],
            'data'=>[],
            'status'=>404
            ];
        }
        $contactMessage=$portfolio->contactMessages()->create([
            'name'=>$data['name'],
            'email'=>$data['email'],
            'subject'=>$data['subject']?? null,
            'message'=>$data['message'],
            'is_read'=>false,
            'status'=>201
        ]);
        return [
            'success'=>true,
            'message'=>'Message sent',
            'errors'=>null,
            'data'=>$contactMessage,
            'status'=>201
        ];
    }
}
