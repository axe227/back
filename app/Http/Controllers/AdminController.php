<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Vignette;

class AdminController extends Controller
{
    public function stats()
    {
        $total = Vignette::count();
        $expired = Vignette::where('date_expiration','<',now())->count();
        $sum = Vignette::sum('montant');

        return response()->json([
            'total' => $total,
            'expired' => $expired,
            'revenue' => $sum
        ]);
    }
}
