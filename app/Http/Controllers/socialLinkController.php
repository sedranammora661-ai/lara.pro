<?php

namespace App\Http\Controllers;

use App\Http\Requests\storeSocialLinkRequest;
use App\Http\Requests\updateSocialLinkRequest;
use App\Http\Resource\socialLinkResource;
use App\Service\socialLinkService;
use App\trait\ApiResponse;
use Illuminate\Http\Request;

class socialLinkController extends Controller
{
    use ApiResponse;

    public function __construct(public socialLinkService $socialLinkService)
    {
        $this->socialLinkService = $socialLinkService;
    }

    public function index(Request $request){

        $user = $request->user();
        $result = $this->socialLinkService->index($user);
        $socialLinks = socialLinkResource::collection($result['data']);
        return $this->successResponse($socialLinks,$result['message'],$result['status']);
    }

    public function store(storeSocialLinkRequest $request){

        $user = $request->user();
        $data=$request->validated();
        $result = $this->socialLinkService->store($user,$data);
        if(!$result['success']){
            return $this->errorResponse($result['message'],$result['status']);
        }
        $socialLinks = new socialLinkResource($result['data']);

        return $this->successResponse($socialLinks,$result['message'],$result['status']);
        }

        public function update(updateSocialLinkRequest $request,int $id)
        {
            $user = $request->user();
            $data=$request->validated();
            $result = $this->socialLinkService->update($user,$data,$id);
            if(!$result['success']){
                return $this->errorResponse($result['message'],$result['errors'],$result['status']);
            }
            $socialLinks = new socialLinkResource($result['data']);
            return $this->successResponse($socialLinks,$result['message'],$result['status']);
        }


        public function destroy(Request $request,int $id){

        $user = $request->user();
        $result = $this->socialLinkService->destroy($user,$id);
        if(!$result['success']){
            return $this->errorResponse($result['message'],$result['errors'],$result['status']);
        }
        return $this->successResponse(null,$result['message'],$result['status']);
        }
}
