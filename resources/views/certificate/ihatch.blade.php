<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Baskervville:ital@0;1&display=swap"
      rel="stylesheet"
    />

    <title>iHatch Certificate</title>
    <style>
      body {
        font-family: "Baskervville", serif;
        margin: 0;
        padding: 0;
        background-color: white;
      }
      .certificate-container {
        background-image: url("/certs/assetsiHatch/bg.png"); 
        background-repeat: no-repeat;
        background-position: center;
        background-size: contain;
        width: 70rem;
        height: 50rem;
        background-color: white;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        display: flex;
        justify-content: center;
        align-items: center;
        flex-direction: column;
        margin: 0 auto;
      }

      .ihatch-logo {
        height: 3.5rem;
        margin-top: 3rem;
      }

      .top-section {
        text-align: center;
        margin-top: 2rem;

        & > * {
          margin: 0;
          font-weight: 100;
        }

        h1 {
          font-size: 4.5rem;
          color: #006633;
        }

        h2 {
          font-size: 1.5rem;
          letter-spacing: 0.5rem;
        }
      }

      .name-section {
        margin-top: 5rem;
        text-align: center;
        width: 70%;

        h2 {
          color: #006633;
          font-size: 5rem;
          margin: 0;
          border-bottom: 2px solid #daa520;
          font-weight: 100;
          text-transform: capitalize;
        }

        p {
          font-size: 1rem;
        }
      }

      .seal {
        height: 10rem;
      }

      .bottom-section {
        display: flex;
        justify-content: center;
        align-items: center;
        width: 100%;
        padding: 0 5rem;
        margin-top: 2rem;
        gap: 0.5rem;
        margin-bottom: 4rem;

        img {
          height: 4rem;
          margin: 0 1rem;
        }
      }
    </style>
  </head>
  <body>
    <div class="certificate-container">
      <img class="ihatch-logo" src="{{ asset('certs/assetsiHatch/ihatch.jpeg') }}" alt="Ihatch" />

      <div class="top-section">
        <h1>NOTICE</h1>
        <h2>OF COURSE COMPLETION on {{ $completed_date }}</h2>
      </div>

      <div class="name-section">
        <h2>{{ $user->firstname.' '.$user->lastname }}</h2>
        <p>
            This is to notify that the above name has completed the {{ $course->name }} training/course
        </p>
      </div>

      <img class="seal" src=" {{ asset('certs/assetsiHatch/logo.png') }}" alt="Seal" />

      <div class="bottom-section">
        <img src="{{ asset('certs/assetsiHatch/nigeria.png') }} " alt="Nigeria Logo" />
        <img src="{{ asset('certs/assetsiHatch/nitda.jpg') }}" alt="Nitda Logo" />
        <img src="{{ asset('certs/assetsiHatch/ond.png') }}" alt="Ondi Logo" />
        <img src="{{ asset('certs/assetsiHatch/sn.jpeg') }}" alt="StartUp Nigeria Logo" />
        <img src="{{ asset('certs/assetsiHatch/jica.png') }}" alt="Jica Logo" />
      </div>
    </div>
  </body>
</html>
