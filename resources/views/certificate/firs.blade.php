<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+KR:wght@100..900&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Merriweather:ital,opsz,wght@0,18..144,300..900;1,18..144,300..900&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400..700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Chiron+Sung+HK:ital,wght@0,200..900;1,200..900&display=swap" rel="stylesheet">

  <!-- <link rel="stylesheet" href="./assets/style.css" /> -->
  <title>Certificate of Completion</title>

  <style>
    * {
      padding: 0;
      margin: 0;
      box-sizing: border-box;
      --font-family: "Noto Sans KR", sans-serif;
      --primary-color: #021b26;
      --primary-color-2: rgb(244 161 96);
    }

    body {
      /* font-family: "Baskervville", serif; */
      font: normal 1rem/1 var(--font-family);
      margin: 0;
      padding: 0;
      background-color: white;
      height: 100vh;
      width: 100vw;
    }

    .container {
      width: 100%;
      /* height: 816px; */
      height: 100%;
      overflow: hidden;
      margin: auto;
      background-image: url("/certs/firs/bg.png");
      background-repeat: no-repeat;
      /* background-position: center 10% right 80%; */
      background-size: 100% 100%;
      position: relative;
      padding-top: 4rem;
    }

    .noto-sans-kr-400 {
      font-family: "Noto Sans KR", sans-serif;
      font-optical-sizing: auto;
      font-weight: 400;
      font-style: normal;
    }

    .noto-sans-kr-500 {
      font-family: "Noto Sans KR", sans-serif;
      font-optical-sizing: auto;
      font-weight: 500;
      font-style: normal;
    }

    .noto-sans-kr-600 {
      font-family: "Noto Sans KR", sans-serif;
      font-optical-sizing: auto;
      font-weight: 600;
      font-style: normal;
    }

    .noto-sans-kr-700 {
      font-family: "Noto Sans KR", sans-serif;
      font-optical-sizing: auto;
      font-weight: 700;
      font-style: normal;
    }

    .noto-sans-kr-900 {
      font-family: "Noto Sans KR", sans-serif;
      font-optical-sizing: auto;
      font-weight: 900;
      font-style: normal;
    }

    .dancing-script-700 {
      font-family: "Dancing Script", cursive;
      font-optical-sizing: auto;
      font-weight: 700;
      font-style: normal;
    }

    /* .merriweather-500 {
  font-family: "Merriweather", serif;
  font-optical-sizing: auto;
  font-weight: 700;
  font-style: normal;
  font-variation-settings: "wdth" 100;
} */

    .certificate-container {
      position: relative;
      width: 70%;
      height: 94%;
      /* height: 80%; */
      /* border: 1px solid red; */
      display: flex;
      flex-direction: column;
      justify-content: start;
      align-items: center;
      margin: 0 auto;
      padding: 0rem 0 2rem 0;


    }

    .certificate-container .cert-head {
      display: flex;
      flex-direction: column;
      justify-items: center;
      align-items: center;

      * {
        margin: 0;
      }


    }

    .certificate-container .cert-head .logo {
      width: 200px;
      height: 180px;
      /* border: 1px solid gray; */
      margin-top: -1.5rem;
      margin-bottom: -1rem;
    }

    .certificate-container .cert-head .logo img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .certificate-container .cert-head .owner {
      font-size: 1.35rem;
      color: var(--primary-color);
    }

    .date-signature {
      position: fixed;
      width: 70%;
      bottom: 9rem;
      display: inline-flex;
      padding-inline: 0.625rem;
      font-family: "Chiron Sung HK", serif;
      font-optical-sizing: auto;
      font-weight: 500;
      font-style: normal;

      .from,
      .to {
        font-weight: 900;
        font-size: 1rem;
        text-transform: capitalize;
        display: inline-flex;
        /* font-family: "Merriweather", serif; */
      }
      .container {
        width: 100%;
        /* height: 816px; */
        height: 100%;
        overflow: hidden;
        margin: auto;
        background-image: url("/certs/firs/bg.png");
        background-repeat: no-repeat;
        /* background-position: center 10% right 80%; */
        background-size: 100% 100%;
        position: relative;
      }

      .to {
        position: absolute;
        right: 10px;
        /* margin-left: -10rem; */
      }

      .from .date,
      .to .date {
        margin-block: -4px;
        font-weight: 800;
        margin-left: 4px;
      }

      .from::after,
      .to::after {
        position: absolute;
        content: "";
        width: 100px;
        height: 2px;
        background-color: #000;
        bottom: 0;
        /* border: 1px solid black; */
      }

      .from::after {
        left: 54px;
      }

      /* .merriweather-500 {
  font-family: "Merriweather", serif;
  font-optical-sizing: auto;
  font-weight: 700;
  font-style: normal;
  font-variation-settings: "wdth" 100;
} */

      .certificate-container {
        position: relative;
        width: 70%;
        height: 94%;
        /* height: 80%; */
        /* border: 1px solid red; */
        display: flex;
        flex-direction: column;
        justify-content: start;
        align-items: center;
        margin: 0 auto;
        padding: 0rem 0 2rem 0;

        .cert-head {
          display: flex;
          flex-direction: column;
          justify-items: center;
          align-items: center;

          * {
            margin: 0;
          }

          .logo {
            width: 200px;
            height: 180px;
            /* border: 1px solid gray; */
            margin-top: -1.9rem;
            margin-bottom: -1rem;
          }

          .logo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
          }

          .owner {
            font-size: 1.35rem;
            color: var(--primary-color);
          }
        }
      }

      .date-signature {
        position: fixed;
        width: 70%;
        bottom: 9rem;
        display: inline-flex;
        padding-inline: 0.625rem;
        font-family: "Chiron Sung HK", serif;
        font-optical-sizing: auto;
        font-weight: 600;
        font-style: normal;
        text-align: center;
        letter-spacing: 3px;
        line-height: 1.25;
      }

      .logo {
        width: 30vw;
        height: 15vh;
        /* border: 1px solid gray; */
      }

      .logo img {
        width: 100%;
        object-fit: contain;
        height: 100%;
      }

      .issued-to {
        font-weight: 700;
        padding-top: 0.25rem;
        /* padding-bottom: 1.25rem; */
        line-height: 1.4;
        font-size: 3rem;
        color: var(--primary-color);
        word-spacing: 0.5rem;
        z-index: 99;
        font-weight: 700;
      }
    }

    /* .text {
  font-size: 1.25rem;
  font-weight: normal;
  margin-bottom: 1.5rem;
} */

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
  </style>
</head>

<body>
  <div class="container">
    <div class="certificate-container">
      <header class="cert-head">
        <div class="logo">
          <img src="/certs/firs/logo.png" />
        </div>
        <h2 class="noto-sans-kr-900 owner">FEDERAL INLAND REVENUE SERVICE</h2>
      </header>

      <div class="certificate">
        <div class="logo">
          <img src="/certs/firs/certlogo.png" alt="" />
        </div>
        <p class="text">
          OF PARTICIPATION <br />
          THIS IS TO CERTIFY THAT
        </p>
        <h3 class="issued-to dancing-script-700">{{ $user->firstname.' '.$user->lastname }}</h3>
      </div>

      <div class="main">
        <p>attended and successfully completed the</p>
        <h1 class="course">{{ $course->name }}</h1>
      </div>
      <div class="date-signature merriweather-500">
        <div class="from">
          <span>From:</span>
          <p class="date">{{ $started_date }}</p>
        </div>

        <div class="to">
          <span>to:</span>
          <div class="date">{{ $completed_date }}</div>
        </div>
      </div>
    </div>
  </div>
</body>

</html>