<?php
/**
 * Class Auth
 * Mengelola autentikasi pengguna (login / logout / session)
 */
class Auth
{
    /** Daftar pengguna yang diizinkan (simulasi tanpa database) */
    private array $users = [
        'yogi setiawan' => [
            'password' => '1234567',
            'role'     => 'admin',
            'name'     => 'Yogi Setiawan',
            'email'    => 'yogi.setiawan@unsiq.ac.id',
            'avatar'   => 'YS',
        ],
    ];

    /**
     * Proses login pengguna
     */
    public function login(string $username, string $password): bool
    {
        $username = strtolower(trim($username));

        if (isset($this->users[$username])
            && $this->users[$username]['password'] === $password
        ) {
            $_SESSION[SESSION_KEY] = [
                'username'   => $username,
                'role'       => $this->users[$username]['role'],
                'name'       => $this->users[$username]['name'],
                'email'      => $this->users[$username]['email'],
                'avatar'     => $this->users[$username]['avatar'],
                'login_time' => time(),
            ];
            return true;
        }
        return false;
    }

    /** Logout – hapus session */
    public function logout(): void
    {
        unset($_SESSION[SESSION_KEY]);
        session_destroy();
    }

    /** Cek apakah pengguna sudah login */
    public function isLoggedIn(): bool
    {
        return isset($_SESSION[SESSION_KEY]);
    }

    /**
     * Ambil data pengguna yang sedang login
     */
    public function getCurrentUser(): ?array
    {
        return $_SESSION[SESSION_KEY] ?? null;
    }

    /** Ambil role pengguna */
    public function getRole(): string
    {
        return $_SESSION[SESSION_KEY]['role'] ?? '';
    }

    /** Cek apakah pengguna adalah admin */
    public function isAdmin(): bool
    {
        return $this->getRole() === 'admin';
    }
}
