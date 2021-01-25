<script >
(function() {
var questions = JSON.parse('<?php echo json_encode($script, true); ?>');

console.log(questions)

var course_id = '<?php echo $course_id; ?>';
var module_id = '<?php echo $module_id; ?>';
var topic_id = '<?php echo $topic_id; ?>';
var quiz_id = '<?php echo $quiz_id; ?>';

var questionCounter = 0; //Tracks question number
var selections = []; //Array containing user choices
var quiz = $('#quiz'); //Quiz div object

var total_seconds = "<?php echo $duration; ?>" * 60;
var c_minutes = parseInt(total_seconds / 60);
var c_seconds = parseInt(total_seconds % 60);
var timer;

$('.result').hide();

// Display initial question
displayNext();

// Click handler for the 'next' button
$('#next').on('click', function(e) {
e.preventDefault();

// Suspend click listener during fade animation
if (quiz.is(':animated')) {
return false;
}
choose();

// If no user selection, progress is stopped
//     console.log(questionCounter)
//     console.log(selections)
if (selections[questionCounter] === "") {
alert('Please make a selection!');
} else {
questionCounter++;
displayNext();
}
});

// Click handler for the 'prev' button
$('#prev').on('click', function(e) {
e.preventDefault();

if (quiz.is(':animated')) {
return false;
}
choose();
questionCounter--;
displayNext();
});

// Click handler for the 'Start Over' button
$('#start').on('click', function(e) {
e.preventDefault();

if (quiz.is(':animated')) {
return false;
}
questionCounter = 0;
selections = [];
displayNext();
$('#start').hide();
});

// Animates buttons on hover
$('.button').on('mouseenter', function() {
$(this).addClass('active');
});
$('.button').on('mouseleave', function() {
$(this).removeClass('active');
});

// Creates and returns the div that contains the questions and
// the answer selections
function createQuestionElement(index) {
var qElement = $('<div>', {
    id: 'question'
    });

    var header = $('<h5 class="mb-5">Question ' + (index + 1) + ' of ' + questions.length + ':</h5>');
    qElement.append(header);

    var question = $('<p>').append(questions[index].question);
        qElement.append(question);

        var radioButtons = createRadios(index);
        qElement.append(radioButtons);

        return qElement;
        }

        // Creates a list of the answer choices as radio inputs
        function createRadios(index) {
        var radioList = $('<ul class="list-unstyled">');
            var item;
            var input = '';
            for (var i = 0; i < questions[index].choices.length; i++) {
            item = $('<li class="my-3">');
            answerHere = questions[index].choices[i]
                // input = '<input class="mr-3" type="radio" name="answer" value=' + i + ' />';
                input = '<input class="mr-3" type="radio" name="answer" value="' + answerHere + '" />';
                input += questions[index].choices[i];
                item.append(input);
                radioList.append(item);
                }
                return radioList;
                }

                // Reads the user selection and pushes the value to an array
                function choose() {
                    answerHere = $('input[name="answer"]:checked').val()
                    // len = selections.length
                    selections.push(answerHere);
                    // selections[questionCounter] = + answerHere;

                    // console.log(questionCounter);
                    // console.log(selections);
                    // console.log(answerHere);
                }

                // Displays next requested element
                function displayNext() {
                quiz.fadeOut(function() {
                $('#question').remove();

                if (questionCounter < questions.length) {
                var nextQuestion = createQuestionElement(questionCounter);
                quiz.append(nextQuestion).fadeIn();
                if (!(isNaN(selections[questionCounter]))) {
                $('input[value=' + selections[questionCounter] + ']').prop('checked', true);
                }

                // Controls display of 'prev' button
                if (questionCounter === 1) {
                $('#prev').show();
                } else if (questionCounter === 0) {

                $('#prev').hide();
                $('#next').show();
                }
                if (questionCounter === questions.length - 1) {
                $('#next').text('Submit');
                } else {

                $('#next').text('Next');
                }
                } else {
                var scoreElem = displayScore();
                quiz.append(scoreElem).fadeIn();
                $('#next').hide();
                $('#prev').hide();
                $('.test').hide();
                $('.result').show();
                $('.quiz-submitted').show();
                clearInterval(timer);
                }
                });
                }

                // Computes score and returns a paragraph element to be displayed
                function displayScore() {
                // var score = $('<p>',{id: 'question'});
        var score = $('.result-show');

        var numCorrect = 0;
        for (var i = 0; i < selections.length; i++) {
            console.log(selections)
            console.log("answer thing" + selections[i])
        console.log(questions[i].correctAnswer)
        if (selections[i] === questions[i].correctAnswer) {
        numCorrect++;
        }
        }

        if (numCorrect <= 1) {
        score.append('You got ' + numCorrect + ' question out of ' +
        questions.length + ' right!!!');
        } else {
        score.append('You got ' + numCorrect + ' questions out of ' +
        questions.length + ' right!!!');
        }

        var wrong = selections.length - numCorrect;

        /*
        *
        *
        * This line submits the quiz 	*
        *
        *
        */

        var url = "<?php echo url('sf/savequiz'); ?>";
        $.ajax({
        url: url,
        dataType: 'json',
        type: 'post',
        contentType: 'application/json',
        data: JSON.stringify({
        "score": numCorrect,
        "wrong": wrong,
        "course_id": course_id,
        "module_id": module_id,
        "topic_id": topic_id,
        "quiz_id": quiz_id
        }),
        processData: false,
        success: function(data, textStatus, jQxhr) {
        $('#response pre').html(JSON.stringify(data.message));
        },
        error: function(jqXhr, textStatus, errorThrown) {
        console.log(errorThrown);
        }
        });

        return score;
        }

        function CheckTime() {
        document.getElementById("quiz-time-left").innerHTML = 'Time Left: ' + c_minutes + ' minutes ' + c_seconds + ' seconds ';

        if (total_seconds <= 0) {
        // score();
        $('.result').show();
        $('.quiz-ended').show();
        $('.test').hide();
        displayScore();
        } else {
        total_seconds = total_seconds - 1;
        c_minutes = parseInt(total_seconds / 60);
        c_seconds = parseInt(total_seconds % 60);
        timer = setTimeout(CheckTime, 1000);
        }
        }
        timer = setTimeout(CheckTime, 1000);

        })();
        </script>
