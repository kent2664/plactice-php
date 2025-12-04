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
        if($score >= 0 && $score <= 100){
            $quizScores[] = $score;
        }else {
            error_log( "score {$score} is out of the range");
        }
    }

    public function setLessonProgress(int $completedLessons, int $totalLessons): void{

        // if ($totalLessons <= 0) {
        //     $totalLessons = 0;
        // }

        $this->totalLessons = max(0,$totalLessons);
        // if($totalLessons > 0){

        // }
        // if($completedLessons > $totalLessons){

        //     $this->completedLessons = $totalLessons;

        // }
        $this->completedLessons = min($completedLessons,$totalLessons);


    }

    public function calculateFinalGrade(): float{
        $scores = $this->quizScores;
        $numScores = count($scores); //array count
        // $return = 0.0;

        if($numScores === 0 ){
            return 0.0;
        }

        // cals average
        $averageScore = 0.0;

        if ($numScores >= 4) {
            sort($scores);
            array_shift($scores); // delete first element

            $averageScore = array_sum($scores) / count($scores);
        }else{
            $averageScore = array_sum($scores) / $numScores;
        }

        //
        $completionPercentage = 0.0;

        if($this->totalLessons > 0){
            $completionPercentage = ($completedLessons / $totalLessons) * 100;
        }

        $finalGrade = ($averageScore * 0.7) + ($completionPercentage * 0.3);

        return $finalGrade;
    }

    public function getProgressLevel(): string {
        $grade = $this->calculateFinalGrade();

        if ($grade >= 85) {
            return "Advanced";
        } elseif ($grade >= 60) {
            return "Intermediate";
        } else {
            return "Beginner";
        }
    }

    public function getDashboard(): string {
        $finalGrade = $this->calculateFinalGrade();
        $level = $this->getProgressLevel();
        $formattedGrade = number_format($finalGrade, 1);

        return "Student Dashboard: {" . $this->get_name() . "}, Final Grade: {$formattedGrade}, Level: {$level}";
    }

}

class Instructor extends User {
    protected array $assignments = [];

     public function addAssignment(string $title, string $difficulty, int $estimatedMinutes, int $weekNumber): void{
        $validDifficulties = ["easy", "medium", "hard"];
        $isValidDifficulty = in_array(strtolower($difficulty), $validDifficulties, true);
        $isValidTime = $estimatedMinutes > 0;
        $isValidWeek = $weekNumber >= 1;

        if ($isValidDifficulty && $isValidTime && $isValidWeek) {
            $this->assignments[] = [
                'title' => $title,
                'difficulty' => strtolower($difficulty),
                'estimatedMinutes' => $estimatedMinutes,
                'weekNumber' => $weekNumber,
            ];
            // add array
        } else {
            error_log("Invalid assignment details for Instructor {$this->get_name()}. Not added.");
        }
     }

     public function calculateWeeklyWorkload(int $weekNumber): int{
        $totalMinuets = 0;
        foreach ($this->assignments as $assignment) {
            if ($assignment['weekNumber'] === $weekNumber) {
                $totalMinuets += $assignment['estimatedMinutes'];
            }
        }
        return $totalMinuets;
     }

      public function getWorkloadCategory(int $weekNumber): string{
        $minutes = $this->calculateWeeklyWorkload($weekNumber);

        if($minutes === 0){
            return "No workload";
        }elseif($minutes >= 1 && $minutes <= 120){
            return "Light workload";
        } elseif ($minutes >= 121 && $minutes <= 300) {
            return "Moderate workload";
        } else { // > 300 minutes
            return "Heavy workload";
        }

      }

      public function getDashboard(): string {
        // 例として週3のワークロードを使用
        $week = 3; 
        $totalMinutes = $this->calculateWeeklyWorkload($week);
        $category = $this->getWorkloadCategory($week);

        // $this->name は protected なのでアクセス可能
        return "Instructor Dashboard: {$this->get_name()}, Week {$week} workload: {$totalMinutes} minutes ({$category})";
    }


}

class Admin extends User {
    private int $securityIncidentsCount = 0;
    private bool $maintenanceModeEnabled = false;

    public function logSecurityEvent(string $eventType, int $severity): void{
        if ($severity >= 1 && $severity <= 5) {
            $this->securityIncidentsCount++;

            if ($severity >= 4) {
                $this->maintenanceModeEnabled = true;
            }
            $status = $this->maintenanceModeEnabled ? 'ON' : 'OFF';

            echo "Security event: {$eventType}, severity {$severity}. Incidents: {$this->securityIncidentsCount}. Maintenance: {$status}" . PHP_EOL;
        }

    }

    public function canAccessUserData(User $target): bool{
        
        if ($target instanceof Student || $target instanceof Instructor) {
            return true;
        }

        if ($target instanceof Admin) {
            return $this->securityIncidentsCount < 10 && $this->maintenanceModeEnabled === false;
        }
        return false;
    }

    public function isMaintenanceMode(): bool{
        return $this->maintenanceModeEnabled;
    }

    public function getDashboard(): string {
        $status = $this->maintenanceModeEnabled ? 'ON' : 'OFF';
        
        // $this->name は protected なのでアクセス可能
        return "Admin Dashboard: {$this->get_name()}, Incidents: {$this->securityIncidentsCount}, Maintenance: {$status}";
    }

}

// ---
// 5. アクセス修飾子の要件確認
// - private property: Student::$quizScores, Admin::$securityIncidentsCount など
// - protected property: User::$name, Instructor::$assignments など
// - public methods: 全ての操作メソッド
// - 不正なアクセス例 (コメントで示します):
/*
$student = new Student(1, "Alice", "alice@test.com");
// $student->quizScores = [100]; // エラー: Cannot access private property Student::$quizScores
// $admin->securityIncidentsCount = 5; // エラー: Cannot access private property Admin::$securityIncidentsCount
// $student->name = "New Name"; // エラー: Cannot access protected property User::$name
*/

// ---

// 6. Test script
echo "## ユーザーオブジェクトの作成とテスト ##" . PHP_EOL;
echo "-------------------------------------" . PHP_EOL;

// Student オブジェクトの作成とテスト
$student = new Student(101, "Alice Johnson", "alice@student.com");
$student->addQuizScore(90);
$student->addQuizScore(105); // 無効なスコア（無視される）
$student->addQuizScore(75);
$student->addQuizScore(88);
$student->addQuizScore(95); // 4つ以上のスコア（最低点75がドロップされるはず）
$student->setLessonProgress(12, 10); // completed > totalのエッジケースをテスト (12 -> 10に修正される)
echo "Student Alice Final Grade Test: " . $student->calculateFinalGrade() . PHP_EOL; 
// 期待される計算: (90+88+95)/3 * 0.7 + (10/10)*100 * 0.3 = 91.0 * 0.7 + 100 * 0.3 = 63.7 + 30.0 = 93.7

// Instructor オブジェクトの作成とテスト
$instructor = new Instructor(201, "Bob Smith", "bob@instructor.com");
$instructor->addAssignment("Intro", "easy", 60, 1);
$instructor->addAssignment("Midterm Prep", "medium", 150, 3);
$instructor->addAssignment("Final Project", "hard", 200, 3);
$instructor->addAssignment("Invalid Time", "easy", -10, 2); // 無効な時間（無視される）
$instructor->addAssignment("Invalid Difficulty", "super", 50, 4); // 無効な難易度（無視される）

echo "Instructor Bob Week 3 Workload: " . $instructor->calculateWeeklyWorkload(3) . " minutes" . PHP_EOL; // 150 + 200 = 350
echo "Instructor Bob Workload Category: " . $instructor->getWorkloadCategory(3) . PHP_EOL; // > 300 -> Heavy workload
echo "Instructor Bob Week 5 Workload: " . $instructor->calculateWeeklyWorkload(5) . " minutes" . PHP_EOL; // 0
echo "Instructor Bob Workload Category: " . $instructor->getWorkloadCategory(5) . PHP_EOL; // 0 -> No workload

// Admin オブジェクトの作成とテスト
$admin = new Admin(301, "Charlie Brown", "charlie@admin.com");
$admin->logSecurityEvent("Suspicious Login", 2); // severity 2 -> Incidents: 1, Maintenance: OFF
$admin->logSecurityEvent("SQL Injection", 4); // severity 4 -> Incidents: 2, Maintenance: ON
$admin->logSecurityEvent("DDoS Attack", 5); // severity 5 -> Incidents: 3, Maintenance: ON

echo PHP_EOL;

// ユーザー配列の作成
$users = [$student, $instructor, $admin];

echo "## ユーザー情報のループと表示 ##" . PHP_EOL;
echo "--------------------------------" . PHP_EOL;

foreach ($users as $user) {
    echo $user->getProfileInfo() . PHP_EOL;
    // getDashboard()のポリモーフィズムをテスト
    echo $user->getDashboard() . PHP_EOL . PHP_EOL;
}

// Adminのアクセスロジックの追加テスト
echo "## Admin アクセス権限テスト ##" . PHP_EOL;
echo "-------------------------------" . PHP_EOL;
$admin2 = new Admin(302, "David", "david@admin.com");

// メンテナンスモードONのAdmin
echo "Admin Charlie Access Student Alice: " . ($admin->canAccessUserData($student) ? "YES" : "NO") . PHP_EOL; // true
echo "Admin Charlie Access Admin David: " . ($admin->canAccessUserData($admin2) ? "YES" : "NO") . PHP_EOL; // false (Maintenance: ON)

// インシデントカウントを増やし、Adminがアクセスできない状態をテスト（10以上）
for ($i = 0; $i < 7; $i++) {
    $admin2->logSecurityEvent("Minor anomaly", 1); // Incidents: 7, Maintenance: OFF
} 
// $admin2は現在 Incidents: 7, Maintenance: OFF の状態
echo PHP_EOL;
$admin2->logSecurityEvent("Major breach", 4); // Incidents: 8, Maintenance: ON
$admin2->logSecurityEvent("Minor anomaly", 1); // Incidents: 9, Maintenance: ON
$admin2->logSecurityEvent("Minor anomaly", 1); // Incidents: 10, Maintenance: ON
echo PHP_EOL;

// インシデント数が10以上
echo "Admin David (Incidents: 10, Maintenance: ON) Access Admin Charlie: " . ($admin2->canAccessUserData($admin) ? "YES" : "NO") . PHP_EOL; // false (Incidents >= 10 AND Maintenance: ON)

?>