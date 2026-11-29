<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class UserTypeMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$types): Response
    {
        $user = $request->user();

        if (! $user) {
            abort(401, 'Unauthorized.');
        }

        $allowedTypes = [];
        foreach ($types as $type) {
            foreach (explode(',', $type) as $item) {
                $trimmed = trim($item);
                if ($trimmed !== '') {
                    $allowedTypes[] = $trimmed;
                }
            }
        }

        if (empty($allowedTypes)) {
            $allowedTypes = ['admin'];
        }

        if (! in_array($user->type, $allowedTypes, true)) {
            abort(403, 'Forbidden. You do not have permission to access this resource.');
        }

        return $next($request);
    }
}
