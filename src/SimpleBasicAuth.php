<?php

declare(strict_types=1);

namespace Hryha\SimpleBasicAuth;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;

class SimpleBasicAuth
{
    public function handle(Request $request, Closure $next, string ...$allowedLogins): mixed
    {
        $user = $request->getUser();
        $password = $request->getPassword();

        $credentials = Config::array('simple-basic-auth.credentials', []);

        if (!empty($allowedLogins) && !in_array($user, $allowedLogins)) {
            $this->unauthorized();
        }

        if (!isset($credentials[$user]) || $credentials[$user] !== $password) {
            $this->unauthorized();
        }

        return $next($request);
    }

    public static function using(array $allowedLogins): string
    {
        return static::class.':'.implode(',', $allowedLogins);
    }

    /**
     * @return void
     * @throws UnauthorizedHttpException
     */
    private function unauthorized(): void
    {
        throw new UnauthorizedHttpException('Basic', 'Invalid credentials.');
    }
}
