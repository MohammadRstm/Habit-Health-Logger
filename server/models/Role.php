<?php
require_once __DIR__ ."/Model.php";

class Role extends Model{
    private ?int $id = null;
    private string $title;

    public function __construct($data){
        $this->id = $data["id"] ?? null;
        $this->title = $data["title"] ?? 'user';
    }

    public function getId():int{
        return $this->id;
    }

    public function setId($id):void{
        $this->id = $id;
    }

    public function setTitle($title):void{
        $this->title = $title;
    }

    public function getTitle():string{
        return $this->title;
    }

    public function toArray():array{
        return[
            "id" => $this->id,
            "title" => $this->title
        ];
    }
    
}