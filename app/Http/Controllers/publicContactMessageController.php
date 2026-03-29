<?php

namespace App\Http\Controllers;

use App\Http\Requests\storeContactMessageRequest;
use App\Http\Resource\contactMessageResource;
use App\Service\publicContactMessageService;
use App\trait\ApiResponse;
use Illuminate\Http\Request;

class publicContactMessageController extends Controller
{
    use ApiResponse;

    public function __construct(public publicContactMessageService $contactMessageService)
    {
        $this->contactMessageService = $contactMessageService;
    }
    public function store(storeContactMessageRequest $request,string $slug)
    {
      $data=$request->validated();
      $result = $this->contactMessageService->store($slug,$data);
      if(!$result['success']) {
          return $this->errorResponse($result['message'],$result['errors'],$result['status']);
      }
      $contactMessage=new contactMessageResource($result['data']);
      return $this->successResponse($contactMessage,$result['message'],$result['status']);
    }
}

