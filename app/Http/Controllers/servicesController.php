<?php

namespace App\Http\Controllers;

use App\Http\Requests\storeServicesRequest;
use App\Http\Requests\updateServicesRequest;
use App\Http\Resource\servicesResource;
use App\Models\services;
use App\Service\servicesService;
use App\trait\ApiResponse;
use Illuminate\Http\Request;

class servicesController extends Controller
{
    use ApiResponse;

    public function __construct(public servicesService $servicesService){
        $this->servicesService = $servicesService;
    }

    public function index(Request $request){
        $user = $request->user();
        $result = $this->servicesService->index($user);

        $services = servicesResource::collection($result['data']);

        return $this->successResponse($services, $result['message'], $result['status']
        );
    }

    public function store(storeServicesRequest $request)
    {
     $user = $request->user();
     $data=$request->validated();

     $result = $this->servicesService->store($user,$data);

     if(!$result['success']){
         return $this->errorResponse($result['message'], $result['errors'], $result['status']
         );
     }

     $services = new servicesResource($result['data']);

     return $this->successResponse($services, $result['message'], $result['status']
     );
    }

    public function update(updateServicesRequest $request, int $id)
    {
        $user = $request->user();
        $data=$request->validated();

        $result = $this->servicesService->update($user,$data,$id);

        if (!$result['success']){
            return $this->errorResponse($result['message'], $result['errors'], $result['status']);
        }

        $services = new servicesResource($result['data']);
        return $this->successResponse($services, $result['message'], $result['status']);
    }
    public function destroy(Request $request,int $id){

        $user = $request->user();
        $result = $this->servicesService->destroy($user,$id);

        if (!$result['success']){
            return $this->errorResponse($result['message'], $result['errors'], $result['status']);
        }

        return $this->successResponse(null, $result['message'], $result['status']
        );
    }

}
