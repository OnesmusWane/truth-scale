<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class EquipmentsController extends Controller
{
    public function equipmentsPageContents(){
        $pageKeyWords = [
                "am a keyword 1",
                'keyword 2'
            ];
        $products = [
            [
                "title" => "IronMaster Quick-Lock Dumbbells",
                "priceTag" => [
                    "title" => "IronMaster",
                    'price' => "400",
                    'currency' => "$",
                ],
                "valueLabel" => "Best Overall Adjustable",
                "rating" => [
                    "average" => 4.9,
                    "totalRatings" => 120, 
                ] ,
                "explainer" => "The closest feel to traditional dumbbells with unmatched durability.",
                "image" => "https://images.unsplash.com/photo-1599058917212-d750089bc07e",
            ],
            [
                "title" => "IronMaster Quick-Lock Dumbbells",
                "priceTag" => [
                    "title" => "IronMaster",
                    'price' => "400",
                    'currency' => "$",
                ],
                "valueLabel" => "Best Overall Adjustable",
                "rating" => [
                    "average" => 4.9,
                    "totalRatings" => 120, 
                ] ,
                "explainer" => "The closest feel to traditional dumbbells with unmatched durability.",
                "image" => "https://images.unsplash.com/photo-1583454110551-21f2fa2afe61",
            ],
            [
                "title" => "IronMaster Quick-Lock Dumbbells",
                "priceTag" => [
                    "title" => "IronMaster",
                    'price' => "400",
                    'currency' => "$",
                ],
                "valueLabel" => "Best Overall Adjustable",
                "rating" => [
                    "average" => 4.9,
                    "totalRatings" => 120, 
                ] ,
                "explainer" => "The closest feel to traditional dumbbells with unmatched durability.",
                "image" => "https://images.unsplash.com/photo-1583454110551-21f2fa2afe61",
            ],
            [
                "title" => "IronMaster Quick-Lock Dumbbells",
                "priceTag" => [
                    "title" => "IronMaster",
                    'price' => "400",
                    'currency' => "$",
                ],
                "valueLabel" => "Best Overall Adjustable",
                "rating" => [
                    "average" => 4.9,
                    "totalRatings" => 120, 
                ] ,
                "explainer" => "The closest feel to traditional dumbbells with unmatched durability.",
                "image" => "https://images.unsplash.com/photo-1583454110551-21f2fa2afe61",
            ],  
            [
                "title" => "IronMaster Quick-Lock Dumbbells",
                "priceTag" => [
                    "title" => "IronMaster",
                    'price' => "400",
                    'currency' => "$",
                ],
                "valueLabel" => "Best Overall Adjustable",
                "rating" => [
                    "average" => 4.9,
                    "totalRatings" => 120, 
                ] ,
                "explainer" => "The closest feel to traditional dumbbells with unmatched durability.",
                "image" => "https://images.unsplash.com/photo-1583454110551-21f2fa2afe61",
            ],
        ];
        return \view(
                'pages.equipments',
                [
                    "pageTitle" => "Home page title",
                    "pageDescription" => "Page description here",
                    "pageKeyWords" => implode(",", $pageKeyWords),
                    "products" => $products

                ]
            );
    }   
}
