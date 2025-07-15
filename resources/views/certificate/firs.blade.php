<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Certificate of Completion</title>

  <!-- Google Fonts - Consider downloading locally for better PDF reliability -->
  <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400..700&display=swap" rel="stylesheet" />

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    @page {
      margin: 0;
      size: A4 landscape;
      /* Explicitly set page size */
    }

    body {
      font-family: "Arial", sans-serif;
      background-color: white;
      margin: 0;
      padding: 0;
      -webkit-print-color-adjust: exact;
      /* Ensure colors print correctly */
    }

    .container {
      width: 1520px;
      /* Fixed px instead of rem for PDF reliability */
      height: 928px;
      /* Fixed px instead of rem for PDF reliability */
      margin: auto;
      background-image: url("{{ asset('certs/firs/bg.png') }}");
      /* Use absolute path in production */
      background-repeat: no-repeat;
      background-size: cover;
      background-position: center;
      padding-top: 64px;
      position: relative;
      overflow: hidden;
      /* Prevent content overflow */
    }

    .certificate-container {
      width: 75%;
      margin: 0 auto;
      display: flex;
      flex-direction: column;
      align-items: center;
      height: 100%;
      position: relative;
    }

    .cert-head {
      display: flex;
      flex-direction: column;
      align-items: center;
      margin-bottom: 20px;
    }

    .cert-head .logo {
      width: 200px;
      height: 150px;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .cert-head .logo img {
      max-width: 100%;
      max-height: 100%;
      width: auto;
      height: auto;
    }

    .owner {
      font-weight: 900;
      font-size: 22px;
      color: #021b26;
      position: relative;
      margin-top: 10px;
    }

    .certificate {
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: center;
      width: 100%;
      margin-bottom: 30px;
    }

    .certificate .logo {
      width: 300px;
      height: 150px;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .certificate .logo img {
      max-width: 100%;
      max-height: 100%;
      width: auto;
      height: auto;
    }

    .certificate .text {
      font-size: 16px;
      letter-spacing: 3px;
      line-height: 1.5;
      font-family: "Chiron Sung HK", serif, Georgia, serif;
      margin-top: -20px;
      color: #021b26;
    }

    .issued-to {
      font-family: "Dancing Script", cursive, sans-serif;
      font-size: 64px;
      font-weight: 700;
      color: #021b26;
      margin-top: 8px;
      margin-bottom: 8px;
      padding-bottom: 5px;
      word-wrap: break-word;
      /* Handle long names */
      max-width: 100%;
    }

    .name-underline {
      height: 3px;
      width: 80%;
      background-color: #021b26;
      margin: 10px 0;
    }

    .main {
      text-align: center;
      margin-bottom: 50px;
    }

    .main p {
      font-size: 16px;
      color: #021b26;
      margin-bottom: 10px;
    }

    .main .course {
      font-size: 28px;
      font-weight: 900;
      text-transform: uppercase;
      color: #021b26;
      line-height: 1.2;
      word-wrap: break-word;
      /* Handle long course names */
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
      left: 50%;
      transform: translateX(-50%);
      /* Center the date-signature section */
    }

    .date-signature .from,
    .date-signature .to {
      position: relative;
      font-weight: 500;
      color: #021b26;
    }

    .date-signature .date {
      font-weight: 800;
      margin-left: 5px;
      border-bottom: 3px solid #021b26;
      padding-bottom: 4px;
      display: inline-block;
      min-width: 120px;
      /* Ensure consistent spacing */
    }

    .director {
      min-width: 320px;
      position: absolute;
      bottom: 75px;
      left: 50%;
      transform: translateX(-50%);
      text-align: center;
    }

    .director .signature {
      border-bottom: 3px solid #021b26;
      width: 100%;
      text-align: center;
      margin-bottom: 10px;
    }

    .director .signature img {
      margin-bottom: -20px;
    }

    .director h2 {
      font-weight: 800;
      font-size: 20px;
      line-height: 24px;
      margin-bottom: 12px;
    }

    .director p {
      color: red;
      font-weight: 600;
    }

    /* Fallback fonts for PDF generation */
    .fallback-font {
      font-family: Arial, sans-serif;
    }

    /* Print-specific styles */
    @media print {
      body {
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
      }

      .container {
        page-break-inside: avoid;
      }
    }
  </style>
</head>

<body>
  <div class="container">
    <div class="certificate-container">
      <header class="cert-head">
        <div class="logo">
          <img src="{{ asset('certs/firs/logo.png') }}" alt="FIRS Logo" />
        </div>
        <h2 class="owner">FEDERAL INLAND REVENUE SERVICE</h2>
      </header>

      <div class="certificate">
        <div class="logo">
          <img src="{{ asset('certs/firs/certlogo.png') }}" alt="Certificate Logo" />
        </div>
        <p class="text">
          OF PARTICIPATION <br />
          THIS IS TO CERTIFY THAT
        </p>
        <h3 class="issued-to">{{ $user->firstname . ' ' . $user->lastname }}</h3>
        <div class="name-underline"></div>
      </div>

      <div class="main">
        <p>attended and successfully completed the</p>
        <h1 class="course">{{ $course->name }}</h1>
      </div>

      <div class="date-signature">
        <div class="from">
          <span>From:</span>
          <span class="date">{{ $started_date }}</span>
        </div>

        <div class="to">
          <span>To:</span>
          <span class="date">{{ $completed_date }}</span>
        </div>
      </div>

       <div class="director">
          <div class="signature">
            <img src="{{ asset('certs/firs/signature.png')}}" width="130" />
          </div>
          <h2>
            Director, Career and Skills <br />
            Development Department
          </h2>
          <p>....Simplifying Tax, Maximising Revenue.</p>
        </div>
    </div>
  </div>
</body>

</html>