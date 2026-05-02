<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "edu_game");

if (!$conn) die("DB Connection failed");
if (!isset($_SESSION['user_id'])) { header("Location: index.html"); exit(); }

$assessment_id = $_GET['id'] ?? null;
if (!$assessment_id) die("No assessment selected");

/* GET ASSESSMENT */
$asmQuery = "SELECT * FROM assessments WHERE id=$assessment_id LIMIT 1";
$asmResult = mysqli_query($conn, $asmQuery);
$assessment = mysqli_fetch_assoc($asmResult);

/* GET QUESTIONS */
$q = "SELECT * FROM assessment_questions WHERE assessment_id=$assessment_id";
$questions = mysqli_query($conn, $q);
$questions_array = [];
while($row = mysqli_fetch_assoc($questions)) {
    $questions_array[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($assessment['title']); ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root {
            --sidebar-bg: #272424;
            --main-bg: #f4f7fe;
            --accent: #4e73df;
            --success: #1cc88a;
            --danger: #e74a3b;
        }

        body { background: var(--main-bg); font-family: 'Segoe UI', sans-serif; }
        
        .sidebar { 
            width: 260px; min-height: 100vh; background: var(--sidebar-bg); 
            color: #fff; padding: 20px; position: fixed; 
        }

        .main-content { margin-left: 260px; padding: 40px; }

        .quiz-card {
            border: none; border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            transition: 0.3s; margin-bottom: 20px;
        }

        .option-container {
            border: 1px solid #eee; border-radius: 10px;
            padding: 12px 15px; margin-bottom: 10px;
            cursor: pointer; transition: 0.2s;
        }

        .option-container:hover { background: #f8f9fa; border-color: var(--accent); }

        .correct-ans { background: #d1fae5 !important; border-color: var(--success) !important; color: #065f46; }
        .wrong-ans { background: #fee2e2 !important; border-color: var(--danger) !important; color: #991b1b; }

        #resultSection { display: none; }
        .score-display { font-size: 3rem; font-weight: 800; color: var(--accent); }
    </style>
</head>
<body>

<div class="d-flex">
    <!-- SIDEBAR (Theme consistency) -->
    <div class="sidebar">
        <h4 class="text-center fw-bold mb-4 mt-2">EduGame</h4>
        <div class="small text-muted mb-2">STUDENT MODE</div>
        <a href="student.php" class="text-white text-decoration-none d-block mb-3">
            <i class="bi bi-arrow-left-circle me-2"></i> Back to Dashboard
        </a>
        <hr class="opacity-25">
        <div class="p-3 bg-dark rounded text-center">
            <small class="text-muted d-block">Assessment</small>
            <span class="fw-bold"><?php echo htmlspecialchars($assessment['title']); ?></span>
        </div>
    </div>

    <div class="main-content w-100">
        <!-- SCORE HEADER (Initially Hidden) -->
        <div id="resultSection" class="card quiz-card p-4 text-center mb-5 border-bottom border-primary border-5">
            <h2 class="fw-bold">Assessment Completed!</h2>
            <div class="score-display" id="scoreValue">0/0</div>
            <p class="text-muted">Review your answers below.</p>
            <div>
                <button class="btn btn-outline-primary" onclick="location.href='student.php'">Return to Home</button>
            </div>
        </div>

        <form id="quizForm">
            <?php foreach($questions_array as $index => $row) { ?>
                <div class="card quiz-card p-4 mb-4" id="q_block_<?php echo $row['id']; ?>">
                    <div class="d-flex justify-content-between">
                        <span class="badge bg-light text-primary mb-2">Question <?php echo $index + 1; ?></span>
                        <span id="feedback_<?php echo $row['id']; ?>"></span>
                    </div>
                    <h5 class="fw-bold mb-4"><?php echo $row['question']; ?></h5>

                    <div class="options-list">
                        <?php foreach(['a' => 'A', 'b' => 'B', 'c' => 'C', 'd' => 'D'] as $key => $letter) { 
                            $optionText = $row['option_'.$key];
                            if(empty($optionText)) continue;
                        ?>
                            <label class="option-container d-block" id="label_<?php echo $row['id'].$letter; ?>">
                                <input type="radio" name="q<?php echo $row['id']; ?>" value="<?php echo $letter; ?>" class="me-2" required>
                                <strong><?php echo $letter; ?>.</strong> <?php echo htmlspecialchars($optionText); ?>
                            </label>
                        <?php } ?>
                    </div>
                </div>
            <?php } ?>

            <div class="text-end mb-5">
                <button type="submit" id="submitBtn" class="btn btn-primary px-5 py-3 shadow fw-bold" style="border-radius: 12px;">
                    Submit Assessment <i class="bi bi-send-fill ms-2"></i>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById("quizForm").addEventListener("submit", function(e){
    e.preventDefault();
    if(!confirm("Are you sure you want to submit?")) return;

    let formData = new FormData(this);
    let score = 0;
    let total = 0;

    // Correct Answers Map from PHP
    const answers = {
        <?php foreach($questions_array as $row) {
            echo $row['id'] . ": '" . $row['correct_answer'] . "',";
        } ?>
    };

    // Calculate score and show correct/wrong answers
    for (let id in answers) {
        total++;
        let correct = answers[id];
        let selected = formData.get("q" + id);
        let feedbackEl = document.getElementById("feedback_" + id);

        // Styling the labels
        if (selected === correct) {
            score++;
            document.getElementById("label_" + id + selected).classList.add("correct-ans");
            feedbackEl.innerHTML = '<i class="bi bi-check-circle-fill text-success"> Correct</i>';
        } else {
            if(selected) {
                document.getElementById("label_" + id + selected).classList.add("wrong-ans");
            }
            document.getElementById("label_" + id + correct).classList.add("correct-ans");
            feedbackEl.innerHTML = '<i class="bi bi-x-circle-fill text-danger"> Incorrect</i>';
        }
    }

    // Update UI to Results Mode
    document.getElementById("resultSection").style.display = "block";
    document.getElementById("scoreValue").innerText = score + " / " + total;
    document.getElementById("submitBtn").style.display = "none";
    
    // Disable all inputs
    document.querySelectorAll('input[type="radio"]').forEach(input => input.disabled = true);

    // Scroll to top to see score
    window.scrollTo({ top: 0, behavior: 'smooth' });

    // Save to Database
   // Make sure this part in take_assessment.php looks like this:
fetch("save_submission.php", {
    method: "POST",
    body: new URLSearchParams({
        assessment_id: "<?php echo $assessment_id; ?>", // Matches PHP $assessment_id
        score: score // Matches the JS variable 'score' calculated above
    })
})
.then(response => response.json())
.then(data => {
    if(data.success) {
        console.log("Saved! Submission ID: " + data.submission_id);
    } else {
        console.error("Save failed: " + data.error);
    }
}););

</script>

</body>
</html>