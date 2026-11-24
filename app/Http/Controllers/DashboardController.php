<?php

namespace App\Http\Controllers;

use App\Models\Bautismo;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('dashboard', [
            // Solo registros activos (los de la papelera no cuentan).
            'total' => Bautismo::count(),
        ]);
    }
}
