<?php
namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Currency;
use DB;
use Illuminate\Support\Facades\Mail;

class CurrencyController extends Controller
{
    public function index(Request $request) 
    {
        // Force DZD as the only currency
        $dzd = Currency::where('name', 'DZD')->first();
        
        if (!$dzd) {
            // Create DZD if it doesn't exist
            $dzd = Currency::create([
                'name' => 'DZD',
                'symbol' => 'DA',
                'value' => 1.00,
                'is_default' => 'Yes'
            ]);
            // Set all other currencies to not default
            Currency::where('name', '!=', 'DZD')->update(['is_default' => 'No']);
        }
        
        // Always set DZD in session
        session()->put('currency_name', $dzd->name);
        session()->put('currency_symbol', $dzd->symbol);
        session()->put('currency_value', $dzd->value);

        return redirect()->back()->with('success', 'Currency set to DZD');
    }
}
