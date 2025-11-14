<?php

require_once __DIR__ . "/Model.php";

class Entry extends Model {

    private int $id;
    private int $userId;
    private string $rawText;
    private array $jsonResponse;
    private DateTime $entryDate;

    public function __construct(array $data) {
        $this->id = $data["id"] ?? null;
        $this->userId = $data["userId"] ?? null;
        $this->rawText = $data["rawText"] ?? "";
        $this->jsonResponse = isset($data["jsonResponse"]) ? json_decode($data["jsonResponse"], true) : [];
        $this->entryDate = isset($data["entryDate"]) ? new DateTime($data["entryDate"]) : new DateTime();
    }

    // Getters
    public function getId(): int {
        return $this->id;
    }

    public function getUserId(): int {
        return $this->userId;
    }

    public function getRawText(): string {
        return $this->rawText;
    }

    public function getJsonResponse(): array {
        return $this->jsonResponse;
    }

    public function getEntryDate(): DateTime {
        return $this->entryDate;
    }

    // Setters
    public function setId(int $id): void {
        $this->id = $id;
    }

    public function setUserId(int $userId): void {
        $this->userId = $userId;
    }

    public function setRawText(string $rawText): void {
        $this->rawText = $rawText;
    }

    public function setJsonResponse(array $jsonResponse): void {
        $this->jsonResponse = $jsonResponse;
    }

    public function setEntryDate(DateTime $entryDate): void {
        $this->entryDate = $entryDate;
    }

    public function toArray(): array {
        return [
            "id" => $this->id,
            "userId" => $this->userId,
            "rawText" => $this->rawText,
            "jsonResponse" => json_encode($this->jsonResponse),
            "entryDate" => $this->entryDate->format('Y-m-d'),
        ];
    }
}
