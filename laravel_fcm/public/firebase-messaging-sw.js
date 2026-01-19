importScripts(
    "https://www.gstatic.com/firebasejs/12.8.0/firebase-app-compat.js",
);
importScripts(
    "https://www.gstatic.com/firebasejs/12.8.0/firebase-messaging-compat.js",
);

firebase.initializeApp({
    apiKey: "AIzaSyAn7pSuY1y7f7V3uH4KUyXfLMw_W1NrDdo",
    authDomain: "yaillow-app.firebaseapp.com",
    projectId: "yaillow-app",
    messagingSenderId: "478218626029",
    appId: "1:478218626029:web:a5ffebaca446560da1bde4",
});

const messaging = firebase.messaging();

// FIREBASE WAY: This replaces your "push" listener
messaging.onBackgroundMessage((payload) => {
    console.log("Received background message ", payload);
    if (payload.notification) {
        console.log("Notification handled by browser automatically.");
        return;
    }

    const notificationTitle =
        payload.notification?.title || payload.data?.title || "New Message";
    const notificationOptions = {
        body: payload.notification?.body || payload.data?.body,
        icon: payload.notification?.image || payload.data?.image || "/logo.png",
        data: {
            // Firebase usually puts the link in fcm_options.link or a custom data field
            url: payload.data.url,
        },
    };

    return self.registration.showNotification(
        notificationTitle,
        notificationOptions,
    );
});

// NATIVE WAY: This handles the click
self.addEventListener("notificationclick", (event) => {
    event.notification.close();
    const url = event.notification.data?.url || "/";
    event.waitUntil(
        clients
            .matchAll({ type: "window", includeUncontrolled: true })
            .then((clientsArr) => {
                for (const client of clientsArr) {
                    if (client.url === url && "focus" in client) {
                        return client.focus();
                    }
                }
                return clients.openWindow(url);
            }),
    );
});
