<?php

namespace CrudGenerator\Console\Commands;

use Illuminate\Console\Command;
use CrudGenerator\Helpers\FileHelper;

class InstallAuth extends Command
{
    protected $signature = 'crud:auth
                            {--force : Overwrite files that already exist}';

    protected $description = 'Install manual authentication — Login, Register, Dashboard views and routes';

    public function __construct(protected FileHelper $fileHelper)
    {
        parent::__construct();
    }

    public function handle(): int
    {
        $this->components->info('Installing Manual Authentication...');
        $this->newLine();

        $force = $this->option('force');

        $this->generateControllers($force);
        $this->generateViews($force);
        $this->appendAuthRoutes();
        $this->generateMiddleware($force);

        $this->newLine();
        $this->components->success('Manual Auth installed successfully!');
        $this->printNextSteps();

        return self::SUCCESS;
    }

    // -------------------------------------------------------------------------

    protected function generateControllers(bool $force): void
    {
        $controllers = [
            'Auth/LoginController.php'    => $this->loginControllerContent(),
            'Auth/RegisterController.php' => $this->registerControllerContent(),
            'Auth/LogoutController.php'   => $this->logoutControllerContent(),
        ];

        foreach ($controllers as $path => $content) {
            $fullPath = app_path("Http/Controllers/{$path}");
            $this->components->task("Controller: {$path}", function () use ($fullPath, $content, $force) {
                $this->fileHelper->put($fullPath, $content, $force);
            });
        }
    }

    protected function generateViews(bool $force): void
    {
        $views = [
            'auth/login.blade.php'    => $this->loginViewContent(),
            'auth/register.blade.php' => $this->registerViewContent(),
            'dashboard.blade.php'     => $this->dashboardViewContent(),
        ];

        foreach ($views as $path => $content) {
            $fullPath = resource_path("views/{$path}");
            $this->components->task("View: {$path}", function () use ($fullPath, $content, $force) {
                $this->fileHelper->put($fullPath, $content, $force);
            });
        }
    }

    protected function generateMiddleware(bool $force): void
    {
        $path    = app_path('Http/Middleware/RedirectIfAuthenticated.php');
        $content = $this->middlewareContent();

        $this->components->task('Middleware: RedirectIfAuthenticated', function () use ($path, $content, $force) {
            $this->fileHelper->put($path, $content, $force);
        });
    }

    protected function appendAuthRoutes(): void
    {
        $this->components->task('Appending auth routes to routes/web.php', function () {
            $webPath = base_path('routes/web.php');
            $content = $this->fileHelper->get($webPath);

            if (str_contains($content, 'LoginController')) {
                return;
            }

            $this->fileHelper->append($webPath, $this->authRoutesContent());
        });
    }

    // -------------------------------------------------------------------------
    // Controller Contents
    // -------------------------------------------------------------------------

    protected function loginControllerContent(): string
    {
        $lines = [];
        $lines[] = '<?php';
        $lines[] = '';
        $lines[] = 'namespace App\Http\Controllers\Auth;';
        $lines[] = '';
        $lines[] = 'use App\Http\Controllers\Controller;';
        $lines[] = 'use Illuminate\Http\Request;';
        $lines[] = 'use Illuminate\Support\Facades\Auth;';
        $lines[] = '';
        $lines[] = 'class LoginController extends Controller';
        $lines[] = '{';
        $lines[] = '    public function showLoginForm()';
        $lines[] = '    {';
        $lines[] = "        return view('auth.login');";
        $lines[] = '    }';
        $lines[] = '';
        $lines[] = '    public function login(Request $request)';
        $lines[] = '    {';
        $lines[] = '        $credentials = $request->validate([';
        $lines[] = "            'email'    => 'required|email',";
        $lines[] = "            'password' => 'required|string',";
        $lines[] = '        ]);';
        $lines[] = '';
        $lines[] = "        if (Auth::attempt(\$credentials, \$request->boolean('remember'))) {";
        $lines[] = '            $request->session()->regenerate();';
        $lines[] = "            return redirect()->intended('/dashboard');";
        $lines[] = '        }';
        $lines[] = '';
        $lines[] = '        return back()->withErrors([';
        $lines[] = "            'email' => 'The provided credentials do not match our records.',";
        $lines[] = "        ])->onlyInput('email');";
        $lines[] = '    }';
        $lines[] = '}';

        return implode("\n", $lines) . "\n";
    }

    protected function registerControllerContent(): string
    {
        $lines = [];
        $lines[] = '<?php';
        $lines[] = '';
        $lines[] = 'namespace App\Http\Controllers\Auth;';
        $lines[] = '';
        $lines[] = 'use App\Http\Controllers\Controller;';
        $lines[] = 'use App\Models\User;';
        $lines[] = 'use Illuminate\Http\Request;';
        $lines[] = 'use Illuminate\Support\Facades\Auth;';
        $lines[] = 'use Illuminate\Support\Facades\Hash;';
        $lines[] = '';
        $lines[] = 'class RegisterController extends Controller';
        $lines[] = '{';
        $lines[] = '    public function showRegistrationForm()';
        $lines[] = '    {';
        $lines[] = "        return view('auth.register');";
        $lines[] = '    }';
        $lines[] = '';
        $lines[] = '    public function register(Request $request)';
        $lines[] = '    {';
        $lines[] = '        $validated = $request->validate([';
        $lines[] = "            'name'     => 'required|string|max:255',";
        $lines[] = "            'email'    => 'required|email|unique:users,email',";
        $lines[] = "            'password' => 'required|string|min:8|confirmed',";
        $lines[] = '        ]);';
        $lines[] = '';
        $lines[] = '        $user = User::create([';
        $lines[] = "            'name'     => \$validated['name'],";
        $lines[] = "            'email'    => \$validated['email'],";
        $lines[] = "            'password' => Hash::make(\$validated['password']),";
        $lines[] = '        ]);';
        $lines[] = '';
        $lines[] = '        Auth::login($user);';
        $lines[] = '';
        $lines[] = "        return redirect('/dashboard');";
        $lines[] = '    }';
        $lines[] = '}';

        return implode("\n", $lines) . "\n";
    }

    protected function logoutControllerContent(): string
    {
        $lines = [];
        $lines[] = '<?php';
        $lines[] = '';
        $lines[] = 'namespace App\Http\Controllers\Auth;';
        $lines[] = '';
        $lines[] = 'use App\Http\Controllers\Controller;';
        $lines[] = 'use Illuminate\Http\Request;';
        $lines[] = 'use Illuminate\Support\Facades\Auth;';
        $lines[] = '';
        $lines[] = 'class LogoutController extends Controller';
        $lines[] = '{';
        $lines[] = '    public function logout(Request $request)';
        $lines[] = '    {';
        $lines[] = '        Auth::logout();';
        $lines[] = '        $request->session()->invalidate();';
        $lines[] = '        $request->session()->regenerateToken();';
        $lines[] = "        return redirect('/login');";
        $lines[] = '    }';
        $lines[] = '}';

        return implode("\n", $lines) . "\n";
    }

    // -------------------------------------------------------------------------
    // Middleware Content
    // -------------------------------------------------------------------------

    protected function middlewareContent(): string
    {
        $lines = [];
        $lines[] = '<?php';
        $lines[] = '';
        $lines[] = 'namespace App\Http\Middleware;';
        $lines[] = '';
        $lines[] = 'use Closure;';
        $lines[] = 'use Illuminate\Http\Request;';
        $lines[] = 'use Illuminate\Support\Facades\Auth;';
        $lines[] = '';
        $lines[] = 'class RedirectIfAuthenticated';
        $lines[] = '{';
        $lines[] = '    public function handle(Request $request, Closure $next, string ...$guards): mixed';
        $lines[] = '    {';
        $lines[] = '        $guards = empty($guards) ? [null] : $guards;';
        $lines[] = '';
        $lines[] = '        foreach ($guards as $guard) {';
        $lines[] = '            if (Auth::guard($guard)->check()) {';
        $lines[] = "                return redirect('/dashboard');";
        $lines[] = '            }';
        $lines[] = '        }';
        $lines[] = '';
        $lines[] = '        return $next($request);';
        $lines[] = '    }';
        $lines[] = '}';

        return implode("\n", $lines) . "\n";
    }

    // -------------------------------------------------------------------------
    // Routes Content
    // -------------------------------------------------------------------------

    protected function authRoutesContent(): string
    {
        $lines = [];
        $lines[] = '';
        $lines[] = '';
        $lines[] = '// ── Manual Auth Routes ────────────────────────────────────────';
        $lines[] = 'use App\Http\Controllers\Auth\LoginController;';
        $lines[] = 'use App\Http\Controllers\Auth\RegisterController;';
        $lines[] = 'use App\Http\Controllers\Auth\LogoutController;';
        $lines[] = '';
        $lines[] = '// Login';
        $lines[] = "Route::get('/login',  [LoginController::class, 'showLoginForm'])->name('login')->middleware('guest');";
        $lines[] = "Route::post('/login', [LoginController::class, 'login'])->middleware('guest');";
        $lines[] = '';
        $lines[] = '// Register';
        $lines[] = "Route::get('/register',  [RegisterController::class, 'showRegistrationForm'])->name('register')->middleware('guest');";
        $lines[] = "Route::post('/register', [RegisterController::class, 'register'])->middleware('guest');";
        $lines[] = '';
        $lines[] = '// Logout';
        $lines[] = "Route::post('/logout', [LogoutController::class, 'logout'])->name('logout')->middleware('auth');";

        return implode("\n", $lines) . "\n";
    }

    // -------------------------------------------------------------------------
    // View Contents
    // -------------------------------------------------------------------------

    protected function loginViewContent(): string
    {
        $lines = [];
        $lines[] = '<!DOCTYPE html>';
        $lines[] = '<html lang="en">';
        $lines[] = '<head>';
        $lines[] = '    <meta charset="utf-8">';
        $lines[] = '    <meta name="viewport" content="width=device-width, initial-scale=1">';
        $lines[] = '    <title>Login</title>';
        $lines[] = '    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">';
        $lines[] = '    <style>body{background:#f3f4f6;}.auth-card{max-width:420px;margin:6rem auto;}</style>';
        $lines[] = '</head>';
        $lines[] = '<body>';
        $lines[] = '<div class="auth-card card shadow-sm p-4">';
        $lines[] = '    <h4 class="fw-bold text-center mb-4">Sign In</h4>';
        $lines[] = "    @if(session('status'))";
        $lines[] = "        <div class=\"alert alert-success\">{{ session('status') }}</div>";
        $lines[] = '    @endif';
        $lines[] = "    <form method=\"POST\" action=\"{{ route('login') }}\">";
        $lines[] = '        @csrf';
        $lines[] = '        <div class="mb-3">';
        $lines[] = '            <label class="form-label">Email</label>';
        $lines[] = "            <input type=\"email\" name=\"email\" value=\"{{ old('email') }}\" class=\"form-control @error('email') is-invalid @enderror\" required autofocus>";
        $lines[] = "            @error('email') <div class=\"invalid-feedback\">{{ \$message }}</div> @enderror";
        $lines[] = '        </div>';
        $lines[] = '        <div class="mb-3">';
        $lines[] = '            <label class="form-label">Password</label>';
        $lines[] = "            <input type=\"password\" name=\"password\" class=\"form-control @error('password') is-invalid @enderror\" required>";
        $lines[] = "            @error('password') <div class=\"invalid-feedback\">{{ \$message }}</div> @enderror";
        $lines[] = '        </div>';
        $lines[] = '        <div class="mb-3 form-check">';
        $lines[] = '            <input type="checkbox" name="remember" id="remember" class="form-check-input">';
        $lines[] = '            <label class="form-check-label" for="remember">Remember me</label>';
        $lines[] = '        </div>';
        $lines[] = '        <button type="submit" class="btn btn-primary w-100">Login</button>';
        $lines[] = '    </form>';
        $lines[] = "    <p class=\"text-center mt-3 mb-0 small\">Don't have an account? <a href=\"{{ route('register') }}\">Register</a></p>";
        $lines[] = '</div>';
        $lines[] = '<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>';
        $lines[] = '</body>';
        $lines[] = '</html>';

        return implode("\n", $lines) . "\n";
    }

    protected function registerViewContent(): string
    {
        $lines = [];
        $lines[] = '<!DOCTYPE html>';
        $lines[] = '<html lang="en">';
        $lines[] = '<head>';
        $lines[] = '    <meta charset="utf-8">';
        $lines[] = '    <meta name="viewport" content="width=device-width, initial-scale=1">';
        $lines[] = '    <title>Register</title>';
        $lines[] = '    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">';
        $lines[] = '    <style>body{background:#f3f4f6;}.auth-card{max-width:420px;margin:6rem auto;}</style>';
        $lines[] = '</head>';
        $lines[] = '<body>';
        $lines[] = '<div class="auth-card card shadow-sm p-4">';
        $lines[] = '    <h4 class="fw-bold text-center mb-4">Create Account</h4>';
        $lines[] = "    <form method=\"POST\" action=\"{{ route('register') }}\">";
        $lines[] = '        @csrf';
        $lines[] = '        <div class="mb-3">';
        $lines[] = '            <label class="form-label">Name</label>';
        $lines[] = "            <input type=\"text\" name=\"name\" value=\"{{ old('name') }}\" class=\"form-control @error('name') is-invalid @enderror\" required autofocus>";
        $lines[] = "            @error('name') <div class=\"invalid-feedback\">{{ \$message }}</div> @enderror";
        $lines[] = '        </div>';
        $lines[] = '        <div class="mb-3">';
        $lines[] = '            <label class="form-label">Email</label>';
        $lines[] = "            <input type=\"email\" name=\"email\" value=\"{{ old('email') }}\" class=\"form-control @error('email') is-invalid @enderror\" required>";
        $lines[] = "            @error('email') <div class=\"invalid-feedback\">{{ \$message }}</div> @enderror";
        $lines[] = '        </div>';
        $lines[] = '        <div class="mb-3">';
        $lines[] = '            <label class="form-label">Password</label>';
        $lines[] = "            <input type=\"password\" name=\"password\" class=\"form-control @error('password') is-invalid @enderror\" required>";
        $lines[] = "            @error('password') <div class=\"invalid-feedback\">{{ \$message }}</div> @enderror";
        $lines[] = '        </div>';
        $lines[] = '        <div class="mb-3">';
        $lines[] = '            <label class="form-label">Confirm Password</label>';
        $lines[] = '            <input type="password" name="password_confirmation" class="form-control" required>';
        $lines[] = '        </div>';
        $lines[] = '        <button type="submit" class="btn btn-primary w-100">Register</button>';
        $lines[] = '    </form>';
        $lines[] = "    <p class=\"text-center mt-3 mb-0 small\">Already have an account? <a href=\"{{ route('login') }}\">Login</a></p>";
        $lines[] = '</div>';
        $lines[] = '<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>';
        $lines[] = '</body>';
        $lines[] = '</html>';

        return implode("\n", $lines) . "\n";
    }

    protected function dashboardViewContent(): string
    {
        $lines = [];
        $lines[] = '<!DOCTYPE html>';
        $lines[] = '<html lang="en">';
        $lines[] = '<head>';
        $lines[] = '    <meta charset="utf-8">';
        $lines[] = '    <meta name="viewport" content="width=device-width, initial-scale=1">';
        $lines[] = '    <meta name="csrf-token" content="{{ csrf_token() }}">';
        $lines[] = '    <title>Dashboard</title>';
        $lines[] = '    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">';
        $lines[] = '    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">';
        $lines[] = '</head>';
        $lines[] = '<body class="bg-light">';
        $lines[] = '<nav class="navbar navbar-expand-lg bg-primary navbar-dark px-4">';
        $lines[] = "    <span class=\"navbar-brand fw-bold\">{{ config('app.name') }}</span>";
        $lines[] = '    <div class="ms-auto">';
        $lines[] = "        <form method=\"POST\" action=\"{{ route('logout') }}\" class=\"d-inline\">";
        $lines[] = '            @csrf';
        $lines[] = '            <button type="submit" class="btn btn-sm btn-outline-light">';
        $lines[] = '                <i class="fas fa-sign-out-alt me-1"></i> Logout';
        $lines[] = '            </button>';
        $lines[] = '        </form>';
        $lines[] = '    </div>';
        $lines[] = '</nav>';
        $lines[] = '<div class="container py-5">';
        $lines[] = '    <div class="d-flex justify-content-between align-items-center mb-4">';
        $lines[] = '        <h4 class="fw-bold mb-0">Dashboard</h4>';
        $lines[] = "        <span class=\"text-muted small\">Welcome, {{ auth()->user()->name }}</span>";
        $lines[] = '    </div>';
        $lines[] = '    <div class="alert alert-success">';
        $lines[] = '        <i class="fas fa-check-circle me-2"></i> You are logged in successfully!';
        $lines[] = '    </div>';
        $lines[] = '    <div class="card shadow-sm">';
        $lines[] = '        <div class="card-body">';
        $lines[] = '            <h6 class="fw-semibold mb-3">Quick Actions</h6>';
        $lines[] = '            <p class="text-muted small">Your CRUD resources will appear here after generation.</p>';
        $lines[] = '        </div>';
        $lines[] = '    </div>';
        $lines[] = '</div>';
        $lines[] = '<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>';
        $lines[] = '</body>';
        $lines[] = '</html>';

        return implode("\n", $lines) . "\n";
    }

    // -------------------------------------------------------------------------

    protected function printNextSteps(): void
    {
        $this->newLine();
        $this->line('  <fg=yellow>Next steps:</>');
        $this->line('  1. Run migrations:');
        $this->line('     <fg=cyan>php artisan migrate</>');
        $this->newLine();
        $this->line('  2. Visit login page:');
        $this->line('     <fg=cyan>http://localhost/login</>');
        $this->newLine();
        $this->line('  3. Generate your first CRUD:');
        $this->line('     <fg=cyan>php artisan crud:generate Post --fields="title:string,body:text"</>');
        $this->newLine();
    }
}
