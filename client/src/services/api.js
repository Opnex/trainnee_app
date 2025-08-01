import axios from 'axios';

const apiClient = axios.create({
    baseURL: 'http://localhost:8000/api',
    headers: {
        'Content-Type': 'application/json',
    },
});

// Add request interceptor to include token
apiClient.interceptors.request.use(
    (config) => {
        const token = localStorage.getItem('auth_token');
        if (token) {
            config.headers.Authorization = `Bearer ${token}`;
        }
        return config;
    },
    (error) => {
        return Promise.reject(error);
    }
);

// Add response interceptor to handle auth errors
apiClient.interceptors.response.use(
    (response) => response,
    (error) => {
        if (error.response?.status === 401) {
            localStorage.removeItem('auth_token');
            localStorage.removeItem('user');
            window.location.href = '/login';
        }
        return Promise.reject(error);
    }
);

export default {
    // Auth methods
    register(data) {
        return apiClient.post('/register', data);
    },
    login(data) {
        return apiClient.post('/login', data);
    },
    logout() {
        return apiClient.post('/logout');
    },
    getUser() {
        return apiClient.get('/user');
    },

    // Trainee methods
    getTrainees(params = {}) {
        return apiClient.get('/trainees', { params });
    },
    getTraineeById(id) {
        return apiClient.get(`/trainees/${id}`);
    },
    createTrainee(data) {
        return apiClient.post('/trainees', data);
    },
    updateTrainee(id, data) {
        return apiClient.put(`/trainees/${id}`, data);
    },
    deleteTrainee(id) {
        return apiClient.delete(`/trainees/${id}`);
    },
    getTrainingCenters() {
        return apiClient.get('/training-centers');
    },
};

// GET /trainees calls the index method.
// GET /trainees/{id} calls the show method.
// POST /trainees calls the store method.
// PUT /trainees/{id} calls the update method.
// DELETE /trainees/{id} calls the destroy method.