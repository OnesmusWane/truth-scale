<?php 

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HomePageController extends Controller
{
    public function homePageContent()
    {

        $pageKeyWords = [
            "am a keyword 1",
            'keyword 2'
        ];
        $categories = [
            [
                "title" => "Strength training",
                "explainer" => "Racks, barbells, plates, and benches tested for durability.",
                "icon" => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-dumbbell w-6 h-6 text-neutral-900" aria-hidden="true" data-id="element-74"><path d="M17.596 12.768a2 2 0 1 0 2.829-2.829l-1.768-1.767a2 2 0 0 0 2.828-2.829l-2.828-2.828a2 2 0 0 0-2.829 2.828l-1.767-1.768a2 2 0 1 0-2.829 2.829z"></path><path d="m2.5 21.5 1.4-1.4"></path><path d="m20.1 3.9 1.4-1.4"></path><path d="M5.343 21.485a2 2 0 1 0 2.829-2.828l1.767 1.768a2 2 0 1 0 2.829-2.829l-6.364-6.364a2 2 0 1 0-2.829 2.829l1.768 1.767a2 2 0 0 0-2.828 2.829z"></path><path d="m9.6 14.4 4.8-4.8"></path></svg>'
            ],
            [
                "title" => "Cardio Equipment",
                "explainer" => "Treadmills, bikes, and rowers for every budget and space.",
                "icon" => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-activity w-6 h-6 text-neutral-900" aria-hidden="true" data-id="element-74"><path d="M22 12h-2.48a2 2 0 0 0-1.93 1.46l-2.35 8.36a.25.25 0 0 1-.48 0L9.24 2.18a.25.25 0 0 0-.48 0l-2.35 8.36A2 2 0 0 1 4.49 12H2"></path></svg>'
            ],
            [
                "title" => "Recovery & Mobility",
                "explainer" => "Massage guns, rollers, and saunas to speed up recovery.",
                "icon" => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-heart-pulse w-6 h-6 text-neutral-900" aria-hidden="true" data-id="element-74"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"></path><path d="M3.22 12H9.5l.5-1 2 4.5 2-7 1.5 3.5h5.27"></path></svg>'
            ],
            [
                "title" => "Home Gym Essentials",
                "explainer" => "Flooring, storage, and accessories to complete your setup.",
                "icon" => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-house w-6 h-6 text-neutral-900" aria-hidden="true" data-id="element-74"><path d="M15 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8"></path><path d="M3 10a2 2 0 0 1 .709-1.528l7-5.999a2 2 0 0 1 2.582 0l7 5.999A2 2 0 0 1 21 10v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path></svg>'
            ],
        ];

        $topRatedProducts = [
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
        ];

        $guidance = [
            "featured" =>[
                "title" => "Building the Ultimate Home Gym: A $5,000 Budget Guide",
                "explainer" => "We break down exactly how to spend  $5k for maximum versatility, durability and resale value",
                "image" => "https://images.unsplash.com/photo-1583454110551-21f2fa2afe61",
            ],
            "sideList" =>[
                [
                    "category" => 'Comparison',
                    "categoryIcon" => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-scale w-3 h-3" aria-hidden="true" data-id="element-135"><path d="m16 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z"></path><path d="m2 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z"></path><path d="M7 21h10"></path><path d="M12 3v18"></path><path d="M3 7h2c2 0 5-1 7-2 2 1 5 2 7 2h2"></path></svg>',
                    "title" => "Peloton vs. NordicTrack vs. Echelon: The Connected Bike Showdown",
                    "explainer" => "After 6 months of testing, one bike stands out for value, while another wins on content."
                    
                ],
                [
                    "category" => 'Guide',
                    "categoryIcon" => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-scale w-3 h-3" aria-hidden="true" data-id="element-135"><path d="m16 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z"></path><path d="m2 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z"></path><path d="M7 21h10"></path><path d="M12 3v18"></path><path d="M3 7h2c2 0 5-1 7-2 2 1 5 2 7 2h2"></path></svg>',
                    "title" => "The Science of Recovery: Do Massage Guns Actually Work?",
                    "explainer" => "We spoke to 3 physical therapists and analyzed the latest research."
                    
                ],
                [
                    "category" => 'Guide',
                    "categoryIcon" => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-file-text w-3 h-3" aria-hidden="true" data-id="element-140"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"></path><path d="M14 2v4a2 2 0 0 0 2 2h4"></path><path d="M10 9H8"></path><path d="M16 13H8"></path><path d="M16 17H8"></path></svg>',
                    "title" => "Bumper Plates vs. Iron Plates: Which Should You Buy?",
                    "explainer" => "Noise, durability, and price factors to consider before you stock your weight tree."
                    
                ],
            ]
        ];

        return \view(
            'welcome',
            [
                "pageTitle" => "Home page title",
                "pageDescription" => "Page description here",
                "pageKeyWords" => implode(",", $pageKeyWords),
                "productCategories" => $categories,
                "topRatedProducts" => $topRatedProducts,
                "guidance" => $guidance

            ]
        );
    }
}