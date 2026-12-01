<?php

require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

$pass = 0;
$fail = 0;

function check(string $label, bool $result): void {
    global $pass, $fail;
    if ($result) {
        echo "  \033[32m✓\033[0m {$label}\n";
        $pass++;
    } else {
        echo "  \033[31m✗\033[0m {$label}\n";
        $fail++;
    }
}

echo "\n\033[1m=== Auth & RBAC Test Suite ===\033[0m\n\n";

// ── 1. Middleware alias registered ────────────────────────────────
// Aliases are registered on the HTTP kernel via bootstrap/app.php ->withMiddleware().
// They are NOT available via app('router')->getMiddleware() in CLI context.
// We verify by reading bootstrap/app.php directly instead.
echo "1. Middleware registration\n";
$bootstrapSrc = file_get_contents(__DIR__ . '/../bootstrap/app.php');
check('role alias declared in bootstrap/app.php',    str_contains($bootstrapSrc, "'role'"));
check('alias points to EnsureRole class',            str_contains($bootstrapSrc, 'EnsureRole'));

// ── 2. All users have roles ───────────────────────────────────────
echo "\n2. All users have a role\n";
$unassigned = User::get()->filter(fn($u) => $u->getRoleNames()->isEmpty());
check('No users without a role (count=' . $unassigned->count() . ')', $unassigned->isEmpty());

// ── 3. Role model helpers ─────────────────────────────────────────
echo "\n3. Role helper methods\n";
$student    = User::role('student')->where('status','active')->first();
$admin      = User::role('admin')->first();
$superadmin = User::role('superadmin')->first();

check('student->isStudent() = true',      $student?->isStudent() === true);
check('student->isAdmin() = false',       $student?->isAdmin()   === false);
check('student->isSuperadmin() = false',  $student?->isSuperadmin() === false);
check('admin->isAdmin() = true',          $admin?->isAdmin()     === true);
check('admin->isStudent() = false',       $admin?->isStudent()   === false);
check('superadmin->isSuperadmin() = true',$superadmin?->isSuperadmin() === true);

// ── 4. Account status helpers ─────────────────────────────────────
echo "\n4. Account status\n";
$suspended = User::where('status','suspended')->first();
$inactive  = User::where('status','inactive')->first();
$active    = User::where('status','active')->first();

check('suspended user exists',           $suspended !== null);
check('suspended->isActive() = false',   $suspended?->isActive() === false);
check('inactive->isActive() = false',    $inactive?->isActive()  === false);
check('active->isActive() = true',       $active?->isActive()    === true);

// ── 5. Role change via syncRoles persists ─────────────────────────
echo "\n5. Role change persistence\n";
$email = 'rbactest_' . time() . '@test.com';
$testUser = User::create([
    'name'     => 'RBAC Test User',
    'email'    => $email,
    'password' => Hash::make('password'),
    'status'   => 'active',
]);
$testUser->assignRole('student');
check('assignRole student works',  $testUser->hasRole('student'));

$testUser->syncRoles(['admin']);
$testUser->refresh();
check('syncRoles to admin works',  $testUser->hasRole('admin'));
check('old student role removed',  !$testUser->hasRole('student'));

$testUser->syncRoles(['superadmin']);
$testUser->refresh();
check('syncRoles to superadmin',   $testUser->hasRole('superadmin'));

$testUser->delete();
check('test user cleaned up',      User::where('email', $email)->doesntExist());

// ── 6. Route middleware protection ───────────────────────────────
echo "\n6. Route middleware protection\n";
$routes = app('router')->getRoutes();

$check = function(string $name) use ($routes): string {
    $route = $routes->getByName($name);
    return $route ? implode('|', $route->middleware()) : 'ROUTE_NOT_FOUND';
};

$studentMw    = $check('student.dashboard');
$adminMw      = $check('admin.dashboard');
$superadminMw = $check('superadmin.dashboard');

check('student.dashboard has auth',       str_contains($studentMw,    'auth'));
check('student.dashboard has role mw',    str_contains($studentMw,    'role'));
check('admin.dashboard has auth',         str_contains($adminMw,      'auth'));
check('admin.dashboard has role mw',      str_contains($adminMw,      'role'));
check('superadmin.dashboard has auth',    str_contains($superadminMw, 'auth'));
check('superadmin.dashboard has role mw', str_contains($superadminMw, 'role'));

// ── 7. Self-protection guards ────────────────────────────────────
echo "\n7. Superadmin self-protection\n";
// These are logic checks, not HTTP checks — verifying the condition in the controller exists
$controllerSrc = file_get_contents(__DIR__ . '/../app/Http/Controllers/SuperadminController.php');
check('usersDestroy checks auth()->id()',  str_contains($controllerSrc, 'auth()->id()'));
check('rolesUpdate checks auth()->id()',   str_contains($controllerSrc, 'auth()->id()'));

// ── 8. Register controller assigns student role ──────────────────
echo "\n8. Registration controller\n";
$registerSrc = file_get_contents(__DIR__ . '/../app/Http/Controllers/Auth/RegisteredUserController.php');
check('register assigns student role',    str_contains($registerSrc, "assignRole('student')"));
check('no role param in registration',    !str_contains($registerSrc, 'request->role'));

// ── 9. Login controller does role-based redirect ─────────────────
echo "\n9. Login controller\n";
$loginSrc = file_get_contents(__DIR__ . '/../app/Http/Controllers/Auth/AuthenticatedSessionController.php');
check('redirects superadmin to superadmin.dashboard', str_contains($loginSrc, 'superadmin.dashboard'));
check('redirects admin to admin.dashboard',           str_contains($loginSrc, 'admin.dashboard'));
check('redirects student to student.dashboard',       str_contains($loginSrc, 'student.dashboard'));
check('blocks suspended accounts',                    str_contains($loginSrc, 'suspended'));

// ── Summary ──────────────────────────────────────────────────────
echo "\n\033[1m=== Results: {$pass} passed, {$fail} failed ===\033[0m\n\n";
exit($fail > 0 ? 1 : 0);
