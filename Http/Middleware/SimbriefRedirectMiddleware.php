<?php

namespace Modules\ASADispatch\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SimbriefRedirectMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        $path = $request->path();

        // Redirect /simbrief/generate?flight_id=X -> /dispatch/loadsheet?bid_id=X
        // Note: phpVMS uses flight_id or bid_id depending on context, we'll try to handle both.
        if (str_contains($path, 'simbrief/generate')) {
            $flight_id = $request->get('flight_id') ?? $request->get('bid_id');
            return redirect()->route('paxstudio.loadsheet', ['flight_id' => $flight_id]);
        }

        // Redirect /simbrief/ofp?id=X -> /dispatch/ofp?id=X
        if (str_contains($path, 'simbrief/ofp') || str_contains($path, 'simbrief/briefing')) {
            $id = $request->get('id');
            return redirect()->route('paxstudio.ofp', ['id' => $id]);
        }

        // Redirect /simbrief -> /dispatch
        if ($path === 'simbrief') {
            return redirect()->route('paxstudio.index');
        }

        return $next($request);
    }
}
