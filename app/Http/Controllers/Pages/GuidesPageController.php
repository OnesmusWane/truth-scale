<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class GuidesPageController extends Controller
{
    public function guidesPageContent()
    {

        $pageKeyWords = [
            "am a keyword 1",
            'keyword 2'
        ];
        $articles = [
            [
                "title" => "Building the Ultimate Home Gym: A $5,000 Budget Guide",
                "category" => "deep",
                "category_label" => "Deep Dive",
                "date" => "Oct 12, 2023",
                "excerpt" => "We break down exactly how to spend $5k for maximum versatility, durability, and resale value.",
                "author" => "James Wilson",
                "read_time" => 12,
                "image" => "https://images.unsplash.com/photo-1599058917212-d750089bc07e",
            ],
            [
                "title" => "The Science of Recovery: Do Massage Guns Actually Work?",
                "category" => "science",
                "category_label" => "Science",
                "date" => "Sep 28, 2023",
                "excerpt" => "We spoke to 3 physical therapists and analyzed the latest research.",
                "author" => "Dr. Sarah Chen",
                "read_time" => 8,
                "image" => "https://images.unsplash.com/photo-1558611848-73f7eb4001a1",
            ],
        ];

        return \view(
            'pages.guides',
            [
                "pageTitle" => "Home page title",
                "pageDescription" => "Page description here",
                "pageKeyWords" => implode(",", $pageKeyWords),
                "articles" => $articles

            ]
        );
    }
}
