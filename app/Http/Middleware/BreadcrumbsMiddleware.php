<?php

namespace App\Http\Middleware;

use Closure;

class BreadcrumbsMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        $url = explode('/', $request->path());
        
        foreach ($url as $slug) {
            $crumb[] = $slug;
            if ($slug == 'edit') {
                break;
            }

            if ($slug == 'add-parent') {
                break;
            }
        }
        
        view()->share(['breadcrumbs' => $crumb]);
        return $next($request);
    }
}
