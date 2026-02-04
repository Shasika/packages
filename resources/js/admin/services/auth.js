import Vue from 'vue';
import axios from 'axios';

var state = Vue.observable({
    user: null,
    authenticated: false,
    loaded: false,
});

var auth = {
    get user() {
        return state.user;
    },

    get authenticated() {
        return state.authenticated;
    },

    get loaded() {
        return state.loaded;
    },

    login: function (credentials) {
        return axios.get('/sanctum/csrf-cookie').then(function () {
            return axios.post('/api/admin/login', credentials);
        }).then(function (response) {
            state.user = response.data.user;
            state.authenticated = true;
            return response;
        });
    },

    logout: function () {
        return axios.post('/api/admin/logout').then(function () {
            state.user = null;
            state.authenticated = false;
        });
    },

    fetchUser: function () {
        return axios.get('/api/admin/user').then(function (response) {
            state.user = response.data.user;
            state.authenticated = true;
            state.loaded = true;
            return response;
        }).catch(function () {
            state.user = null;
            state.authenticated = false;
            state.loaded = true;
        });
    },
};

export default auth;
