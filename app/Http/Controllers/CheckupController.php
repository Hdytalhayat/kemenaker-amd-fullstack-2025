<?php

namespace App\Http\Controllers;

use App\Models\Checkup;
use App\Models\Pet;
use App\Models\Treatment;
use Illuminate\Http\Request;

class CheckupController extends Controller
{
    public function index()
    {
        $checkups = Checkup::with(['pet.owner', 'treatment'])->latest()->paginate(10);
        return view('checkups.index', compact('checkups'));
    }

    public function create()
    {
        $pets = Pet::with('owner')->orderBy('name')->get();
        $treatments = Treatment::orderBy('name')->get();
        return view('checkups.create', compact('pets', 'treatments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pet_id' => 'required|exists:pets,id',
            'treatment_id' => 'required|exists:treatments,id',
            'checkup_date' => 'required|date',
            'notes' => 'nullable|string|max:1000',
        ]);

        Checkup::create($request->all());

        return redirect()->route('checkups.index')->with('success', 'Catatan pemeriksaan berhasil ditambahkan.');
    }

}