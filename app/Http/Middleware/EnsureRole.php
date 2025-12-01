<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureRole
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $user = $request->user();
        if (!$user) {
            return redirect()->route('login');
        }

        $rawRole = $user->role;
        if (is_object($rawRole) && property_exists($rawRole, 'value')) {
            $rawRole = $rawRole->value;   // enum -> string
        } else {
            $rawRole = (string) $rawRole;
        }

        if (!in_array($rawRole, $roles, true)) {
            abort(403, 'Acesso negado.');
        }

        return $next($request);

    // app/Http/Middleware/EnsureRole.php (trecho)
if (count($roles) === 1) {
    $roles = preg_split('/[,\|]/', $roles[0]);
}
$roles = array_map(fn($r) => strtoupper(trim($r)), $roles);

$user = $request->user();
$rawRole = strtoupper((string)($user->role ?? ''));

if (!in_array($rawRole, $roles, true)) {
    abort(403, 'Acesso negado.');
}

}

}