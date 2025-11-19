<?php

require_once __DIR__ . "/Model.php";

class EntryDetails extends Model {

    private ?int $id;
    private ?int $entryId;

    // Sleep metrics
    private ?int $sleepDurationMinutes;

    // Movement / Exercise
    private ?int $exerciseDurationMinutes;
    private ?string $exerciseType;
    private ?int $steps;

    // Nutrition
    private ?int $mealsCount;
    private ?int $waterMl;
    private ?int $estimatedCalories;
    private ?array $foodItems;
    private ?int $coffeeCount;
    private ?int $energyDrinksCount;
    private ?int $caffeineMgEstimate;

    // Emotional
    private ?string $mood;
    private ?int $stressLevel;
    private ?string $notes;

    // Productivity
    private ?int $screenTimeMinutes;
    private ?int $studyMinutes;
    private ?int $workMinutes;
    private ?array $customHabits;

    // Alcohol / Smoking
    private ?int $alcoholMl;
    private ?int $cigarettesCount;

    private ?DateTime $createdAt;
    private ?DateTime $updatedAt;

    protected static string $table = "entry_details";   

    public function __construct(array $data) {
        $this->id = $data['id'] ?? null;
        $this->entryId = $data['entry_id'] ?? null;

        $this->sleepDurationMinutes = $data['sleep_duration_minutes'] ?? null;

        $this->exerciseDurationMinutes = $data['exercise_duration_minutes'] ?? null;
        $this->exerciseType = $data['exercise_type'] ?? null;
        $this->steps = $data['steps'] ?? null;

        $this->mealsCount = $data['meals_count'] ?? null;
        $this->waterMl = $data['water_ml'] ?? null;
        $this->estimatedCalories = $data['estimated_calories'] ?? null;
        $this->foodItems = $data['food_items'] ?? [];
        $this->coffeeCount = $data['coffee_count'] ?? null;
        $this->energyDrinksCount = $data['energy_drinks_count'] ?? null;
        $this->caffeineMgEstimate = $data['caffeine_mg_estimate'] ?? null;

        $this->mood = $data['mood'] ?? null;
        $this->stressLevel = $data['stress_level'] ?? null;
        $this->notes = $data['notes'] ?? null;

        $this->screenTimeMinutes = $data['screen_time_minutes'] ?? null;
        $this->studyMinutes = $data['study_minutes'] ?? null;
        $this->workMinutes = $data['work_minutes'] ?? null;
        $this->customHabits = $data['custom_habits'] ?? [];

        $this->alcoholMl = $data['alcohol_ml'] ?? null;
        $this->cigarettesCount = $data['cigarettes_count'] ?? null;

        $this->createdAt = isset($data['created_at']) ? new DateTime($data['created_at']) : new DateTime();
        $this->updatedAt = isset($data['updated_at']) ? new DateTime($data['updated_at']) : new DateTime();
    }

    // Getters and setters (only a few shown, add the rest as needed)
    public function getId(): ?int { return $this->id; }
    public function getEntryId(): ?int { return $this->entryId; }
    public function getSleepDurationMinutes(): ?int { return $this->sleepDurationMinutes; }
    public function getExerciseDurationMinutes(): ?int { return $this->exerciseDurationMinutes; }
    public function getExerciseType(): ?string { return $this->exerciseType; }
    public function getSteps(): ?int { return $this->steps; }
    public function getFoodItems(): array { return $this->foodItems; }
    public function getCustomHabits(): array { return $this->customHabits; }
    public function getCreatedAt(): ?DateTime { return $this->createdAt; }
    public function getUpdatedAt(): ?DateTime { return $this->updatedAt; }

    // Setters
    public function setId(int $id): void { $this->id = $id; }
    public function setEntryId(int $entryId): void { $this->entryId = $entryId; }
    public function setSleepDurationMinutes(?int $minutes): void { $this->sleepDurationMinutes = $minutes; }
    public function setExerciseDurationMinutes(?int $minutes): void { $this->exerciseDurationMinutes = $minutes; }
    public function setExerciseType(?string $type): void { $this->exerciseType = $type; }
    public function setSteps(?int $steps): void { $this->steps = $steps; }
    public function setFoodItems(array $items): void { $this->foodItems = $items; }
    public function setCustomHabits(array $habits): void { $this->customHabits = $habits; }

    public static function deleteByEntryId($conn , $entryId){
        $sql = "DELETE FROM entry_details WHERE id IN ( SELECT entry_details_id FROM entries WHERE id = ?)";
        $query = $conn->prepare($sql);
        $query->bind_param("i" , $entryId);
        if(!$query->execute()){
            throw new Exception("Failed to execute delete entry details");
        }
    }

    public function toArray(): array {
        return [
            'id' => $this->id,
            'entry_id' => $this->entryId,
            'sleep_duration_minutes' => $this->sleepDurationMinutes,
            'exercise_duration_minutes' => $this->exerciseDurationMinutes,
            'exercise_type' => $this->exerciseType,
            'steps' => $this->steps,
            'meals_count' => $this->mealsCount,
            'water_ml' => $this->waterMl,
            'estimated_calories' => $this->estimatedCalories,
            'food_items' => json_encode($this->foodItems),
            'coffee_count' => $this->coffeeCount,
            'energy_drinks_count' => $this->energyDrinksCount,
            'caffeine_mg_estimate' => $this->caffeineMgEstimate,
            'mood' => $this->mood,
            'stress_level' => $this->stressLevel,
            'notes' => $this->notes,
            'screen_time_minutes' => $this->screenTimeMinutes,
            'study_minutes' => $this->studyMinutes,
            'work_minutes' => $this->workMinutes,
            'custom_habits' => json_encode($this->customHabits),
            'alcohol_ml' => $this->alcoholMl,
            'cigarettes_count' => $this->cigarettesCount,
            'created_at' => $this->createdAt->format('Y-m-d H:i:s'),
            'updated_at' => $this->updatedAt->format('Y-m-d H:i:s'),
        ];
    }
}



