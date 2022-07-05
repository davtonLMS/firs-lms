<script src="https://www.gstatic.com/firebasejs/8.3.2/firebase.js"></script>

<script>
        var firebaseConfig = {
            apiKey: "{{ getConfig('app.firebaseApiKey') }}",
            authDomain: "{{ getConfig('app.firebaseAuthDomain') }}",
            databaseURL: 'https://davtonlms-6d1b2.firebaseio.com',
            projectId: "{{ getConfig('app.firebaseProjectId') }}",
            storageBucket: "{{ getConfig('app.firebaseStorageBucket') }}",
            messagingSenderId: "{{ getConfig('app.firebaseMessagingSenderId') }}",
            appId: "{{ getConfig('app.firebaseAppId') }}",
            // measurementId: 'G-measurement-id',
        };
        firebase.initializeApp(firebaseConfig);
        const messaging = firebase.messaging();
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
                        {{--url: '{{ url("/store/token") }}',--}}
                        type: 'POST',
                        data: {
                            token: response
                        },
                        dataType: 'JSON',
                        success: function (response) {
                            console.log(response)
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
            const title = payload.notification.title;
            const options = {
                body: payload.notification.body,
                icon: payload.notification.icon,
            };
            new Notification(title, options);
        });
</script>
