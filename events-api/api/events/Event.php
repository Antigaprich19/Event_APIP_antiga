<?php
class Event {
    private $conn;
    private $table = "events";

    public $id;
    public $title;
    public $description;
    public $date;
    public $time;
    public $location;
    public $organizer;
    public $category;
    public $status;
    public $created_at;

    public function __construct($db) { $this->conn = $db; }

    public function readAll() {
        $stmt = $this->conn->prepare("SELECT * FROM " . $this->table . " ORDER BY date ASC, time ASC");
        $stmt->execute();
        return $stmt;
    }

    public function readOne() {
        $stmt = $this->conn->prepare("SELECT * FROM " . $this->table . " WHERE id = ? LIMIT 1");
        $stmt->bindParam(1, $this->id);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $this->title       = $row["title"];
            $this->description = $row["description"];
            $this->date        = $row["date"];
            $this->time        = $row["time"];
            $this->location    = $row["location"];
            $this->organizer   = $row["organizer"];
            $this->category    = $row["category"];
            $this->status      = $row["status"];
            return true;
        }
        return false;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table . "
                  (title, description, date, time, location, organizer, category, status)
                  VALUES (:title, :description, :date, :time, :location, :organizer, :category, :status)";
        $stmt = $this->conn->prepare($query);

        $this->title       = htmlspecialchars(strip_tags($this->title));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->date        = htmlspecialchars(strip_tags($this->date));
        $this->time        = htmlspecialchars(strip_tags($this->time));
        $this->location    = htmlspecialchars(strip_tags($this->location));
        $this->organizer   = htmlspecialchars(strip_tags($this->organizer));
        $this->category    = htmlspecialchars(strip_tags($this->category));
        $this->status      = htmlspecialchars(strip_tags($this->status));

        $stmt->bindParam(":title",       $this->title);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":date",        $this->date);
        $stmt->bindParam(":time",        $this->time);
        $stmt->bindParam(":location",    $this->location);
        $stmt->bindParam(":organizer",   $this->organizer);
        $stmt->bindParam(":category",    $this->category);
        $stmt->bindParam(":status",      $this->status);

        if ($stmt->execute()) { $this->id = $this->conn->lastInsertId(); return true; }
        return false;
    }

    public function update() {
        $query = "UPDATE " . $this->table . "
                  SET title=:title, description=:description, date=:date, time=:time,
                      location=:location, organizer=:organizer, category=:category, status=:status
                  WHERE id=:id";
        $stmt = $this->conn->prepare($query);

        $this->title       = htmlspecialchars(strip_tags($this->title));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->date        = htmlspecialchars(strip_tags($this->date));
        $this->time        = htmlspecialchars(strip_tags($this->time));
        $this->location    = htmlspecialchars(strip_tags($this->location));
        $this->organizer   = htmlspecialchars(strip_tags($this->organizer));
        $this->category    = htmlspecialchars(strip_tags($this->category));
        $this->status      = htmlspecialchars(strip_tags($this->status));
        $this->id          = htmlspecialchars(strip_tags($this->id));

        $stmt->bindParam(":title",       $this->title);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":date",        $this->date);
        $stmt->bindParam(":time",        $this->time);
        $stmt->bindParam(":location",    $this->location);
        $stmt->bindParam(":organizer",   $this->organizer);
        $stmt->bindParam(":category",    $this->category);
        $stmt->bindParam(":status",      $this->status);
        $stmt->bindParam(":id",          $this->id);

        if ($stmt->execute()) return true;
        return false;
    }

    public function delete() {
        $stmt = $this->conn->prepare("DELETE FROM " . $this->table . " WHERE id = :id");
        $this->id = htmlspecialchars(strip_tags($this->id));
        $stmt->bindParam(":id", $this->id);
        if ($stmt->execute()) return true;
        return false;
    }
}
?>
