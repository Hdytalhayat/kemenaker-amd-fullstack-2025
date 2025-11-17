<?php
namespace App\Http\Controllers;

use App\Models\Owner;
use Illuminate\Http\Request;

class OwnerController extends Controller
{
    public function index()
    {
        $owners = Owner::withCount('pets')->latest()->paginate(10);
        return view('owners.index', compact('owners'));
    }
}