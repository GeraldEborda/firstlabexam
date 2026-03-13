<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Character;

class CharacterController extends Controller
{
    public function index()
    {
        $characters = Character::all();
        return view('characters.index', compact('characters'));
    }

    public function create()
    {
        return view('characters.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'power' => 'required',
            'universe' => 'required'
        ]);

        Character::create($request->all());

        return redirect('/characters');
    }

    public function edit($id)
    {
        $character = Character::findOrFail($id);
        return view('characters.edit', compact('character'));
    }

    public function update(Request $request, $id)
    {
        $character = Character::findOrFail($id);

        $character->update($request->all());

        return redirect('/characters');
    }

    public function destroy($id)
    {
        Character::destroy($id);

        return redirect('/characters');
    }
}