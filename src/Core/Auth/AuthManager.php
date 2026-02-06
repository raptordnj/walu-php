<?php

declare(strict_types=1);

namespace Walu\Core\Auth;

use DateTimeInterface;
use RuntimeException;
use Walu\Core\Config;
use Walu\Core\Database;
use Walu\Core\Session\SessionManager;

final class AuthManager
{
    private ?array $cachedUser = null;
    private bool $userLoaded = false;
    private ?array $currentToken = null;

    public function __construct(
        private Config $config,
        private Database $database,
        private SessionManager $sessions
    ) {
    }

    public function user(): ?array
    {
        if ($this->userLoaded) {
            return $this->cachedUser;
        }

        $this->userLoaded = true;
        $id = $this->sessionId();
        if ($id === null) {
            return null;
        }

        $user = $this->findUserById($id);
        $this->cachedUser = $user;
        return $user;
    }

    public function id(): int|string|null
    {
        $user = $this->user();
        return $user['id'] ?? null;
    }

    public function check(): bool
    {
        return $this->user() !== null;
    }

    public function guard(?string $name = null): self
    {
        return $this;
    }

    public function guest(): bool
    {
        return ! $this->check();
    }

    public function attempt(string $email, string $password): bool
    {
        $user = $this->findUserByEmail($email);
        if (! $user) {
            return false;
        }

        if (! password_verify($password, (string) ($user['password'] ?? ''))) {
            return false;
        }

        $this->login($user);
        return true;
    }

    public function login(array $user): void
    {
        if (! isset($user['id'])) {
            throw new RuntimeException('User id missing.');
        }

        $this->startSession();
        $_SESSION[$this->sessionKey()] = $user['id'];
        $this->cachedUser = $user;
        $this->userLoaded = true;
    }

    public function loginId(int|string $id): void
    {
        $this->startSession();
        $_SESSION[$this->sessionKey()] = $id;
        $this->cachedUser = null;
        $this->userLoaded = false;
    }

    public function loginUsingId(int|string $id): void
    {
        $this->loginId($id);
    }

    public function logout(): void
    {
        $this->startSession();
        unset($_SESSION[$this->sessionKey()]);
        $this->cachedUser = null;
        $this->userLoaded = false;
    }

    public function setUser(?array $user, ?array $token = null): void
    {
        $this->cachedUser = $user;
        $this->currentToken = $token;
        $this->userLoaded = true;
    }

    public function token(): ?array
    {
        return $this->currentToken;
    }

    /**
     * @param array<int, string> $abilities
     */
    public function createToken(int|string $userId, string $name = 'token', array $abilities = ['*'], ?DateTimeInterface $expiresAt = null): string
    {
        $token = bin2hex(random_bytes(32));
        $hash = hash($this->tokenHashAlgo(), $token);

        $sql = 'INSERT INTO ' . $this->quote($this->tokensTable())
            . ' (user_id, name, token, abilities, last_used_at, expires_at, created_at, updated_at)'
            . ' VALUES (:user_id, :name, :token, :abilities, NULL, :expires_at, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP)';

        $stmt = $this->database->pdo()->prepare($sql);
        $stmt->execute([
            'user_id' => $userId,
            'name' => $name,
            'token' => $hash,
            'abilities' => json_encode($abilities, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'expires_at' => $expiresAt?->format('Y-m-d H:i:s'),
        ]);

        $id = (int) $this->database->pdo()->lastInsertId();
        return $id . '|' . $token;
    }

    /**
     * @return array{user: array, token: array}|null
     */
    public function userFromToken(string $plainToken): ?array
    {
        $tokenId = null;
        $tokenValue = $plainToken;

        if (str_contains($plainToken, '|')) {
            [$tokenId, $tokenValue] = explode('|', $plainToken, 2);
        }

        $hash = hash($this->tokenHashAlgo(), $tokenValue);
        $sql = 'SELECT * FROM ' . $this->quote($this->tokensTable()) . ' WHERE token = :token';
        $params = ['token' => $hash];

        if ($tokenId !== null && ctype_digit((string) $tokenId)) {
            $sql .= ' AND id = :id';
            $params['id'] = (int) $tokenId;
        }

        $stmt = $this->database->pdo()->prepare($sql . ' LIMIT 1');
        $stmt->execute($params);
        $token = $stmt->fetch(\PDO::FETCH_ASSOC) ?: null;

        if (! $token) {
            return null;
        }

        if (! empty($token['expires_at']) && strtotime((string) $token['expires_at']) < time()) {
            return null;
        }

        $user = $this->findUserById($token['user_id'] ?? null);
        if (! $user) {
            return null;
        }

        $this->touchToken((int) $token['id']);

        return [
            'user' => $user,
            'token' => $token,
        ];
    }

    public function tokenCan(string $ability): bool
    {
        if (! $this->currentToken) {
            return false;
        }

        $abilities = $this->tokenAbilities($this->currentToken);
        if (in_array('*', $abilities, true)) {
            return true;
        }

        return in_array($ability, $abilities, true);
    }

    private function tokenAbilities(array $token): array
    {
        $raw = $token[$this->tokenAbilitiesKey()] ?? '[]';
        $decoded = json_decode((string) $raw, true);
        return is_array($decoded) ? $decoded : [];
    }

    private function touchToken(int $tokenId): void
    {
        $sql = 'UPDATE ' . $this->quote($this->tokensTable())
            . ' SET last_used_at = CURRENT_TIMESTAMP WHERE id = :id';
        $stmt = $this->database->pdo()->prepare($sql);
        $stmt->execute(['id' => $tokenId]);
    }

    private function findUserById(int|string|null $id): ?array
    {
        if ($id === null) {
            return null;
        }

        $stmt = $this->database->pdo()->prepare('SELECT * FROM users WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(\PDO::FETCH_ASSOC) ?: null;
    }

    private function findUserByEmail(string $email): ?array
    {
        $stmt = $this->database->pdo()->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        return $stmt->fetch(\PDO::FETCH_ASSOC) ?: null;
    }

    private function sessionId(): int|string|null
    {
        $this->startSession();
        return $_SESSION[$this->sessionKey()] ?? null;
    }

    private function sessionKey(): string
    {
        return (string) $this->config->get('auth.session.key', 'auth_user_id');
    }

    private function tokensTable(): string
    {
        return (string) $this->config->get('auth.tokens.table', 'personal_access_tokens');
    }

    private function tokenHashAlgo(): string
    {
        return (string) $this->config->get('auth.tokens.hash', 'sha256');
    }

    private function tokenAbilitiesKey(): string
    {
        return (string) $this->config->get('auth.tokens.abilities_key', 'abilities');
    }

    private function startSession(): void
    {
        if (PHP_SAPI === 'cli') {
            return;
        }

        $this->sessions->start();
    }

    private function quote(string $identifier): string
    {
        $driver = $this->database->pdo()->getAttribute(\PDO::ATTR_DRIVER_NAME);
        $quote = $driver === 'mysql' ? '`' : '"';
        return $quote . str_replace($quote, $quote . $quote, $identifier) . $quote;
    }
}
