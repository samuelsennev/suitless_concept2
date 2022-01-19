import axios from 'axios'
import Vuex from 'vuex'
import createPersistedState from 'vuex-persistedstate'

/**
 * Set up the user_from when a message is sent.
 */
export default new Vuex.Store({
    state: {
        user: {}
    },

    mutations: {
        setUserState: (state, value) => state.user = value
    },

    actions: {
        userStateAction: ({commit}) => {
            axios.get(route('api.getMe')).then(response => {
                const userResponse = response.data.user
                commit('setUserState', userResponse)
            })
        }
    },

    plugins: [
        createPersistedState()
    ]
})