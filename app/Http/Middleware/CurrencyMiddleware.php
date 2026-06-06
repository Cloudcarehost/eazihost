<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\Currency;
use Illuminate\Http\Request;

class CurrencyMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Check if currency is in the query string
        if ($request->has('currency')) {
            $code = strtoupper($request->query('currency'));
            
            // Validate code
            if (in_array($code, ['USD', 'EUR', 'AUD', 'INR', 'AED'])) {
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
        if (!session()->has('currency')) {
            session(['currency' => 'USD']);
        }

        // Set active currency singleton
        $currencyCode = session('currency');
        $currency = Currency::getByCode($currencyCode);
        if (!$currency) {
            $currency = Currency::getByCode('USD');
            session(['currency' => 'USD']);
        }

        app()->singleton('activeCurrency', function () use ($currency) {
            return $currency;
        });

        return $next($request);
    }
}