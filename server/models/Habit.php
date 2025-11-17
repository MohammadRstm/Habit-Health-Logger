<?php

require_once __DIR__ . "/Model.php";

class Habit extends Model {

    private ?int $id;
    private string $name;

    protected static string $table = "habits";

    public function __construct(array $data) {
        $this->id = $data["id"] ?? null;
        $this->name = $data["name"] ?? "";
    }

    // Getters
    public function getId(): ?int {
        return $this->id;
    }

    public function getName(): string {
        return $this->name;
    }

    // Setters
    public function setId(int $id): void {
        $this->id = $id;
    }

    public function setName(string $name): void {
        $this->name = $name;
    }

    // Convert object to array
    public function toArray(): array {
        return [
            "id"   => $this->id,
            "name" => $this->name,
        ];
    }
}

