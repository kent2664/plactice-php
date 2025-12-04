<?php 
class User{
    private $id;
    private $name;
    private $email;

    public function __construct(int $id, string $name, string $email){
        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
    }
    function get_id(){
        return $this->id;
    }
    function get_name(){
        return $this->name;
    }
    function get_email(){
         return $this->email;
    }

    public function getProfileInfo(): string{
        return "User: {" . $this->name . "} (" . $this->email . ")";
    }

    public function getDashboard(): string{
        return "Welcome to the platform.";
    }
}

class Student extends User{
    private $quizScores = [];
    private $completedLessons = 0;
    private $totalLessons = 0;

    public function addQuizScore(int $score): void{
        if($score > 0 && $score <= 100){
            $quizScores[] = $score;
        }else {
            echo "score is out of the range";
        }
    }

    public function setLessonProgress(int $completedLessons, int $totalLessons): void{

        if ($totalLessons <= 0) {
            $totalLessons = 0;
        }

        // if($totalLessons > 0){

        // }
        if($completedLessons > $totalLessons){

            $this->completedLessons = $totalLessons;

        }


    }

    public function calculateFinalGrade(): float{
        $return = 0.0;

        return $return;
    }
}

?>