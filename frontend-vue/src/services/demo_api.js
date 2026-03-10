import axios from "axios";

const demo_api = {
    /**
     * Fetch dummy user data from reqres.in
     */
    async fetchUsersData() {
        try {
            const response = await axios.get("https://reqres.in/api/users", {
                headers: {
                    "x-api-key": "reqres_a25247ab4019446da7aa55d5e5fdc62b",
                },
            });
            return response.data;
        } catch (error) {
            throw error.response?.data || error.message;
        }
    },
};

export default demo_api;
