<?php

require_once __DIR__ . "/Model.php";

class UserHabit extends Model{

    private int $user_id;

    private int $habit_id;

    private int $activated;

    protected string $table = 'user_habits';

    public function __constructor($habitInfo){
        $this->user_id = $habitInfo["user_id"] ?? null;
        $this->habit_id = $habitInfo["habit_id"] ?? null;
        $this->activated = $habitInfo["activated"] ?? 1;
    }



    // setters
    public function setUserId($userId){
        $this->user_id = $userId;
    }

    public function setHabitId($habitId){
        $this->habit_id = $habitId;
    }

    public function setActivated($activated){
        $this->activated = $activated;
    }

    // getters
    public function getUserId(){
        return $this->user_id;
    }

    public function getHabitId(){
        return $this->habit_id;
    }

    public function getActivated(){
        return $this->activated;
    }

    public static function findAllByUserId($conn , $userId){
        $sql = "SELECT *
                FROM users u
                JOIN user_habits uh ON u.id = uh.user_id
                JOIN habits h ON h.id = uh.habit_id
                WHERE u.id = ? and uh.activated = 1 
            ";
        $query = $conn->prepare($sql);
        $query->bind_param("i" , $userId);
        $query->execute();

        $results = $query->get_result();
        $user_habits = [];
        while($row = $results->fetch_assoc()){
            $user_habits[] = $row;
        }

        return $user_habits;
    }

    public static function updateUserHabits($conn , $userId , $habitId ,$points){
        $sql = 'UPDATE user_habits uh
                SET points = uh.points + ?
                WHERE uh.user_id = ? AND uh.habit_id = ?';
        $query = $conn->prepare($sql);
        $query->bind_param("iii" ,$points , $userId , $habitId);
        $query->execute();
    }

    public function toArray(){
        return [
            "user_id" => $this->user_id,
            "habit_id" => $this->habit_id,
            "activated" => $this->activated
        ];
    }

}