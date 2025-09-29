<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <title>Certificate of Completion</title>
  <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Tinos:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">

  <style>
    * {
      padding: 0;
      margin: 0;
      box-sizing: border-box;
    }

    @page {
      margin: 0;
      size: A4 landscape;
    }

    /* @font-face {
      font-family: 'Great Vibes';
      src: url("{{ url('certs/fonts/GreatVibes-Regular.ttf') }}") format("truetype");
      font-weight: normal;
      font-style: normal;
    } */

    body {
      font-family: "Tinos", "Times New Roman", serif;
      margin: 0;
      padding: 0;
      background-color: white;
      font-size: 16px;
      line-height: 1;
      -webkit-print-color-adjust: exact;
    }

    .container {
      /* width: 1122px; */
      /* height: 794px; */

      width: 1520px;
      height: 850px;
      margin: auto;
      background-image: url("{{ url('/certs/accions/bg.jpg') }}");
      background-repeat: no-repeat;
      background-size: 100% 100%;
      background-position: center;
      position: relative;
      overflow: hidden;
      margin: 0 auto;
    }

    .certificate-container {
      position: relative;
      width: 75%;
      height: 100%;
      margin: 0 auto;
      padding-top: 100px;
      text-align: left;
    }

    .top-section {
      margin-bottom: 20px;
      margin-top: 30px;
    }

    .start {
      font-size: 72px;
      color: rgb(246, 134, 46);
      margin: 0;
      font-weight: bold;
      letter-spacing: 6px;
      font-family: "Tinos", "Times New Roman", serif;
    }

    .finish {
      font-size: 26px;
      color: rgb(244, 161, 96);
      margin: 0;
      font-weight: 500;
      line-height: 1.4;
      letter-spacing: 10px;
      margin-bottom: 12px;
      font-family: "Tinos", "Times New Roman", serif;
    }

    .certifies {
      font-size: 21px;
      color: #000;
      font-weight: normal;
      margin: 0;
      font-family: "Tinos", "Times New Roman", serif;
    }

    .issued-to {
      font-size: 80px;
      font-family: 'Great Vibes', cursive;
      font-weight: 500;
      font-style: normal;
      color: rgb(246, 134, 46);
      word-spacing: 16px;
      margin-left: -30px;
      padding-top: 4px;
      line-height: 1.8;
      position: relative;
      z-index: 99;
    }

    .text {
      font-size: 20px;
      font-weight: normal;
      margin-bottom: 24px;
      font-family: "Tinos", "Times New Roman", serif;
    }

    .issued-date {
      width: 208px;
      margin-bottom: 96px;
    }

    .date {
      font-size: 18px;
      font-weight: 600;
      text-align: center;
      padding-bottom: 10px;
      border-bottom: 3px solid black;
      font-family: "Tinos", "Times New Roman", serif;
    }

    .signature {
      width: 208px;
      border-top: 3px solid black;
      text-align: center;
      font-family: "Tinos", "Times New Roman", serif;
    }

    .signature-image {
      /* position: absolute; */
      top: 0;
      left: 50%;
      /* transform: translateX(-50%); */
      /* width: 60%; */
      /* height: 64px; */
      /* background-image: url("{{ url('certs/signature.png') }}"); */
      background-repeat: no-repeat;
      background-position: center center;
      background-size: cover;
      margin-top: -72px;
    }

    .sign-name {
      font-weight: 800;
      font-size: 24px;
      margin-top: 13px;
      line-height: 1.6;
      font-family: "Tinos","Times New Roman", serif;
    }

    .title {
      font-size: 14px;
      font-weight: 600;
      font-family: "Tinos","Times New Roman", serif;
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
    }

    @media print {
      body {
        margin: 0;
        padding: 0;
      }

      .container {
        page-break-inside: avoid;
      }

      * {
        -webkit-print-color-adjust: exact !important;
        color-adjust: exact !important;
      }
    }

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
        <h3 class="issued-to primary-color">
          {{ $user->firstname . ' ' . $user->lastname }}
        </h3>
      </div>

      <p class="text">Has successfully completed {{ $course->name }} on</p>
      <div class="issued-date">
        <p class="date">{{ $completed_date }}</p>
      </div>

      <div class="signature">
        <div class="signature-image">
          <img src="{{ url('/certs/accions/signature.png') }}" width="200" alt="Signature" />
        </div>
        <p class="sign-name">Taiwo Joda</p>
        <p class="title">MD/CEO</p>
      </div>
    </div>
    <div class="logo">
      <img src="{{ url('/certs/accions/logox.png') }}" alt="Logo" />
    </div>
  </div>
</body>

</html>