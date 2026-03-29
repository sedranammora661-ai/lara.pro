<?php

namespace App\Http\Controllers;

use App\Http\Requests\updateContactMessageRequest;
use App\Http\Resource\contactMessageResource;
use App\Service\contactMessageService;
use App\trait\ApiResponse;
use Illuminate\Http\Request;

class contactMessageController extends Controller
{
    use ApiResponse;

    public function __construct(public contactMessageService $contactMessageService)
    {
        $this->contactMessageService = $contactMessageService;
    }
    public function index(Request $request){

        $user = $request->user();
        $result = $this->contactMessageService->index($user);
        $contactMessages = contactMessageResource::collection($result['data']);
        return $this->successResponse($contactMessages,$result['message'],$result['status']);
    }

    public function update(updateContactMessageRequest $request,int $id)
    {
      $user = $request->user();
      $data = $request->validated();
      $result = $this->contactMessageService->update($user,$id,$data);

      if(!$result['success']){
          return $this->errorResponse($result['message'],$result['message'],$result['status']);
      }

      $contactMessages = new contactMessageResource($result['data']);
      return $this->successResponse($contactMessages,$result['message'],$result['status']);
    }

    public function destroy(Request $request,int $id){
        $user = $request->user();
        $result = $this->contactMessageService->destroy($user,$id);
        if(!$result['success']){
            return $this->errorResponse($result['message'],$result['message'],$result['status']);
        }
        return $this->successResponse(null,$result['message'],$result['status']);
    }
}
