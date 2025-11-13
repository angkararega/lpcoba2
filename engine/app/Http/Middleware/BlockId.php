<?php

/**
 * Movos = The php Script for Landing Page Movies and TV Series
 *
 * @author G-Silvers
 * @copyright G-Movie
 * @link https://www.facebook.com/CpaLandingPages/
 * @license Reselling is prohibited, or can only be used alone
 * @version 1.0.0
 */

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class BlockId
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        if($request->route()->hasParameter('id')) {
            $block = conf('block_id');
            $id = $request->route()->parameter('id');

            if (in_array($id, $block)) {
                return redirect()->route('home');
            }
        }

        return $next($request);
    }
}
