<?php
/**
 * Package: DataAccess
 * Class:   Database
 *
 * Creates ONE shared PDO connection to the database (Singleton pattern)
 * and executes prepared SQL statements for the entity classes.
 */
class Database
{
    /** @var Database|null The single shared instance. */
    private static ?Database $instance = null;

    /** @var PDO The PDO connection object. */
    private PDO $connection;

    /**
     * Private constructor: use Database::getInstance() instead of "new".
     */
    private function __construct()
    {
        $this->connection = new PDO(DB_DSN, DB_USER, DB_PASSWORD, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // throw exceptions on errors
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // return associative arrays
            PDO::ATTR_EMULATE_PREPARES   => false,                  // real prepared statements
        ]);
    }

    /**
     * Returns the single Database instance (creates it the first time).
     */
    public static function getInstance(): Database
    {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    /**
     * Runs an SQL statement with parameters using a prepared statement.
     * This protects the system from SQL injection.
     *
     * @param string $sql    SQL with named placeholders, e.g. "WHERE email = :email"
     * @param array  $params Values for the placeholders
     */
    public function query(string $sql, array $params = []): PDOStatement
    {
        $statement = $this->connection->prepare($sql);
        $statement->execute($params);
        return $statement;
    }

    /**
     * Returns the id of the last inserted row.
     */
    public function lastInsertId(): int
    {
        return (int) $this->connection->lastInsertId();
    }

    /**
     * Gives direct access to PDO (used only by the unit tests to create tables).
     */
    public function getConnection(): PDO
    {
        return $this->connection;
    }
}
