<?php

namespace App\Http\Controllers;

use App\Http\Requests\storeSkillsRequest;
use App\Http\Requests\updateSkillsRequest;
use App\Http\Resource\skillsResource;
use App\Models\User;
use App\Service\skillsService;
use App\trait\ApiResponse;
use Illuminate\Http\Request;

class skillsContrller extends Controller
{
    use ApiResponse;

    public function __construct(public skillsService $skillsService)
    {
        $this->skillsService = $skillsService;
    }
    public function index(Request $request){
        $user=$request->user();
        $result=$this->skillsService->index($user);

        $skills=skillsResource::collection($result['data']);
        return $this->successResponse($skills,$result['message'],$result['status']);
    }

    public function store(storeSkillsRequest $request){

        $user=$request->user();
        $data=$request->validated();
        $result=$this->skillsService->store($user,$data);

        if(!$result['success']){
            return $this->errorResponse($result['message'],$result['errors'],$result['status']);
        }
        $skills=new skillsResource($result['data']);
        return $this->successResponse($skills,$result['message'],$result['status']);
    }

    public function update(updateSkillsRequest $request,int $id)
    {
        $user=$request->user();
        $data=$request->validated();
        $result=$this->skillsService->update($user,$data,$id);

        if(!$result['success']){
            return $this->errorResponse($result['message'],$result['errors'],$result['status']);
        }
        $skills=new skillsResource($result['data']);
        return $this->successResponse($skills,$result['message'],$result['status']);
    }

    public function destroy(Request $request,int $id)
    {
       $user=$request->user();
       $result=$this->skillsService->destroy($user,$id);
       if(!$result['success']){
           return $this->errorResponse($result['message'],$result['errors'],$result['status']);
       }
       return $this->successResponse(null,$result['message'],$result['status']);
    }
}
