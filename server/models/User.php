<?php

require_once __DIR__ . "/Model.php";

class User extends Model {

    private ?int $id = null;
    private string $firstName;
    private string $lastName;
    private int $role_id;
    private DateTime $birthDate;
    private string $email;
    private string $password;

    protected static string $table = "users";

    public function __construct(array $data) {
        $this->id = $data["id"] ?? 0;
        $this->firstName = $data["firstName"] ?? "";
        $this->lastName = $data["lastName"] ?? "";
        $this->role_id = $data["role_id"] ?? 0;
        $this->birthDate = $data["birthDate"] ?? new DateTime();
        $this->email = $data["email"] ?? "";
        $this->password = $data["password"] ?? "";
    }

    // Getters
    public function getId(): int {
        return $this->id;
    }

    public function getFirstName(): string {
        return $this->firstName;
    }

    public function getLastName(): string {
        return $this->lastName;
    }

    public function getRoleId(): int {
        return $this->role_id;
    }

    public function getBirthDate(): DateTime {
        return $this->birthDate;
    }

    public function getEmail(): string {
        return $this->email;
    }

    public function getPassword(): string {
        return $this->password;
    }

    // Setters
    public function setId(int $id): void {
        $this->id = $id;
    }

    public function setFirstName(string $firstName): void {
        $this->firstName = $firstName;
    }

    public function setLastName(string $lastName): void {
        $this->lastName = $lastName;
    }

    public function setRoleId(int $role_id): void {
        $this->role_id = $role_id;
    }

    public function setBirthDate(DateTime $birthDate): void {
        $this->birthDate = $birthDate;
    }

    public function setEmail(string $email): void {
        $this->email = $email;
    }

    public function setPassword(string $password): void {
        $this->password = $password;
    }

    public function toArray(): array {
        return [
            "id" => $this->id,
            "role_id" => $this->role_id,
            "firstName" => $this->firstName,
            "lastName" => $this->lastName,
            "birthDate" => $this->birthDate->format('Y-m-d'),
            "email" => $this->email,
            "password" => $this->password,
        ];
    }
}
