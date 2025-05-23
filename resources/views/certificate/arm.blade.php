<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Document</title>
<!--    <link rel="stylesheet" href="style.css" />-->
      <style type="text/css">
          html,
          body {
              margin: 0;
              padding: 0;
              /* height: 100%; */
          }

          * {
              box-sizing: border-box;
              font-family: "Montserrat", sans-serif;
          }

          .container {
              width: 95rem;
              height: 58rem;
              margin: auto;
              padding: 3rem;
              background: url("/certs/assets/pattern.jpg") repeat-y; 
          }

          .cert {
              display: flex;
              flex-direction: column;
              border: 2px solid #a73e57;
              padding: 1rem 2rem 2rem 6rem;
              position: relative;
          }

          .top,
          .left,
          .right,
          .buttom {
              position: absolute;
          }

          .top {
              width: 50%;
              height: 0.5rem;
              background-color: #a73e57;
              top: -0.25rem;
              right: -0.15rem;
          }

          .right {
              height: 33.3%;
              right: -0.25rem;
              bottom: -0.15rem;
              width: 0.5rem;
              background-color: #a73e57;
          }

          .left {
              width: 0.5rem;
              height: 50%;
              background-color: #a73e57;
              bottom: -0.19rem;
              left: -0.25rem;
          }

          .buttom {
              width: 50%;
              height: 0.5rem;
              bottom: -0.25rem;
              left: -0.19rem;
              background-color: #a73e57;
          }

          .arm-logo {
              width: 9rem;
              align-self: flex-end;
          }

          .arm-title {
              width: 50%;
              align-self: center;
          }

          .details {
              margin-bottom: 3rem;
          }

          .name {
              font-size: 4rem;
              border-bottom: 1px solid #b8b8b8;
              width: 60%;
              font-family: "Sofia", cursive;
              font-weight: 400;
              font-style: normal;
          }

          .cert .text {
              font-weight: 500;
              font-size: 2rem;
          }

          .cert .text > * {
              margin: 0;
          }

          .cert .text > *:last-child {
              font-weight: 700;
          }

          .signatures {
              display: flex;
              width: 100%;
              align-items: center;
              justify-content: space-between;
          }

          .signatures div {
              display: flex;
              gap: 1rem;
              flex-direction: column;
          }

          .signatures div > * {
              margin: 0;
              text-align: center;
              font-weight: 500;
              font-size: 1.4rem;
          }

          .signatures .md-date {
              border-bottom: 1px solid #b8b8b8;
              padding-block: 1.5rem;
          }

          .signatures .md-signature {
              border-bottom: 1px solid #b8b8b8;
              font-family: "Kolker Brush", cursive;
              font-size: 5rem;
              font-weight: 100;
          }

          @media (max-width: 700px) {
              .container {
                  width: 80rem;
                  height: auto;
                  margin: auto;
              }
          }

          @media (max-width: 700px) {
              .container {
                  width: 60rem;
              }
          }

      </style>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Kolker+Brush&family=Montserrat:ital,wght@0,100..900;1,100..900&family=Sofia&display=swap"
      rel="stylesheet"
    />
  </head>

  <body>
    <div class="container">
      <div class="cert">
        <div class="top"></div>
        <div class="left"></div>
        <div class="right"></div>
        <div class="buttom"></div>
        <img class="arm-logo" src="{{ asset('certs/assets/logo.png') }}" alt="arm-logo" />
        <img class="arm-title" src="{{ asset('certs/assets/title.png') }}" alt="" />

        <div class="details">
          <h1 class="name">{{ $user->firstname.' '.$user->lastname }}</h1>
          <div class="text">
            <p>
              THIS IS TO CERTIFY THAT THE ABOVE-NAMED PARTICIPANT COMPLETED THE
            </p>
            <span> {{ $course->name }} </span>
          </div>
        </div>

        <div class="signatures">
          <div>
            <h2 class="md-date">{{ $completed_date }}</h2>
            <p>Date</p>
          </div>
          <div>
            <h2 class="md-signature">Uche Azubuike</h2>
            <p>MD, ARM Academy</p>
          </div>
        </div>
      </div>
    </div>
  </body>
</html>
