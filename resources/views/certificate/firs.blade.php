<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <title>Certificate of Completion</title>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+KR:wght@100..900&family=Merriweather:ital,opsz,wght@0,18..144,300..900;1,18..144,300..900&family=Dancing+Script:wght@400..700&family=Chiron+Sung+HK:ital,wght@0,200..900;1,200..900&display=swap" rel="stylesheet" />

  <style>
    body {
      font-family: "Noto Sans KR", sans-serif, Arial, sans-serif;
      background-color: white;
      margin: 0;
      padding: 0;
    }

    .container {
      width: 95rem;
      height: 58rem;
      margin: auto;
      background-image: url("/certs/assets/firs/bg.png");
      background-repeat: no-repeat;
      background-size: cover;
      padding-top: 64px;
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
    }

    .cert-head .logo img {
      width: 100%;
      height: auto;

    }

    .owner {
      font-weight: 900;
      font-size: 22px;
      color: #021b26;
      position: relative;
    }

    .certificate {
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: center;
      width: 100%;
    }

    .certificate .logo {
      width: 300px;
      height: 150px;
    }

    .certificate .logo img {
      width: 100%;
      height: auto;
    }

    .certificate .text {
      font-size: 16px;
      letter-spacing: 3px;
      line-height: 1.5;
      font-family: "Chiron Sung HK", serif, Georgia, serif;
      margin-top: -32px;
    }

    .issued-to {
      font-family: "Dancing Script", cursive, sans-serif;
      font-size: 64px;
      font-weight: 700;
      color: #021b26;
      margin-top: 8px;
      margin-bottom: 8px;
      padding-bottom: 5px;
    }


    .main {
      text-align: center;
    }

    .main p {
      font-size: 16px;
      color: #021b26;
    }

    .main .course {
      font-size: 28px;
      font-weight: 900;
      text-transform: uppercase;
    }

    .date-signature {
      font-family: "Chiron Sung HK", serif, Georgia, serif;
      font-size: 16px;
      font-weight: 500;
      width: 70%;
      display: flex;
      justify-content: space-between;
      position: absolute;
      bottom: 192px;
    }

    .date-signature .from,
    .date-signature .to {
      position: relative;
      font-weight: 500;
    }

    .date-signature .date {
      font-weight: 800;
      margin-left: 5px;
      border-bottom: 3px solid #021b26;
      padding-bottom: 4px;
    }
  </style>
</head>

<body>
  <div class="container">
    <div class="certificate-container">
      <header class="cert-head">
        <div class="logo">
          <img src="{{asset('certs/assets/firs/logo.png')}}" />
        </div>
        <h2 class="owner">FEDERAL INLAND REVENUE SERVICE</h2>
      </header>

      <div class="certificate">
        <div class="logo">
          <img src="{{asset('certs/assets/firs/certlogo.png')}}" />
        </div>
        <p class="text">
          OF PARTICIPATION <br />
          THIS IS TO CERTIFY THAT
        </p>
        <h3 class="issued-to">{{ $user->firstname . ' ' . $user->lastname }}</h3>
        <span style="height: 3px; width: 80%; background-color: #021b26;"></span>

      </div>

      <div class="main">
        <p>attended and successfully completed the</p>
        <h1 class="course">{{ $course->name }}</h1>
      </div>

      <div class="date-signature">
        <div class="from">
          <span>From:</span>
          <span class="date">{{ $start_date }}</span>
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