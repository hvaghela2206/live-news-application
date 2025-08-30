<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class NewsController extends Controller
{
    public function index()
    {
        $apiKey = env('NEWS_API_KEY');
        $response = Http::get("https://newsapi.org/v2/top-headlines?country=in&apiKey=$apiKey");

        $news = $response->json();

        return view('news.index', ['articles' => $news['articles'] ?? []]);
    }
}
