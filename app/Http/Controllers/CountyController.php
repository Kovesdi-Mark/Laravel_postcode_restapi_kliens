<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class CountyController extends Controller
{
    private function getCounties($response)
    {
        $body = json_decode($response->body(), false);
        return $body->counties ?? [];
    }

    private function getCounty($response){
        $body = json_decode($response->body(), false);
        return $body->county ?? null;
    }

    public function index(Request $request){
        $needle = $request->input('needle');
        $url = $needle ? "/counties?needle=" . urlencode($needle) : "/counties";
    
        $response = Http::api()->get($url);
    
        if ($response->failed()) {
            return redirect()
                ->route('counties.index')
                ->with('error', 'Hiba történt az adatok lekérdezése során.');
        }
    
        $counties = $this->getCounties($response);
    
        return view('counties.index', compact('counties'));
    }

    public function show(int $id){
        $response = Http::api()->get("/counties/$id");

        if ($response->failed()) {
            return redirect()
                ->route('counties.index')
                ->with('error', 'A megye nem található.');
        }

        $county = $this->getCounty($response);


        return view('counties.show', compact('county'));
    }

    public function create(){
        return view('counties.create');
    }

    public function store(Request $request){
        $response = Http::api()->withToken(session('api_token'))->post("/counties", $request->all());

        if ($response->unauthorized()) {
            return back()->with('error', 'Nincs bejelentkezve, vagy lejárt a token.');
        }
        
        if ($response->failed()){
            return back()->with('error', 'Nem sikerült létrehozni a megyét.');
        }

        return redirect()
            ->route('counties.index')
            ->with('success', 'Megye sikeresen létrehozva.');
    }


}
