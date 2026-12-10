
<?php
class UserModel
{
    private int $id = 0;
    private string $username = '';
    private string $email = '';
    private string $password = '';
    private int $roleId = 2;
    private string $createdAt = '';
    private ?string $profilePicture = null;
    private bool $isBanned = false;

    public function __construct() {}

    public function getId(): int { return $this->id; }
    public function getUsername(): string { return $this->username; }
    public function getEmail(): string { return $this->email; }
    public function getPassword(): string { return $this->password; }
    public function getRoleId(): int { return $this->roleId; }
    public function getCreatedAt(): string { return $this->createdAt; }
    public function getProfilePicture(): ?string { return $this->profilePicture; }
    public function isBanned(): bool { return $this->isBanned; }

    public function setId(int $id): void { $this->id = $id; }
    public function setUsername(string $username): void { $this->username = $username; }
    public function setEmail(string $email): void { $this->email = $email; }
    public function setPassword(string $password): void { $this->password = $password; }
    public function setRoleId(int $roleId): void { $this->roleId = $roleId; }
    public function setCreatedAt(string $createdAt): void { $this->createdAt = $createdAt; }
    public function setProfilePicture(?string $profilePicture): void { $this->profilePicture = $profilePicture; }
    public function setIsBanned(bool $isBanned): void { $this->isBanned = $isBanned; }

    public static function fromArray(array $row): self
    {
        $user = new self();

        $user->setId((int) $row['id']);
        $user->setUsername($row['username']);
        $user->setEmail($row['email']);
        $user->setPassword($row['password']);
        $user->setRoleId((int) $row['role_id']);
        $user->setCreatedAt($row['created_at']);
        $user->setProfilePicture($row['profile_picture'] ?? null);
        $user->setIsBanned((bool) ($row['is_banned'] ?? 0));

        return $user;
    }
}
