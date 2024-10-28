// let slideIndex = 1;
// showSlides(slideIndex);

// // Next/previous controls
// function plusSlides(n) {
//   showSlides((slideIndex += n));
// }

// // Thumbnail image controls
// function currentSlide(n) {
//   showSlides((slideIndex = n));
// }

// function showSlides(n) {
//   let i;
//   let slides = document.getElementsByClassName("mySlides");
//   let dots = document.getElementsByClassName("dot");
//   let nextButton = document.getElementById('next-btn')


//   console.log("nextButton", nextButton.innerText);


//   if (slideIndex == 8) {
//     nextButton.innerText = "Submit"
//   } else {
//     nextButton.innerText = "Next"
//   }



//   if (n > slides.length) {
//     slideIndex = 1;
//   }
//   if (n < 1) {
//     slideIndex = slides.length;
//   }
//   for (i = 0; i < slides.length; i++) {
//     slides[i].style.display = "none";
//   }
//   for (i = 0; i < dots.length; i++) {
//     dots[i].className = dots[i].className.replace(" active", "");
//   }
//   slides[slideIndex - 1].style.display = "block";
//   dots[slideIndex - 1].className += " active";

// }


let selectedAnswers = {};
$("#loader-wrapper").hide();
let slideIndex = 1;
showSlides(slideIndex);

// Next/previous controls
function plusSlides(n) {
    // Prevent going back from step 1
    if (slideIndex === 1 && n === -1) {
        return; // Do nothing when trying to go back from step 1
    }

    // Handle submit when reaching step 8 and clicking "Submit"
    if (slideIndex === 8 && n === 1) {
        submitForm(); // Call your form submission function
        return;
    }

    // Move to the next or previous slide
    showSlides(slideIndex += n);
}

// Set the current slide (for dots or other direct navigation)
function currentSlide(n) {
    showSlides(slideIndex = n);
}

// Display the correct slide based on the current slideIndex
function showSlides(n) {
    let i;
    let slides = document.getElementsByClassName("mySlides");
    let dots = document.getElementsByClassName("dot");
    let nextButton = document.getElementById('next-btn');
    let prevButton = document.getElementById('prev-btn');

    // Ensure the index is within bounds
    if (n > slides.length) {
        slideIndex = slides.length;
    }
    if (n < 1) {
        slideIndex = 1;
    }

    // Hide all slides
    for (i = 0; i < slides.length; i++) {
        slides[i].style.display = "none";
    }

    // Remove active class from all dots
    for (i = 0; i < dots.length; i++) {
        dots[i].className = dots[i].className.replace(" active", "");
    }

    // Show the current slide and add "active" class to the current dot
    slides[slideIndex - 1].style.display = "block";
    dots[slideIndex - 1].className += " active";

    // Disable the "Previous" button on the first slide
    if (slideIndex === 1) {
        prevButton.disabled = true; // Disable the "Previous" button
    } else {
        prevButton.disabled = false; // Enable the "Previous" button for other slides
    }

    // Change "Next" button to "Submit" on the last slide
    if (slideIndex === 8) {
        nextButton.innerText = "Submit";
    } else {
        nextButton.innerText = "Next";
    }
}

// Form submission function (called when "Submit" is clicked)
function submitForm() {
    $(".q8class").hide();
    $("#loader-wrapper").show();
    const recommendation = document.getElementById("recommendation").value;
    const course_user = document.getElementById("course_user").value;
    let csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    // Add the recommendation as question8 in selectedAnswers object
    selectedAnswers["question8"] = recommendation;

    // Output the selected answers (for debugging purposes)
    console.log("Selected Answers:", selectedAnswers);

    const requiredQuestions = [
        "question1",
        "question2",
        "question3",
        "question4",
        "question5",
        "question6",
        "question7",
        "question8"
    ];

    // Collect missing questions
    const missingQuestions = [];

    // Validate if all required questions are present
    requiredQuestions.forEach(question => {
        if (!selectedAnswers[question]) {
            missingQuestions.push(question);
        }
    });

    // If there are missing questions, alert the user and stop form submission
    if (missingQuestions.length > 0) {
        $("#error-message").show();
        $("#error-message").text("Please answer the following questions: " + missingQuestions.join(", ").replace(/question/g, 'Question '));

        return;
    } else {
        $("#error-message").hide();
    }

    $.ajax({
        url: '/sf/course/survey-submit',
        method: 'POST',
        data: {
            answer: selectedAnswers,
            _token: csrfToken,
            course_user
        },
        success: function (response) {

            console.log("Success ful", response);
            if (response == "success") {
                Swal.fire({
                    title: 'Success!',
                    text: 'Company deleted successfully',
                    icon: 'success'
                })

                setTimeout(()=>{
                    window.location.href = '/sf/course';
                }, 1000)
            } else {
                Swal.fire({
                    title: 'Error!',
                    text: 'An error occured while processing request! Please try again',
                    icon: 'error'
                })
                $(".q8class").show();
                $("#loader-wrapper").hide();
            }


        },
        error: function () {
            Swal.fire({
                title: 'Error!',
                text: 'An error occured while processing request! Please try again',
                icon: 'error'
            })
        }
    });
}




function SelectOption(n) {
    const button = document.getElementsByClassName("button");
    let clicked;
    clicked = button[n];

    // Get the text inside the button
    // const buttonText = clicked.textContent;
    // console.log("Button Text:", buttonText);
    const buttonText = clicked.getAttribute("value"); // or clicked.value

    let questionNumber;

    if (n >= 0 && n <= 9) {
        questionNumber = `question${1}`;
        selectedAnswers[questionNumber] = buttonText;

    }

    if (n >= 10 && n <= 13) {
        questionNumber = `question${2}`;
        selectedAnswers[questionNumber] = buttonText;

    }

    if (n >= 14 && n <= 18) {
        questionNumber = `question${3}`;
        selectedAnswers[questionNumber] = buttonText;

    }

    if (n >= 19 && n <= 20) {
        questionNumber = `question${4}`;
        selectedAnswers[questionNumber] = buttonText;

    }

    if (n >= 21 && n <= 22) {
        questionNumber = `question${5}`;
        selectedAnswers[questionNumber] = buttonText;

    }

    if (n >= 23 && n <= 27) {
        questionNumber = `question${6}`;
        selectedAnswers[questionNumber] = buttonText;

    }

    if (n >= 28 && n <= 30) {
        questionNumber = `question${7}`;
        selectedAnswers[questionNumber] = buttonText;

    }


    // console.log("Selected Answers Object:", selectedAnswers);

    for (let i = 0; i < button.length; i++) {
        button[i].classList.remove("selected")
    }
    clicked.classList.add("selected")



}
