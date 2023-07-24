<script >
    function javascript_escape($str) {
        $new_str = '';

        $str_len = strlen($str);
        for($i = 0; $i < $str_len; $i++) {
            $new_str += '\\x' . sprintf('%02x', ord(substr($str, $i, 1)));
        }

        return $new_str;
    }


// (function() {



    $(document).ready(function() {

        var questions = JSON.parse('<?php echo json_encode($script, true); ?>');

        var course_id = '<?php echo $course_id; ?>';
        var course_user_id = '<?php echo $course_user_id; ?>';
        var module_id = '<?php echo $module_id; ?>';
        var topic_id = '<?php echo $topic_id; ?>';
        var quiz_id = '<?php echo $quiz_id; ?>';
        var user_id = '<?php echo $user_id; ?>';
        var allowedAttempt = '<?php echo $allowed_quiz_attempt; ?>';
        var attempt = '<?php echo $quiz_attempt; ?>';
        var passmark = '<?php echo $passmark; ?>';

        var questionCounter = 0; //Tracks question number
        var selections = []; //Array containing user choices
        var quiz = $('#quiz'); //Quiz div object

        var total_seconds = "<?php echo $duration; ?>" * 60;
        var c_minutes = parseInt(total_seconds / 60);
        var c_seconds = parseInt(total_seconds % 60);
        var timer;


        $('.result').hide();

        // Display initial question
        displayNext("");

        //Retake
        $('#retake').on('click', function(e) {
            e.preventDefault();
            $('.result').hide();
            $('.test').show();

            questionCounter = 0; //Tracks question number
            selections = []; //Array containing user choices

            total_seconds = "<?php echo $duration; ?>" * 60;
            timer = setTimeout(CheckTime, 1000);
            displayNext("");

        })

        // Click handler for the 'next' button
        $('#next').on('click', function(e) {
            e.preventDefault();

            // Suspend click listener during fade animation
            if (quiz.is(':animated')) {
                return false;
            }
            choose();
            saveToStorage(questionCounter)


            checkAnswer = $('input[name="answer"]:checked').val()

            // If no user selection, progress is stopped
            //     console.log(questionCounter)
            //     console.log(selections)
            if (selections[questionCounter] === "") {
                alert('Please make a selection!');
            } else if (selections[questionCounter] === undefined) {
                alert('Please make a selection!');
            } else if(checkAnswer === undefined) {
                alert('Please make a selection!');
            } else {
                questionCounter++;
                selectedAnswer = getSelection(questionCounter)
                displayNext(selectedAnswer);
            }
        });

        // Click handler for the 'prev' button
        $('#prev').on('click', function(e) {
            e.preventDefault();

            if (quiz.is(':animated')) {
                return false;
            }
            choose();
            saveToStorage(questionCounter)
            questionCounter--;
            selectedAnswer = getSelection(questionCounter)
            console.log(questionCounter)
            console.log(selectedAnswer)
            // str = selectedAnswer
            selectedID = questionCounter+selectedAnswer.replace(/\s+/g, '');
            selectedID = '"'+selectedID+'"'
            console.log(selectedID)
            // selectedAnswerHtml = 'input[name="answer"][value="'+selectedAnswer+'"]'




            // answerHere = $('input[name="answer"]:checked').val()
            // selections.pop();
            // displayNext();
            displayNext(selectedAnswer)

            // if(document.readyState === "complete") {
            // // Fully loaded!
            //         tob = document.getElementById(selectedID)
            //         console.log(tob)
            //         tob.checked = true
            // }


        });

        // Click handler for the 'Start Over' button
        $('#start').on('click', function(e) {
            e.preventDefault();

            if (quiz.is(':animated')) {
                return false;
            }
            questionCounter = 0;
            selections = [];
            displayNext("");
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
                str = answerHere
                str = index+str.replace(/\s+/g, '');
                input = '<input class="mr-3" type="radio" name="answer" value="' + answerHere + '" id="' + str + '" />';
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

            if(answerHere !== undefined){
                selections.push(answerHere);
            }
            // selections[questionCounter] = + answerHere;
        }

        function saveToStorage(questionCounter) {
            answerHere = $('input[name="answer"]:checked').val()

            if(answerHere !== undefined){
                localStorage.setItem("davton"+questionCounter, answerHere);
            }
        }

        function getSelection(questionCounter) {
            return localStorage.getItem("davton"+questionCounter);
        }



        // Displays next requested element
        function displayNext(selectedAnswer) {
            quiz.fadeOut(function() {
                $('#question').remove();

                if (questionCounter < questions.length) {
                    var nextQuestion = createQuestionElement(questionCounter);
                    quiz.append(nextQuestion).fadeIn();
                    if (!(isNaN(selections[questionCounter]))) {
                        $('input[value=' + selections[questionCounter] + ']').prop('checked', true);
                    }


                    if (selectedAnswer !== undefined) {
                        if (selectedAnswer !== "") {
                            console.log("got here for checked true")
                            console.log('input[value="' + selectedAnswer + '"]')
                            $('input[value="' + selectedAnswer + '"]').prop('checked', true);
                        }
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
                    clearInterval(timer);
                    $('.test').hide();
                    $('.result').show();
                    $('.quiz-ended').hide();
                    $('.quiz-submitted').show();
                    attempt++
                    displayScore();
                    submitScore();
                }
            });
        }

        function displayPrevious(selectedAnswer) {
            quiz.fadeOut(function() {
                $('#question').remove();

                if (questionCounter < questions.length) {
                    var nextQuestion = createQuestionElement(questionCounter);
                    quiz.append(nextQuestion).fadeIn();

                    // if (!(isNaN(selectedAnswer))) {
                    console.log("got here for checked true")
                    console.log('input[value="' + selectedAnswer + '"]')
                    $('input[value="' + selectedAnswer + '"]').prop('checked', true);
                    // }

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
                    clearInterval(timer);
                    $('.test').hide();
                    $('.result').show();
                    $('.quiz-ended').hide();
                    $('.quiz-submitted').show();
                    attempt++
                    displayScore();
                    submitScore();
                }
            });
        }

        // Computes score and returns a paragraph element to be displayed
        function displayScore() {
            var score = $('.result-show');

            // alert(score)

            var numCorrect = 0;
            for (var i = 0; i < selections.length; i++) {
                if (selections[i] === questions[i].correctAnswer) {
                    numCorrect++;
                }
            }

            percentScore = (100 * numCorrect) / selections.length

            score.html('You got ' + numCorrect + ' question out of ' + questions.length + ' right!!! and scored '+percentScore+'%');

            // alert(score)

            passmark = "<?php echo $passmark; ?>";

            if(percentScore >= passmark){
                $('#retake').hide();
            }

            if(attempt == allowedAttempt){
                $('#retake').hide();
            }

            return score;
        }

        function submitScore() {

            var numCorrect = 0;
            for (var i = 0; i < selections.length; i++) {
                if (selections[i] === questions[i].correctAnswer) {
                    numCorrect++;
                }
            }

            var wrong = selections.length - numCorrect;

            var url = "<?php echo url('sf/savequiz'); ?>";
            $.ajax({
                url: url,
                dataType: 'json',
                type: 'post',
                contentType: 'application/json',
                data: JSON.stringify({
                    "score": numCorrect,
                    "wrong": wrong,
                    "user_id": user_id,
                    "course_id": course_id,
                    "course_user_id": course_user_id,
                    "allowed_attempt": allowedAttempt,
                    "passmark": passmark,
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

    });
// })();
</script>
