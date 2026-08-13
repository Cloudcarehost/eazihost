<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CurrencyMiddleware
{
    protected $currencies = [
        'USD' => ['code' => 'USD', 'symbol' => '$', 'rate' => 1.0],
        'EUR' => ['code' => 'EUR', 'symbol' => '€', 'rate' => 0.92],
        'AUD' => ['code' => 'AUD', 'symbol' => 'A$', 'rate' => 1.52],
        'INR' => ['code' => 'INR', 'symbol' => '₹', 'rate' => 83.12],
        'AED' => ['code' => 'AED', 'symbol' => 'د.إ', 'rate' => 3.67],
    ];

    public function handle(Request $request, Closure $next)
    {
        // Check if currency is in the query string
        if ($request->has('currency')) {
            $code = strtoupper($request->query('currency'));
            
            // Validate code
            if (array_key_exists($code, $this->currencies)) {
                session(['currency' => $code]);
                
                // Get clean URL without the currency query parameter
                $url = $request->url();
                $query = $request->query();
                unset($query['currency']);
                if (count($query) > 0) {
                    $url .= '?' . http_build_query($query);
                }
                return redirect($url);
            }
        }

        // If session does not have currency, default to USD
        if (!session()->has('currency') || !array_key_exists(session('currency'), $this->currencies)) {
            session(['currency' => 'USD']);
        }

        // Set active currency singleton
        $currencyCode = session('currency');
        $currency = (object) $this->currencies[$currencyCode];

        app()->singleton('activeCurrency', function () use ($currency) {
            return $currency;
        });

        return $next($request);
    }
}