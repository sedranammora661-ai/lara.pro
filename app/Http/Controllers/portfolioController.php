<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdatePortfolioRequest;
use App\Http\Resource\UserResource;
use App\Service\PortfolioService;
use App\trait\ApiResponse;
use Illuminate\Http\Request;

class portfolioController extends Controller
{
    use ApiResponse;


    public function __construct(public PortfolioService $portfolioService)
    {
        $this->portfolioService = $portfolioService;
    }

    public function show(Request $request)
    {
        $user = $request->user();
        $result = $this->portfolioService->show($user);

        $result['data'] = new UserResource($result['data']);

        return $this->successResponse($result['data'], $result['message'], $result['status']);
    }

    public function update(UpdatePortfolioRequest $request)
    {
        $user = $request->user();
        $data = $request->validated();

        $result = $this->portfolioService->update($user, $data);

        $result['data'] = new UserResource($result['data']);

        return $this->successResponse($result['data'], $result['message'], $result['status']);
    }
}
