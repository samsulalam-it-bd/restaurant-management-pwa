// src/firebase.js
import { initializeApp } from "firebase/app";
import { getFirestore } from "firebase/firestore";
import { getAuth } from "firebase/auth";

let app;
let db;
let auth;

/**
 * Initializes Firebase with dynamic configuration.
 * Usually called from useAppData after settings are loaded.
 */
export const initFirebase = (config) => {
    if (!config.apiKey || !config.projectId) {
        console.warn("Firebase config is missing in settings. Live tracking and chat will not work.");
        return null;
    }

    try {
        const firebaseConfig = {
            apiKey: config.apiKey,
            authDomain: `${config.projectId}.firebaseapp.com`,
            projectId: config.projectId,
            storageBucket: `${config.projectId}.firebasestorage.app`,
            messagingSenderId: config.senderId,
            appId: config.appId
        };

        app = initializeApp(firebaseConfig);
        db = getFirestore(app);
        auth = getAuth(app);

        console.log("🔥 Firebase Initialized Successfully!");
        return { app, db, auth };
    } catch (error) {
        console.error("Firebase initialization failed:", error);
        return null;
    }
};

export { db, auth };
