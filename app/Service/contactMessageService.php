<?php

namespace App\Service;

use App\Models\User;

class contactMessageService
{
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
        $contactMessages=$portfolio->contactMessages()->latest()->get();
        return [
            'success'=>true,
            'message'=>'ContactMessages found successfully',
            'errors'=>null,
            'data'=>$contactMessages,
            'status'=>200
        ];
    }

    public function update(User $user,int $id,array $data):array
    {
        $portfolio = $user->portfolio;
        if (!$portfolio) {
            return [
                'success' => false,
                'message' => 'No portfolio found for this user',
                'errors' => ['No portfolio found for this user'],
                'data' => null,
                'status' => 404
            ];
        }
        $contactMessage=$portfolio->contactMessages()->find($id);
        if (!$contactMessage) {
            return [
                'success' => false,
                'message' => 'Contact message not found',
                'errors' => ['Contact message not found'],
                'data' => null,
                'status' => 404
            ];
        }
        $contactMessage->update([
            'name'=>$data['name'],
            'email'=>$data['email'],
            'subject'=>$data['subject'],
            'message'=>$data['message'],
            'is_read'=>$data['is_read']??$contactMessage->is_read,
        ]);
        return [
            'success' => true,
            'message' => 'Contact message updated successfully',
            'errors' => null,
            'data' => $contactMessage,
            'status' => 200

        ];
    }
    public function destroy(User $user,int $id):array
    {
     $portfolio=$user->portfolio;
     if (!$portfolio) {
         return [
             'success' => false,
             'message' => 'No portfolio found for this user',
             'errors' => ['No portfolio found for this user'],
             'data' => null,
             'status' => 404
         ];
     }
         $contactMessage=$portfolio->contactMessages()->find($id);
         if (!$contactMessage) {
             return [
                 'success' => false,
                 'message' => 'Contact message not found',
                 'errors' => ['Contact message not found'],
                 'data' => null,
                 'status' => 404
             ];
     }
         $contactMessage->delete();
         return [
             'success' => true,
             'message' => 'Contact message deleted successfully',
             'errors' => null,
             'data' => null,
             'status' => 200
         ];
    }
}
