<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    /**
     * Rate limit settings
     */
    private int $maxAttempts = 5;      // tries
    private int $windowSec   = 300;    // 5 minutes
    private int $lockSec     = 300;    // lock time after reaching max

    public function login()
    {
        // If already logged in, go to correct area
        $user = session()->get('user');
        if ($user) {
            return $this->redirectByRole($user['role'] ?? 'Sales');
        }

        return view('auth/login');
    }

    public function attempt()
    {
        helper(['form', 'url']);

        // Rate limit check
        if ($this->isLocked()) {
            $remain = $this->lockRemainingSec();
            return redirect()->to('/login')
                ->with('error', 'Too many login attempts. Try again after ' . $remain . ' seconds.');
        }

        // Validate input
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required|min_length[3]|max_length[255]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->to('/login')
                ->with('error', 'Please enter valid email and password.')
                ->withInput();
        }

        $email    = trim((string) $this->request->getPost('email'));
        $password = (string) $this->request->getPost('password');

        $users = new UserModel();
        $user  = $users->getActiveByEmail($email);

        // User not found
        if (!$user) {
            $this->recordFailedAttempt();
            return redirect()->to('/login')
                ->with('error', 'Invalid email or password.')
                ->withInput();
        }

        // Plain password match (as requested)
        if ($password !== (string) $user['password']) {
            $this->recordFailedAttempt();
            return redirect()->to('/login')
                ->with('error', 'Invalid email or password.')
                ->withInput();
        }

        // SUCCESS: clear rate limit + regenerate session
        $this->clearAttempts();
        session()->regenerate(true);

        // Put minimal user data in session
        session()->set('user', [
            'id'      => (int) $user['id'],
            'role_id' => (int) $user['role_id'],
            'role'    => (string) ($user['role'] ?? 'Sales'), // Admin / Sales
            'name'    => (string) $user['name'],
            'email'   => (string) $user['email'],
        ]);

        return $this->redirectByRole((string) ($user['role'] ?? 'Sales'));
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('success', 'Logged out successfully.');
    }

    private function redirectByRole(string $role)
    {
        if ($role === 'Admin') {
            return redirect()->to('/admin/dashboard');
        }
        return redirect()->to('/pos');
    }

    // ---------------------------
    // Rate limit helpers (Session)
    // ---------------------------

    private function isLocked(): bool
    {
        $lockedUntil = (int) (session()->get('login_locked_until') ?? 0);
        return $lockedUntil > time();
    }

    private function lockRemainingSec(): int
    {
        $lockedUntil = (int) (session()->get('login_locked_until') ?? 0);
        $remain = $lockedUntil - time();
        return $remain > 0 ? $remain : 0;
    }

    private function recordFailedAttempt(): void
    {
        $now = time();

        $attempts = (array) (session()->get('login_attempts') ?? []);
        // keep attempts only inside window
        $attempts = array_values(array_filter($attempts, function ($ts) use ($now) {
            return ($now - (int) $ts) <= $this->windowSec;
        }));

        $attempts[] = $now;
        session()->set('login_attempts', $attempts);

        if (count($attempts) >= $this->maxAttempts) {
            session()->set('login_locked_until', $now + $this->lockSec);
        }
    }

    private function clearAttempts(): void
    {
        session()->remove('login_attempts');
        session()->remove('login_locked_until');
    }
}
