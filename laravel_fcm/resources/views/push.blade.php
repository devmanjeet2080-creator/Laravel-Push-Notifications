<!DOCTYPE html>
<html>

<head>
    <title>Laravel 12 Web Push</title>
</head>

<body>

    @if(session('success'))
    <p style="color: green">{{ session('success') }}</p>
    @endif

    @if(session('error'))
    <p style="color: red">{{ session('error') }}</p>
    @endif

    <button onclick="enableNotifications()">Enable Notifications</button>
    Device Token: {{ $fcm_token ?? '' }}
    <form method="POST" action="{{ route('send.push') }}">
        @csrf
        <button type="submit">Send Push</button>
    </form>

    <!-- Firebase v12 Modular SDK -->
    <script type="module">
        import {
            initializeApp
        } from "https://www.gstatic.com/firebasejs/12.8.0/firebase-app.js";
        import {
            getMessaging,
            getToken,
            onMessage
        } from "https://www.gstatic.com/firebasejs/12.8.0/firebase-messaging.js";

        const firebaseConfig = {
            apiKey: "AIzaSyAn7pSuY1y7f7V3uH4KUyXfLMw_W1NrDdo",
            authDomain: "yaillow-app.firebaseapp.com",
            projectId: "yaillow-app",
            storageBucket: "yaillow-app.firebasestorage.app",
            messagingSenderId: "478218626029",
            appId: "1:478218626029:web:a5ffebaca446560da1bde4",
            measurementId: "G-VLS7DDLNZC"
        };

        const app = initializeApp(firebaseConfig);
        const messaging = getMessaging(app);
        // 1. FOREGROUND LISTENER
        // This solves your issue of notifications not showing while active on the site
        onMessage(messaging, (payload) => {
            console.log('[main] Foreground message received', payload);

            const title = payload.data?.title || "New Message";
            const options = {
                body: payload.data?.body,
                icon: payload.data?.image || '/logo.png',
                data: {
                    url: payload.data.url
                }
            };

            // Explicitly create a notification since the browser silences foreground FCM
            const notification = new Notification(title, options);

            notification.onclick = (event) => {
                event.preventDefault();
                console.log(notification.data.url);
                window.open(notification.data.url, '_blank');
            };
        });

        async function enableNotifications() {
            try {
                console.log('Requesting permission...');
                const permission = await Notification.requestPermission();

                if (permission !== 'granted') {
                    alert('Notification permission denied.');
                    return;
                }

                // 1. MANUALLY REGISTER THE SERVICE WORKER FIRST
                const registration = await navigator.serviceWorker.register('/firebase-messaging-sw.js', {
                    scope: '/' // This ensures it works for the whole domain
                });
                console.log('Service Worker registered:', registration);

                // 2. PASS THE REGISTRATION TO GETTOKEN
                const token = await getToken(messaging, {
                    vapidKey: 'BNVDddP8qhYg59g1Y9oZBxw2PQrCy8mhQPFgGfjM6sxdNOOvj0ZU1heJgPIcZsMt9B5IPAHcRUZeCPM77YZ-LcI',
                    serviceWorkerRegistration: registration // <--- THIS IS THE KEY FIX
                });

                console.log('FCM Token:', token);

                // 3. SEND TO SERVER
                await fetch("{{ route('save.fcm.token') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        fcm_token: token
                    })
                });

                console.log('Notifications enabled!');
            } catch (err) {
                console.error('Error enabling notifications:', err);
            }
        }

        window.enableNotifications = enableNotifications;
    </script>
</body>

</html>