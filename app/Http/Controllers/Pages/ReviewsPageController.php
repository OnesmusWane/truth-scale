<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ReviewsPageController extends Controller
{
    public function reviewsPageContents(){
        $pageKeyWords = [
                "am a keyword 1",
                'keyword 2'
            ];

        return \view(
                'pages.reviews',
                [
                    "pageTitle" => "Home page title",
                    "pageDescription" => "Page description here",
                    "pageKeyWords" => implode(",", $pageKeyWords),

                ]
            );
    }
}
