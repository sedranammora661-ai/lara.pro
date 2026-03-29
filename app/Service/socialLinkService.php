<?php

namespace App\Service;

use App\Models\User;

class socialLinkService
{
    public function index(User $user)
    {
        $portfolio=$user->portfolio;
        if(!$portfolio){
            return [
                'success'=>true,
                'message'=>'No portfolio found',
                'errors'=>null,
                'data'=>[],
                'status'=>200
            ];
        }
        $socialLinks=$portfolio->socialLinks()->latest()->get();
        return [
            'success'=>true,
            'message'=>'Success',
            'errors'=>null,
            'data'=>$socialLinks,
            'status'=>200
        ];
    }
    public function store(User $user,array $data):array{
        $portfolio=$user->portfolio;
        if(!$portfolio){
            return [
                'success'=>false,
                'message'=>'No portfolio found',
                'errors'=>[
                    'No portfolio for this user'
                ],
                'data'=>[],
                'status'=>404
            ];
        }
        $socialLinks=$portfolio->socialLinks()->create([
            'platform'=>$data['platform'],
            'url'=>$data['url'],
            'is_active'=>$data['is_active']??true,
        ]);
        return [
            'success'=>true,
            'message'=>'Success',
            'errors'=>null,
            'data'=>$socialLinks,
            'status'=>200
        ];
    }
    public function update(User $user,array $data,int $id):array
    {
        $portfolio = $user->portfolio;
        if (!$portfolio) {
            return [
                'success' => false,
                'message' => 'No portfolio found',
                'errors' => [
                    'No portfolio for this user'
                ],
                'data' => [],
                'status' => 404
            ];
        }
        $socialLinks = $portfolio->socialLinks()->find($id);
        if (!$socialLinks) {
            return [
                'success' => false,
                'message' => 'No socialLinks for this user',
                'errors' => [
                    'No socialLinks for this user'
                ],
                'data' => [],
                'status' => 404
            ];
        }
        $socialLinks->update([
            'platform' => $data['platform'],
            'url' => $data['url'],
            'is_active' => $data['is_active'] ?? true,
        ]);
        return [
            'success' => true,
            'message' => 'Social links updated successfully',
            'errors' => null,
            'data' => $socialLinks,
            'status' => 200
        ];
    }
    public function destroy(User $user,int $id):array
    {
        $portfolio=$user->portfolio;
        if (!$portfolio) {
            return [
                'success' => false,
                'message' => 'No portfolio found',
                'errors' => [
                    'No portfolio for this user'
                ],
                'data' => [],
                'status' => 404
            ];
        }
        $socialLinks = $portfolio->socialLinks()->find($id);
        if (!$socialLinks) {
            return [
                'success' => false,
                'message' => 'No socialLinks for this user',
                'errors' => [
                    'No socialLinks for this user'
                ],
                'data' => [],
                'status' => 404
            ];
        }
        $socialLinks->delete();
        return [
            'success' => true,
            'message' => 'Social links deleted successfully',
            'errors' => null,
            'data' => $socialLinks,
            'status' => 200
        ];
    }
}
