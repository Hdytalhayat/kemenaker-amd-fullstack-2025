<?php
namespace App\Http\Controllers;

use App\Http\Requests\StorePetRequest;
use App\Models\Owner;
use App\Models\Pet;

class PetController extends Controller
{
    public function index()
    {
        $pets = Pet::with('owner')->latest()->paginate(10);
        return view('pets.index', compact('pets'));
    }

    public function create()
    {
        $verifiedOwners = Owner::whereNotNull('phone_verified_at')->orderBy('name')->get();
        return view('pets.create', compact('verifiedOwners'));
    }

    public function store(StorePetRequest $request)
    {
        Pet::create($request->validated());

        return redirect()->route('pets.index')->with('success', 'Data hewan berhasil ditambahkan.');
    }
}