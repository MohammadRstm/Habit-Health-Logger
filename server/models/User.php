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
        $this->id = $data["id"] ?? null;
        $this->firstName = $data["firstName"] ?? "";
        $this->lastName = $data["lastName"] ?? "";
        $this->role_id = $data["role_id"] ?? 2;// user
        $this->birthDate = new DateTime($data["birth_date"]) ?? new DateTime();
        $this->email = $data["email"] ?? "";
        $this->password = $data["password"] ?? "";
    }

    // Getters
    public function getId(): ?int {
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


    public static function findByEmail($connection , $email){
        $sql = "SELECT * FROM users WHERE email = ?";
        $query = $connection->prepare($sql);
        $query->bind_param("s" , $email);

        $query->execute();

        $result = $query->get_result();
        if($result->num_rows === 1){
            return $result->fetch_assoc();
        }else{
            return null;// not found or multiple records of same email (should be impossible)
        }
    }

    public function save(mysqli $connection){
        $objectData = [
            "first_name" => $this->getFirstName(),
            "last_name"  => $this->getLastName(),
            "email"     => $this->getEmail(),
            "password"  => $this->getPassword(),
            "birth_date" => $this->getBirthDate()->format('Y-m-d'), // convert DateTime to string
            "role_id"   => $this->getRoleId()
        ];
            $updatedAttr = [];
            foreach($objectData as $key => $value){
                if($key === 'id') continue;// skip id
                $updatedAttr[$key] = $value;
            }
            if($this->getId() !== null || !empty($this->getId())){// update (already in db)
                echo $this->getId();
                return static::update($connection , $updatedAttr ,$this->getId());
            }else{// Insert
                $this->setId(static::create($connection , $updatedAttr));
                return $this->getId();
            }
    }

    public static function findAllNonAdminUsers($conn){
        $sql = "SELECT * FROM users WHERE role_id = 2";// only get normal users
        $query = $conn->prepare($sql);
        $query->execute();

        $users = [];
        $result = $query->get_result();
        while($row = $result->fetch_assoc()){
            $users[] = $row;
        }
        return $users;
    }

    public static function getLogDetails($conn , $logId){
        $sql = "SELECT * FROM entries e JOIN entry_details ed on e.entry_details_id = ed.id WHERE e.id = ?";
        $query = $conn->prepare($sql);
        $query->bind_param("i" , $logId);
        $query->execute();

        $result = $query->get_result();
        if($result -> num_rows > 1) throw new Exception("Something went wrong");
        return $result->fetch_assoc();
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
