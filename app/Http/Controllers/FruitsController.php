<?php

namespace App\Http\Controllers;

use App\Models\Fruits;
use Illuminate\Http\Request;

class FruitsController extends Controller
{
    //

    public function index()
    {
        $fruits = Fruits::all();
        
        return view('Fruits.index', compact('fruits'));
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'variety' => 'nullable|string|max:255',
            'quantity' => 'nullable|integer',
            'price' => 'nullable|numeric',
        ]);
        
        Fruits::create($validated);
        return redirect()->route('Fruits.index')->with('success', 'Fruit added successfully!');
    }

    public function create(){
        return view('Fruits.create');
    }

    public function show(Fruits $fruit)
    {
        return view('Fruits.show', compact('fruit'));
    }

    public function edit(Fruits $fruit)
    {
        return view('Fruits.edit', compact('fruit'));
    }

    public function update(Request $request, Fruits $fruit)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'variety' => 'nullable|string|max:255',
            'quantity' => 'nullable|integer',
            'price' => 'nullable|numeric',
        ]);

        $fruit->update($validated);
        return redirect()->route('Fruits.index')->with('success', 'Fruit updated successfully!');
    }

    public function destroy(Fruits $fruit)
    {
        $fruit->delete();
        return redirect()->route('Fruits.index')->with('success', 'Fruit deleted successfully!');
    }
}
