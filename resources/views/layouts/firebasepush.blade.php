<script type="module">


    // Import the functions you need from the SDKs you need
    import { initializeApp } from "https://www.gstatic.com/firebasejs/9.7.0/firebase-app.js";

    // import firebase from "firebase/app"
    import "firebase/storage"
    import "firebase/auth"

    // TODO: Add SDKs for Firebase products that you want to use
    // https://firebase.google.com/docs/web/setup#available-libraries

    // Your web app's Firebase configuration
    const firebaseConfig = {
        apiKey: "{{ getConfig('app.firebaseApiKey') }}",
        authDomain: "{{ getConfig('app.firebaseAuthDomain') }}",
        projectId: "{{ getConfig('app.firebaseProjectId') }}",
        storageBucket: "{{ getConfig('app.firebaseStorageBucket') }}",
        messagingSenderId: "{{ getConfig('app.firebaseMessagingSenderId') }}",
        appId: "{{ getConfig('app.firebaseAppId') }}"
    };

    // Initialize Firebase
    const app = initializeApp(firebaseConfig);
</script>
