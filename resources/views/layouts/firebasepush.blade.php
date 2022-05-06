<script type="module">


    // Import the functions you need from the SDKs you need
    import { initializeApp } from "https://www.gstatic.com/firebasejs/9.7.0/firebase-app.js";
    // If you enabled Analytics in your project, add the Firebase SDK for Google Analytics
    // import { analytics } from 'https://www.gstatic.com/firebasejs/9.7.0/firebase-analytics.js'

    // Add Firebase products that you want to use
    // import { auth } from 'https://www.gstatic.com/firebasejs/9.7.0/firebase-auth.js'
    // import { storage } from 'https://www.gstatic.com/firebasejs/9.7.0/firebase-storage.js'
    // import { firestore } from 'https://www.gstatic.com/firebasejs/9.7.0/firebase-firestore.js'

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
