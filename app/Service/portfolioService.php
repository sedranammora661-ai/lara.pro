<?php
namespace App\Service;

use App\Http\Controllers\publicPortfolioController;
use App\Models\portfolio;
use App\Models\User;
use Illuminate\Support\Str;
use App\Support\HtmlSanitizer;


class   portfolioService
{
   public function __construct(private HtmlSanitizer $htmlSanitizer)
   {
       $this->htmlSanitizer = $htmlSanitizer;
   }
    public function show(User $user):array
    {
        return[
            'success'=>true,
            'message'=>'Portfolio has been fetched successfully',
            'error'=> null,
            'data'=>$user->load('portfolio'),
            'status'=>200
        ];
    }

    public function update(User $user,array $data):array
    {
        $portfolio = $user->portfolio()->first();
        if(!$portfolio){
            $portfolio = $user->portfolio()->create([
                'title'=>$user->name .' Portfolio',
                'slug'=> Str::slug($user->name .'-'.$user->id),
                'job_title'=>null,
                'bio'=>null,
                'phone'=>null,
                'location'=>null,
                'linkedin'=>null,
                'website'=>null,
                'github'=>null,
                'is_published'=>false

            ]);
        }
        $portfolio->update([
            'title'=>$data['title'],
            'job_title'=>$data['job_title']??null,
            'bio'=>$this->htmlSanitizer->sanitize($data['bio']),
            'phone'=>$data['phone']??null,
            'location'=>$data['location']??null,
            'linkedin'=>$data['linkedin']??null,
            'website'=>$data['website']??null,
            'github'=>$data['github']??null,
            'is_published'=>$data['is_published']??false
        ]);

        return [
            'success'=>true,
            'message'=>'Portfolio has been updated successfully',
            'error'=> null,
            'data'=>$user->load('portfolio'),
        'status'=>200

        ];
    }
}
