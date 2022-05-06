// Give the service worker access to Firebase Messaging.
// Note that you can only use Firebase Messaging here. Other Firebase libraries
// are not available in the service worker.importScripts('https://www.gstatic.com/firebasejs/7.23.0/firebase-app.js');
importScripts('https://www.gstatic.com/firebasejs/8.3.2/firebase-app.js');
importScripts('https://www.gstatic.com/firebasejs/8.3.2/firebase-messaging.js');
/*
Initialize the Firebase app in the service worker by passing in the messagingSenderId.
*/
firebase.initializeApp({
    apiKey: 'AIzaSyDoqWSNFiu9-Rhf7x0CnzIz2B9X80vTdB0',
    authDomain: 'davtonlms-6d1b2.firebaseapp.com',
    // databaseURL: 'https://davtonlms-6d1b2.firebaseio.com',
    projectId: 'davtonlms-6d1b2',
    storageBucket: 'davtonlms-6d1b2.appspot.com',
    messagingSenderId: '21210826075',
    appId: '1:21210826075:web:cbe24f718b53fae574c67e',
    // measurementId: 'G-measurement-id',
});

// Retrieve an instance of Firebase Messaging so that it can handle background
// messages.
const messaging = firebase.messaging();
messaging.setBackgroundMessageHandler(function (payload) {
    console.log("Message received.", payload);
    const title = "Hello world is awesome";
    const options = {
        body: "Your notificaiton message .",
        icon: "/firebase-logo.png",
    };
    return self.registration.showNotification(
        title,
        options,
    );
});
