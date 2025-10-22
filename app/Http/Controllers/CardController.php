<?php

namespace App\Http\Controllers;

use App\Models\Card;
use Illuminate\Http\Request;

class CardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // $cards = new Card();
        // $cards = $cards->get();

        $card = Card::all();

        return view('cards.index', compact(['cards']));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('cards.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['requirid', 'max:255'],
            'Type' => ['required', 'max:255'],
            'is_Lendary' => ['nullable'],
            'size' => ['required']
            'Attack' => ['required', 'numeric'],
            'HP' => ['required', 'numeric'],
            'Defense' => ['required', 'numeric'],
            'Special_Attack' => ['required', 'numeric']
            'Special_Defense' => ['required', 'numeric']
            'Speed' => ['required', 'numeric']
        ])

        $card = new Card();
        $card->name = $request->name;
        $card->Type = $request->Type;
        $card->size = $request->size;
        $card->Attack = $request->Attack;
        $card->HP = $request->HP;
        $card->Defense = $request->Defense;
        $card->Special_Attack = $request->Special_Attack;
        $card->Special_Defense = $request->Special_Defense;
        $card->Speed = $request->Speed;

        if($request->has('is_Lendary')){
            $card->is_Lendary = true;
        }

        $card->save(); #INSERT INTO cards (name, class, size, ....) VALUES ('nome', 'classe', 'size', ....)

        return redirect()->route('cards.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $card = Card::find($id);

        return view('cards.show', compact(['card']));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $card = Card::find($id);

        return view('cards.create', compact(['card']));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => ['requirid', 'max:255'],
            'Type' => ['required', 'max:255'],
            'is_Lendary' => ['nullable'],
            'size' => ['required']
            'Attack' => ['required', 'numeric'],
            'HP' => ['required', 'numeric'],
            'Defense' => ['required', 'numeric'],
            'Special_Attack' => ['required', 'numeric']
            'Special_Defense' => ['required', 'numeric']
            'Speed' => ['required', 'numeric']
        ]);

        $card = Card::find($id);
        $card->name = $request->name;
        $card->Type = $request->Type;
        $card->size = $request->size;
        $card->Attack = $request->Attack;
        $card->HP = $request->HP;
        $card->Defense = $request->Defense;
        $card->Special_Attack = $request->Special_Attack;
        $card->Special_Defense = $request->Special_Defense;
        $card->Speed = $request->Speed;

        if($request->has('is_Lendary')){
            $card->is_Lendary = true;
        }else{
            $card->is_Lendary = false;
        }

        $card->save();
        
        return redirect()->route('cards.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $card =Card::find($id);

        $card->delete();

        return redirect()->route('cards.index');
    }
}
