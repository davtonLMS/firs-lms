<script src="https://www.gstatic.com/firebasejs/8.3.2/firebase.js"></script>
{{--<script src="https://www.gstatic.com/firebasejs/8.3.2/firebase-app.js"></script>--}}
{{--<script src="https://www.gstatic.com/firebasejs/8.3.2/firebase-messaging.js"></script>--}}
{{--importScripts('https://www.gstatic.com/firebasejs/8.3.2/firebase-app.js');--}}
{{--importScripts('https://www.gstatic.com/firebasejs/8.3.2/firebase-messaging.js');--}}

<script>
        var firebaseConfig = {
            apiKey: "{{ getConfig('app.firebaseApiKey') }}",
            authDomain: "{{ getConfig('app.firebaseAuthDomain') }}",
            // databaseURL: 'https://project-id.firebaseio.com',
            projectId: "{{ getConfig('app.firebaseProjectId') }}",
            storageBucket: "{{ getConfig('app.firebaseStorageBucket') }}",
            messagingSenderId: "{{ getConfig('app.firebaseMessagingSenderId') }}",
            appId: "{{ getConfig('app.firebaseAppId') }}",
            // measurementId: 'G-measurement-id',
        };
        firebase.initializeApp(firebaseConfig);
        const messaging = firebase.messaging();
        // console.log(messaging)
        function startFCM() {
            messaging
                .requestPermission()
                .then(function () {
                    return messaging.getToken()
                })
                .then(function (response) {
                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });
                    $.ajax({
                        url: '{{ route("store.token") }}',
                        type: 'POST',
                        data: {
                            token: response
                        },
                        dataType: 'JSON',
                        success: function (response) {
                            alert('Token stored.');
                        },
                        error: function (error) {
                            alert(error);
                        },
                    });
                }).catch(function (error) {
                alert(error);
            });
        }

        messaging.onMessage(function (payload) {
            console.log("Message received.", payload);
            const title = payload.notification.title;
            const options = {
                body: payload.notification.body,
                icon: payload.notification.icon,
            };
            new Notification(title, options);
        });




        // const messaging = firebase.messaging();
        // messaging.setBackgroundMessageHandler(function (payload) {
        //     console.log("Message received.", payload);
        //     const title = "Hello world is awesome";
        //     const options = {
        //         body: "Your notificaiton message .",
        //         icon: "/firebase-logo.png",
        //     };
        //     return self.registration.showNotification(
        //         title,
        //         options,
        //     );
        // });
</script>
