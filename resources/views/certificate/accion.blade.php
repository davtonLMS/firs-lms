<!-- <!DOCTYPE html>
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

 -->


<!-- <!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link rel="stylesheet" href="./assets/style.css" />
    <link
      href="https://fonts.googleapis.com/css2?family=Baskervville:ital@0;1&family=Pacifico&display=swap"
      rel="stylesheet"
    />

    <title>Certificate of Completion</title>
    <style>
      @import url("https://api.fontshare.com/v2/css?f[]=sentient@200,300,301,400,500,700&display=swap");
      @import url("https://fonts.googleapis.com/css2?family=Baskervville:ital@0;1&family=Pacifico&display=swap");

      * {
        padding: 0;
        margin: 0;
        box-sizing: border-box;
        --font-family: "Sentient", serif;
        --primary-color: rgb(246 134 46);
        --primary-color-2: rgb(244 161 96);
      }

      body {
        /* font-family: "Baskervville", serif; */
        font: normal 1rem/1 var(--font-family);
        margin: 0;
        padding: 0;
        background-color: white;
      }
      .container {
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
      }
      .certificate-container {
        /* background-image: url("./bg.png"); */
        background-image: url("/certs/assets/certificate_background.png");
        background-repeat: no-repeat;
        background-position: center center;
        background-size: cover;
        width: 100%;
        height: 100%;
        background-color: white;
        box-shadow: 0 0 1rem rgba(0, 0, 0, 0.1);
        overflow: hidden;
        display: flex;
        flex-direction: column;
        justify-content: flex-start;
        align-items: flex-start;
        margin: 0 auto;
        padding: 4rem 0 0 4rem; /* Add some left padding for spacing */

        * {
          text-align: left;
        }
      }

      .top-section {
        h1.start {
          font-size: 5rem;
          color: var(--primary-color);
          margin: 0;
          font-weight: bold;
          letter-spacing: 6px;
        }

        h2.finish {
          font-size: 2rem;
          color: var(--primary-color-2);
          margin: 0;
          font-weight: 500;
          line-height: 1.4;
          letter-spacing: 4px;
          margin-bottom: 0.75rem;
        }

        .certifies {
          font-size: 1rem;
          color: #000;
          font-weight: normal;
          font-size: 1.3rem;
          /* margin-bottom: 4rem; */
        }

        .issued-to {
          font-weight: 700;
          padding-top: 3.5rem;
          padding-bottom: 2rem;
          font-size: 2rem;
          font-style: italic;
          color: var(--primary-color);
        }

        .name {
          font-size: 1.75rem;
          font-family: "Pacifico", cursive;
          color: #e76f00;
          font-weight: 100;
          margin: 1rem 0;
          font-size: 4rem;
          font-style: italic;
        }
      }

      .text {
        font-size: 1.25rem;
        font-weight: normal;
        margin-bottom: 1.5rem;
      }

      .issued-date {
        width: 13rem;
        position: relative;
      }

      .date {
        font-size: 1rem;
        font-weight: 500;
        /* border-bottom: 2px solid black; */
        /* margin-bottom: 0.5rem; */
        position: relative;
        text-align: center;
      }

      .issued-date::before {
        content: "";
        position: absolute;
        border-bottom: 3px solid black;
        width: 100%;
        height: 5px;
        font-weight: bold;
        left: 0;
        bottom: -10px;
      }

      .signature {
        margin-top: 8.5rem;
        display: flex;
        align-items: center;
        flex-direction: column;
        width: 13rem;
        position: relative;
        font-family: "Baskervville", serif;

        .sign-name {
          font-weight: 800;
          text-align: center;
          /* border-top: 3px solid black; */
          margin: 0;
          font-size: 1.625rem;
          margin-top: 0.825rem;
        }

        .title {
          text-align: left;
          font-weight: 600;

          margin: 0;
          font-size: 1.2rem;
        }
      }

      .signature > .sign-name {
        line-height: 1.6;
      }
      .signature::before {
        content: "";
        background: url("/certs/assets/signature.png") no-repeat center center/cover;
        position: absolute;
        width: 90%;
        height: 6rem;
        top: -6.5rem;
      }
      .signature::after {
        content: "";
        position: absolute;
        border-bottom: 3px solid black;
        width: 100%;
        height: 5px;
        font-weight: bold;
        left: 0;
        top: -4px;
      }
    </style>
  </head>
  <body>
    <div class="container">
      <div class="certificate-container">
        <div class="top-section">
          <h1 class="start">CERTIFICATE</h1>
          <h2 class="finish">OF COMPLETION</h2>
          <h4 class="certifies">THIS IS TO CERTIFY THAT</h4>
          <h3 class="issued-to">{{ $user->firstname.' '.$user->lastname }}</h3>
        </div>

        <p class="text">
          Has successfully completed {{ $course->name }} on
        </p>
        <div class="issued-date">
          <p class="date">{{ $completed_date }}</p>
        </div>

        <div class="signature">
          <p class="sign-name">Taiwo Joda</p>
          <p class="title">MD/CEO</p>
        </div>
      </div>
    </div>
  </body>
</html> -->

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Certificate of Completion</title>
  <link
    href="https://fonts.googleapis.com/css2?family=Great+Vibes&display=swap"
    rel="stylesheet" />
  <style>
    * {
      padding: 0;
      margin: 0;
      box-sizing: border-box;
    }

    body {
      font-family: "Times New Roman", serif;
      margin: 0;
      padding: 0;
      background-color: white;
      font-size: 16px;
      line-height: 1;
    }

    .container {
      display: block;
      width: 100%;
      height: 100vh;
      background-image: url("/certs/assets/bg.jpg");
      background-repeat: no-repeat;
      background-size: 100% 100%;
      position: relative;
      border: 1px solid saddlebrown;
      overflow: hidden;
    }

    .certificate-container {
      position: relative;
      width: 75%;
      height: 88%;
      margin: 0 auto;
      padding-top: 80px;
      text-align: left;
    }

    .top-section {
      margin-bottom: 20px;
    }

    .start {
      font-size: 72px;
      color: rgb(246, 134, 46);
      margin: 0;
      font-weight: bold;
      letter-spacing: 6px;
      font-family: "Times New Roman", serif;
    }

    .finish {
      font-size: 26px;
      color: rgb(244, 161, 96);
      margin: 0;
      font-weight: 500;
      line-height: 1.4;
      letter-spacing: 10px;
      margin-bottom: 12px;
      font-family: "Times New Roman", serif;
    }

    .certifies {
      font-size: 21px;
      color: #000;
      font-weight: normal;
      margin: 0;
      font-family: "Times New Roman", serif;
    }

    .issued-to {
      font-weight: 700;
      padding-top: 4px;
      line-height: 1.8;
      font-size: 80px;
      /* font-style: italic; */
      color: rgb(246, 134, 46);
      word-spacing: 16px;
      margin-left: -30px;
      z-index: 99;
      position: relative;
      font-family: "Great Vibes", cursive;
      font-weight: 500;
      font-style: normal;
    }

    .name {
      font-size: 64px;
      font-family: cursive;
      color: #e76f00;
      font-weight: 100;
      margin: 16px 0;
      font-style: italic;
    }

    .text {
      font-size: 20px;
      font-weight: normal;
      margin-bottom: 24px;
      font-family: "Times New Roman", serif;
    }

    .issued-date {
      width: 208px;
      position: relative;
      margin-bottom: 96px;
    }

    .date {
      font-size: 18px;
      font-weight: 600;
      position: relative;
      text-align: center;
      font-family: "Times New Roman", serif;
      padding-bottom: 10px;
      border-bottom: 3px solid black;
    }

    .signature {
      display: block;
      width: 208px;
      position: relative;
      font-family: "Times New Roman", serif;
      text-align: center;
      /* padding-top: 72px; */
      border-top: 3px solid black;
    }

    .sign-name {
      font-weight: 800;
      text-align: center;
      margin: 0;
      font-size: 24px;
      margin-top: 13px;
      line-height: 1.6;
      font-family: "Times New Roman", serif;
    }

    .title {
      text-align: center;
      font-weight: 600;
      margin: 0;
      font-size: 14px;
      font-family: "Times New Roman", serif;
    }

    .signature-image {
      position: absolute;
      top: 0;
      left: 50%;
      transform: translateX(-50%);
      width: 60%;
      height: 64px;
      background-image: url("/certs/assets/signature.png");
      background-repeat: no-repeat;
      background-position: center center;
      background-size: cover;
      margin-top: -72px;
    }

    .logo {
      position: absolute;
      right: 8px;
      width: 220px;
      height: 150px;
      bottom: 0;
      overflow: hidden;
    }

    .logo img {
      width: 100%;
      filter: brightness(0) invert(1);
    }

    /* Print-specific styles for wkhtmltopdf */
    @media print {
      body {
        margin: 0;
        padding: 0;
      }

      .container {
        height: 100vh;
        page-break-inside: avoid;
      }

      * {
        -webkit-print-color-adjust: exact !important;
        color-adjust: exact !important;
      }
    }

    /* Fallback for browsers that don't support CSS custom properties */
    .primary-color {
      color: rgb(246, 134, 46);
    }

    .primary-color-2 {
      color: rgb(244, 161, 96);
    }
  </style>
</head>

<body>
  <div class="container">
    <div class="certificate-container">
      <div class="top-section">
        <h1 class="start primary-color">CERTIFICATE</h1>
        <h2 class="finish primary-color-2">OF COMPLETION</h2>
        <h4 class="certifies">THIS IS TO CERTIFY THAT</h4>
        <h3 class="issued-to primary-color">{{ $user->firstname.' '.$user->lastname }}</h3>
      </div>

      <p class="text">
        Has successfully completed {{ $course->name }} on
      </p>
      <div class="issued-date">
        <p class="date">{{ $completed_date }}</p>
      </div>

      <div class="signature">
        <div class="signature-image"></div>
        <p class="sign-name">Taiwo Joda</p>
        <p class="title">MD/CEO</p>
      </div>
    </div>
    <div class="logo">
      <img src="/certs/assets/logox.png" alt="Logo" />
    </div>
  </div>
</body>

</html>