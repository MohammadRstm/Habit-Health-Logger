<?php

require_once __DIR__ . "/Model.php";

class Entry extends Model {

    private int $id;
    private int $userId;
    private string $rawText;
    private int $entryDetailsId;
    private DateTime $entryDate;

    protected static string $table = "entries";

    public function __construct(array $data) {
        $this->id = $data["id"] ?? null;
        $this->userId = $data["userId"] ?? null;
        $this->rawText = $data["rawText"] ?? "";
        $this->entryDetailsId = $data["entryDetailsId"] ?? null;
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

    public function getentryDetailsId(){
        return $this->entryDetailsId;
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

    public function setEntryDetailsId(int $entryDetailsId): void {
        $this->entryDetailsId = $entryDetailsId;
    }

    public function setEntryDate(DateTime $entryDate): void {
        $this->entryDate = $entryDate;
    }

    // finds all logs related to a specific user
    public static function findAllByUserId($connection , $userId){
        $sql = "SELECT * FROM entries WHERE user_id = ?";
        $query = $connection->prepare($sql);
        $query->bind_param("i" , $userId);

        $query->execute();
        $results = $query->get_result();
        $logs = [];
        while($row = $results->fetch_assoc()){
            $logs[] = $row;
        }
        return $logs;
    }

    public static function getWeeklyLogs(mysqli $connection , $userId){
        // gets all records
        // we need to get all records between today & last monday
        $today = date('Y-m-d');  // example: 2025-11-15

        // get last Monday - can be the same as today if today is monday - fine
        $lastMonday = date('Y-m-d', strtotime('monday this week')); 

        $sql = "SELECT *
                FROM users u
                JOIN entries e ON u.id = e.user_id
                JOIN entry_details ed ON ed.id = e.entry_details_id
                WHERE u.id = ?
                AND e.entry_date BETWEEN ? AND ?
                ";
        $query = $connection->prepare($sql);
        $query->bind_param("iss" , $userId , $lastMonday , $today);

        $query->execute();
        $result = $query->get_result();

        $currentWeekLogs = [];
        while($row = $result->fetch_assoc()){
            $currentWeekLogs[] = $row;
        }

        if(empty($currentWeekLogs)){
            return [];
        }else{
            return $currentWeekLogs;
        }
    }

    public static function getAllLogsByUserId($conn , $userId){
        $sql = "SELECT * FROM entries WHERE user_id = ? ORDER BY entry_date DESC";
        $query = $conn->prepare($sql);
        $query->bind_param("i" , $userId);
        $query->execute();

        $results = $query->get_result();
        $userLogs = [];
        while($row = $results->fetch_assoc()){
            $userLogs[] = $row;
        }
        if(empty($userLogs)){
            return [];
        }
        return $userLogs;
    }

    public function toArray(): array {
        return [
            "id" => $this->id,
            "userId" => $this->userId,
            "rawText" => $this->rawText,
            "entryDetailsId" => $this->entryDetailsId,
            "entryDate" => $this->entryDate->format('Y-m-d'),
        ];
    }


}
