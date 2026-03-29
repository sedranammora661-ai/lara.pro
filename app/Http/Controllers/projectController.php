<?php

namespace App\Http\Controllers;

use App\Http\Requests\storeProjectRequest;
use App\Http\Requests\updateProjectRequest;
use App\Http\Resource\projectResource;
use App\Service\projectService;
use App\trait\ApiResponse;
use Illuminate\Http\Request;

class projectController extends Controller
{
    use ApiResponse;
    public function __construct(public projectService $projectService)
    {
        $this->projectService = $projectService;
    }
    public function index(Request $request){

        $user=$request->user();

        $result=$this->projectService->index($user);
        $project=projectResource::collection($result['data']);
        return $this->successResponse($project, $result['message'], $result['status'],
        );

        }

        public function store(storeProjectRequest $request){

        $user=$request->user();
        $data=$request->validated();

        $result=$this->projectService->store($user,$data);

        if(!$result['success']){
            return $this->errorResponse($result['message'],$result['data'],$result['status']);
        }
        $project=new  projectResource($result['data']);

             return $this->successResponse($project, $result['message'], $result['status'],);

}
        public function update(updateProjectRequest $request,int $id)
        {
            $user=$request->user();
            $data=$request->validated();

            $result=$this->projectService->update($user,$id,$data);

            if(!$result['success']){
                return $this->errorResponse($result['message'],$result['errors'],$result['status']);
            }

            $project=new  projectResource($result['data']);

            return $this->successResponse($project, $result['message'], $result['status'],
            );
        }

        public function destroy(Request $request,int $id){

        $user=$request->user();
        $result=$this->projectService->destroy($user,$id);

        if(!$result['success']){
            return $this->errorResponse($result['message'],$result['error'],$result['status']);
        }

        return $this->successResponse(null, $result['message'], $result['status'],);
          }
}
