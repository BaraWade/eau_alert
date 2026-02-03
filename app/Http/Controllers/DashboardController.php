<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Signalement;

class DashboardController extends Controller
{
    // Middleware pour protéger le dashboard (nécessite login)
    public function __construct()
    {
        $this->middleware('auth');
    }

    // Affiche le dashboard
    public function index()
    {
        $signalements = Signalement::all(); // récupère tous les signalements
        return view('dashboard', compact('signalements'));
    }
}
