<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Baskervville:ital@0;1&family=Pacifico&display=swap"
      rel="stylesheet"
    />

    <title>Certificate of Completion</title>
    <style>
      body {
        font-family: "Baskervville", serif;
        margin: 0;
        padding: 0;
        background-color: white;
      }
      .certificate-container {
        background-image: url("/certs/assets/bg.jpg");
        background-repeat: no-repeat;
        background-position: center;
        background-size: cover;
        width: 70rem;
        height: 50rem;
        background-color: white;
        box-shadow: 0 0 1rem rgba(0, 0, 0, 0.1);
        overflow: hidden;
        display: flex;
        flex-direction: column;
        justify-content: flex-start;
        align-items: flex-start;
        margin: 0 auto;
        padding: 8rem 0 0 8rem; /* Add some left padding for spacing */

        * {
          text-align: left;
        }
      }

      .top-section {
        h1.start {
          font-size: 5.5rem;
          color: #e76f00;
          margin: 0;
          font-weight: 800;
        }

        h1.finish {
          font-size: 2.7rem;
          color: #e76f00;
          margin: 0;
        }

        .certifies {
          font-size: 1rem;
          color: #000;
          font-weight: bold;
          font-size: 1.3rem;
        }

        .name {
          font-size: 1.75rem;
          font-family: "Pacifico", cursive;
          color: #e76f00;
          font-weight: 100;
          margin: 1rem 0;
          font-size: 4rem;
          font-style: italic;
          text-transform: capitalize;
        }
      }

      .text {
        font-size: 1.5rem;
        font-weight: bold;
        margin-top: 0.625rem;
      }

      .date {
        font-size: 1.5rem;
        font-weight: bold;
        border-bottom: 2px solid black;
        margin-top: 0.5rem;
      }

      .signature {
        margin-top: 5rem;
        font-weight: bold;
        display: flex;
        align-items: center;
        flex-direction: column;

        .sign-name {
          font-weight: bold;
          text-align: center;
          border-top: 3px solid black;
          width: 14rem;
          margin: 0;
          font-size: 2rem;
          font-weight: bold;
          ;
        }

        .title {
          text-align: left;
          margin: 0;
          font-size: 1.2rem;
        }
      }
    </style>
  </head>
  <body>
    <div class="certificate-container">
      <div class="top-section">
        <h1 class="start">CERTIFICATE</h1>
        <h1 class="finish">OF COMPLETION</h1>
        <h4 class="certifies">THIS IS TO CERTIFY THAT</h4>
        <h2 class="name">{{ $user->firstname.' '.$user->lastname }}</h2>
      </div>

      <p class="text">Has successfully completed {{ $course->name }} on</p>
      <p class="date">{{ $completed_date }}</p>

      <div class="signature">
        <p class="sign-name">Taiwo Joda</p>
        <p class="title">MD/CEO</p>
      </div>
    </div>
  </body>
</html>
