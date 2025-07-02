<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <title>Certificate of Completion</title>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+KR:wght@100..900&display=swap" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Merriweather:ital,opsz,wght@0,18..144,300..900;1,18..144,300..900&display=swap" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400..700&display=swap" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Chiron+Sung+HK:ital,wght@0,200..900;1,200..900&display=swap" rel="stylesheet" />

  <style>
    body {
      font-family: "Noto Sans KR", sans-serif;
      background-color: white;
      margin: 0;
      padding: 0;
    }

    .container {
      width: 1344px;
      /* 95rem * 14.14px */
      height: 816px;
      margin: auto;
      background-image: url("assets/bg.png");
      background-repeat: no-repeat;
      background-size: 100% 100%;
      padding-top: 4rem;
      position: relative;
    }

    .certificate-container {
      width: 75%;
      margin: 0 auto;
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    .cert-head {
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    .cert-head .logo {
      width: 200px;
      height: 150px;
      /* margin-bottom: -1rem; */
    }

    .cert-head .logo img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .owner {
      font-weight: 900;
      font-size: 1.35rem;
      color: #021b26;
      /* margin-top: -1rem; */
    }

    .certificate {
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: center;
    }

    .certificate .logo {
      width: 300px;
      height: 150px;
      margin-top: -1rem;
    }

    .certificate .logo img {
      width: 100%;
      height: auto;
      /* object-fit: contain; */
    }

    .certificate .text {
      font-size: 1rem;
      letter-spacing: 3px;
      line-height: 1.5;
      font-family: "Chiron Sung HK", serif;
      margin-top: -1rem;
    }

    .issued-to {
      font-family: "Dancing Script", cursive;
      font-size: 3rem;
      font-weight: 700;
      color: #021b26;
      margin-top: 0.5rem;
      border-bottom: 4px solid black;
    }

    .main p {
      font-size: 1rem;
      color: #021b26;
      /* margin: 1rem 0 0.5rem; */
      margin-top: -1rem;
    }

    .main .course {
      font-size: 1.75rem;
      font-weight: 900;
    }

    .date-signature {
      font-family: "Chiron Sung HK", serif;
      font-size: 1rem;
      font-weight: 500;
      width: 70%;
      display: flex;
      justify-content: space-between;
      margin-top: 4rem;
      position: absolute;
      bottom: 12rem;
    }

    .date-signature .from,
    .date-signature .to {
      position: relative;
    }

    .date-signature .date {
      font-weight: 800;
      margin-left: 5px;
    }

    .date-signature .from::after,
    .date-signature .to::after {
      content: "";
      position: absolute;
      width: 150px;
      height: 2px;
      background-color: black;
      bottom: -5px;
    }

    .date-signature .from::after {
      left: 53px;
    }

    .date-signature .to::after {
      left: 33px;
    }
  </style>
</head>

<body>
  <div class="container">
    <div class="certificate-container">
      <header class="cert-head">
        <div class="logo">
          <img src="/certs/firs/assets/logo.png" />
        </div>
        <h2 class="owner">FEDERAL INLAND REVENUE SERVICE</h2>
      </header>

      <div class="certificate">
        <div class="logo">
          <img src="/certs/firs/assets/certlogo.png" />
        </div>
        <p class="text">
          OF PARTICIPATION <br />
          THIS IS TO CERTIFY THAT
        </p>
        <h3 class="issued-to">{{ $user->firstname . ' ' . $user->lastname }}</h3>
      </div>

      <div class="main">
        <p>attended and successfully completed the</p>
        <h1 class="course">{{ $course->name }}</h1>
      </div>

      <div class="date-signature">
        <div class="from">
          <span>From:</span>
          <span class="date">{{ $start_date_from }}</span>
        </div>

        <div class="to">
          <span>To:</span>
          <span class="date">{{ $completed_date }}</span>
        </div>
      </div>
    </div>
  </div>
</body>

</html>