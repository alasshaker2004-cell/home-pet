<?php
/**
 * Package: Entity
 * Class:   User
 *
 * Represents a system user (customer or administrator).
 * Maps to the "users" table in the database.
 */
class User
{
    private ?int $id = null;
    private string $fullName;
    private string $email;
    private string $phone;
    private string $address;
    private string $passwordHash;
    private string $role;
    private ?string $createdAt = null;

    public function __construct(string $fullName, string $email, string $phone, string $address,
                                string $passwordHash, string $role = 'customer')
    {
        $this->fullName = $fullName;
        $this->email = strtolower($email);
        $this->phone = $phone;
        $this->address = $address;
        $this->passwordHash = $passwordHash;
        $this->role = $role;
    }

    /**
     * Inserts the user into the database and returns the new id.
     */
    public function save(): int
    {
        $db = Database::getInstance();
        $db->query(
            'INSERT INTO users (full_name, email, phone, address, password_hash, role)
             VALUES (:name, :email, :phone, :address, :hash, :role)',
            [
                ':name'    => $this->fullName,
                ':email'   => $this->email,
                ':phone'   => $this->phone,
                ':address' => $this->address,
                ':hash'    => $this->passwordHash,
                ':role'    => $this->role,
            ]
        );
        $this->id = $db->lastInsertId();
        return $this->id;
    }

    /**
     * Finds a user by email. Returns null if no user has this email.
     */
    public static function findByEmail(string $email): ?User
    {
        $row = Database::getInstance()
            ->query('SELECT * FROM users WHERE email = :email', [':email' => strtolower(trim($email))])
            ->fetch();
        return $row ? self::fromRow($row) : null;
    }

    /**
     * Finds a user by id. Returns null if not found.
     */
    public static function findById(int $id): ?User
    {
        $row = Database::getInstance()
            ->query('SELECT * FROM users WHERE id = :id', [':id' => $id])
            ->fetch();
        return $row ? self::fromRow($row) : null;
    }

    /**
     * Builds a User object from a database row.
     */
    private static function fromRow(array $row): User
    {
        $user = new User($row['full_name'], $row['email'], $row['phone'], $row['address'],
                         $row['password_hash'], $row['role']);
        $user->id = (int) $row['id'];
        $user->createdAt = $row['created_at'] ?? null;
        return $user;
    }

    // ----- Getters -----
    public function getId(): ?int { return $this->id; }
    public function getFullName(): string { return $this->fullName; }
    public function getEmail(): string { return $this->email; }
    public function getPhone(): string { return $this->phone; }
    public function getAddress(): string { return $this->address; }
    public function getPasswordHash(): string { return $this->passwordHash; }
    public function getRole(): string { return $this->role; }
    public function getCreatedAt(): ?string { return $this->createdAt; }
}
