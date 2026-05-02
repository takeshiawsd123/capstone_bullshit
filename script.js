let roomCode = "";
let questions = [];
let current = 0;
let score = 0;

// CREATE ROOM
function createRoom() {
    let name = document.getElementById("teacherName").value.trim();

    if (!name) {
        showError();
        return;
    }

    fetch("create_room.php", {
        method: "POST",
        headers: {"Content-Type": "application/x-www-form-urlencoded"},
        body: "name=" + name
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            roomCode = data.room_code;
            localStorage.setItem("roomCode", roomCode);
            document.getElementById("roomCode").innerText = "Room Code: " + roomCode;
        } else {
            showError();
        }
    });
}

// ADD QUESTION
function addQuestion() {
    let roomCode = localStorage.getItem("roomCode");

    let q = document.getElementById("question").value.trim();
    let a = document.getElementById("a").value.trim();
    let b = document.getElementById("b").value.trim();
    let c = document.getElementById("c").value.trim();
    let d = document.getElementById("d").value.trim();
    let correct = document.getElementById("correct").value.trim().toUpperCase();

    // VALIDATION
    if (!roomCode || !q || !a || !b || !c || !d || !correct) {
        showError();
        return;
    }

    fetch("add_question.php", {
        method: "POST",
        headers: {"Content-Type": "application/x-www-form-urlencoded"},
        body: new URLSearchParams({
            room_code: roomCode,
            question: q,
            a: a,
            b: b,
            c: c,
            d: d,
            correct: correct
        })
    })
    .then(res => res.text())
    .then(data => {
        console.log(data);

        if (data.includes("Success")) {
            showSuccess();

            // CLEAR INPUTS
            document.getElementById("question").value = "";
            document.getElementById("a").value = "";
            document.getElementById("b").value = "";
            document.getElementById("c").value = "";
            document.getElementById("d").value = "";
            document.getElementById("correct").value = "";
        } else {
            showError();
        }
    });
}

// ================= MODALS =================

// SHOW SUCCESS MODAL
function showSuccess() {
    document.getElementById("modal").style.display = "block";
}

// SHOW ERROR MODAL
function showError() {
    document.getElementById("modal1").style.display = "block";
}

// CLOSE MODALS (USED BY BUTTONS)
function closeModals() {
    document.getElementById("modal").style.display = "none";
    document.getElementById("modal1").style.display = "none";
}