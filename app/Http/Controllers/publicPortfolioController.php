<?php

namespace App\Http\Controllers;

use App\Http\Resource\publicPortfolioResource;
use App\Models\portfolio;
use App\trait\ApiResponse;
use Illuminate\Http\Request;

class publicPortfolioController extends Controller
{
    use ApiResponse;

   public function show(string $slug)
   {
       $portfolio = Portfolio::where('slug', $slug)
           ->where('is_published', true)
           ->with([
               'projects' => function ($query) {
               $query->where('is_active', true)->latest();
               },
               'services' => function ($query) {
                   $query->where('is_active', true)->latest();
               },
               'experiences' => function ($query) {
               $query->where('is_active', true)->latest();
               },
               'skills' => function ($query) {
               $query->where('is_active', true)->latest();
               },
               'socialLinks' => function ($query) {
               $query->where('is_active', true)->latest();
               },
           ])->first();

   if(!$portfolio){

       return $this->errorResponse
       ('portfolio not found','the requested portfolio dose not exist' ,404);
   }
  $portfolio= new publicPortfolioResource($portfolio);

   return $this->successResponse([$portfolio,'portfolio fetched successfully',200]);
   }
}
