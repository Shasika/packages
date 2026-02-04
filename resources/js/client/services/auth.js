import Vue from 'vue';
import axios from 'axios';

var CACHE_KEY = 'client_auth_cache';
var CACHE_DURATION = 5 * 60 * 1000; // 5 minutes

// Try to restore from cache on init
var cached = null;
try {
    var stored = sessionStorage.getItem(CACHE_KEY);
    if (stored) {
        cached = JSON.parse(stored);
        if (cached.timestamp && (Date.now() - cached.timestamp) > CACHE_DURATION) {
            cached = null;
            sessionStorage.removeItem(CACHE_KEY);
        }
    }
} catch (e) {
    cached = null;
}

var state = Vue.observable({
    user: cached ? cached.user : null,
    authenticated: cached ? cached.authenticated : false,
    loaded: cached ? true : false,
});

function saveToCache() {
    try {
        sessionStorage.setItem(CACHE_KEY, JSON.stringify({
            user: state.user,
            authenticated: state.authenticated,
            timestamp: Date.now(),
        }));
    } catch (e) {
        // Ignore storage errors
    }
}

function clearCache() {
    try {
        sessionStorage.removeItem(CACHE_KEY);
    } catch (e) {
        // Ignore storage errors
    }
}

var auth = {
    get user() {
        return state.user;
    },

    set user(value) {
        state.user = value;
    },

    get authenticated() {
        return state.authenticated;
    },

    get loaded() {
        return state.loaded;
    },

    login: function (credentials) {
        return axios.get('/sanctum/csrf-cookie').then(function () {
            return axios.post('/api/client/login', credentials);
        }).then(function (response) {
            state.user = response.data.user;
            state.authenticated = true;
            state.loaded = true;
            saveToCache();
            return response;
        });
    },

    register: function (data) {
        return axios.get('/sanctum/csrf-cookie').then(function () {
            return axios.post('/api/client/register', data);
        });
    },

    logout: function () {
        return axios.post('/api/client/logout').then(function () {
            state.user = null;
            state.authenticated = false;
            clearCache();
        });
    },

    fetchUser: function () {
        // If already loaded from cache, validate in background
        if (state.loaded && state.authenticated) {
            axios.get('/api/client/user').then(function (response) {
                state.user = response.data.user;
                saveToCache();
            }).catch(function () {
                state.user = null;
                state.authenticated = false;
                state.loaded = true;
                clearCache();
            });
            return Promise.resolve();
        }

        return axios.get('/api/client/user').then(function (response) {
            state.user = response.data.user;
            state.authenticated = true;
            state.loaded = true;
            saveToCache();
            return response;
        }).catch(function () {
            state.user = null;
            state.authenticated = false;
            state.loaded = true;
            clearCache();
        });
    },
};

export default auth;
