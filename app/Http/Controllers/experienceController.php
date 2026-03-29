<?php

namespace App\Http\Controllers;

use App\Http\Requests\storeExperienceRequest;
use App\Http\Requests\updateExperienceRequest;
use App\Http\Requests\updateServicesRequest;
use App\Http\Resource\experienceResource;
use App\Service\ExperienceService;
use App\trait\ApiResponse;
use Illuminate\Http\Request;

class experienceController extends Controller
{
    use ApiResponse;

    public function __construct(public experienceService $experienceService)
    {
      $this->experienceService = $experienceService;
    }
   public function index(Request $request)
   {
      $user = $request->user();
      $result=$this->experienceService->index($user);

      $experience=experienceResource::collection($result['data']);
      return $this->successResponse($experience,$result['message'],$result['status']);
   }

   public function store(storeExperienceRequest $request)
   {
       $user = $request->user();
       $data=$request->validated();

       $result=$this->experienceService->store($user,$data);
       if(!$result['success']){
           return $this->errorResponse($result['message'],$result['errors'],$result['status']);
       }
       $experience=new experienceResource($result['data']);
       return $this->successResponse($experience,$result['message'],$result['status']);
   }

   public function update(updateExperienceRequest $request,int $id)
   {
     $user = $request->user();
     $data=$request->validated();

     $result=$this->experienceService->update($user,$data,$id);
     if(!$result['success']){
         return $this->errorResponse($result['message'],$result['status']);
     }
     $experience=new experienceResource($result['data']);
     return $this->successResponse($experience,$result['message'],$result['status']);

   }

   public function destroy(Request $request,int $id)
   {
      $user = $request->user();
      $result=$this->experienceService->destroy($user,$id);
      if(!$result['success']){
          return $this->errorResponse($result['message'],$result['errors'],$result['status']);
      }
      return $this->successResponse(null,$result['message'],$result['status']);
   }

}
