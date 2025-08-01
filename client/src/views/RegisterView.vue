<template>
  <div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
      <div>
        <h2 class="mt-6 text-center text-3xl font-extrabold text-red-600">
          Create your account
        </h2>
      </div>
      <form class="mt-8 space-y-6" @submit.prevent="handleRegister">
        <div class="rounded-md shadow-sm -space-y-px">
          <div>
            <input
              v-model="form.name"
              name="name"
              type="text"
              required
              :class="[
                'appearance-none rounded-none relative block w-full px-3 py-2 border placeholder-gray-500 text-gray-900 rounded-t-md focus:outline-none focus:ring-red-500 focus:border-red-500 focus:z-10 sm:text-sm',
                errors.name ? 'border-red-500' : 'border-gray-300'
              ]"
              placeholder="Full name"
            />
            <p v-if="errors.name" class="text-red-500 text-xs mt-1">{{ errors.name[0] }}</p>
          </div>
          <div>
            <input
              v-model="form.email"
              name="email"
              type="email"
              required
              :class="[
                'appearance-none rounded-none relative block w-full px-3 py-2 border placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-red-500 focus:border-red-500 focus:z-10 sm:text-sm',
                errors.email ? 'border-red-500' : 'border-gray-300'
              ]"
              placeholder="Email address"
            />
            <p v-if="errors.email" class="text-red-500 text-xs mt-1">{{ errors.email[0] }}</p>
          </div>
          <div>
            <input
              v-model="form.password"
              name="password"
              type="password"
              required
              :class="[
                'appearance-none rounded-none relative block w-full px-3 py-2 border placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-red-500 focus:border-red-500 focus:z-10 sm:text-sm',
                errors.password ? 'border-red-500' : 'border-gray-300'
              ]"
              placeholder="Password"
            />
            <p v-if="errors.password" class="text-red-500 text-xs mt-1">{{ errors.password[0] }}</p>
          </div>
          <div>
            <input
              v-model="form.password_confirmation"
              name="password_confirmation"
              type="password"
              required
              :class="[
                'appearance-none rounded-none relative block w-full px-3 py-2 border placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-red-500 focus:border-red-500 focus:z-10 sm:text-sm',
                errors.password_confirmation ? 'border-red-500' : 'border-gray-300'
              ]"
              placeholder="Confirm password"
            />
            <p v-if="errors.password_confirmation" class="text-red-500 text-xs mt-1">{{ errors.password_confirmation[0] }}</p>
          </div>
          <div>
            <input
              v-model="form.skill"
              name="skill"
              type="number"
              min="0"
              max="100"
              required
              :class="[
                'appearance-none rounded-none relative block w-full px-3 py-2 border placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-red-500 focus:border-red-500 focus:z-10 sm:text-sm',
                errors.skill ? 'border-red-500' : 'border-gray-300'
              ]"
              placeholder="Skill level (0-100)"
            />
            <p v-if="errors.skill" class="text-red-500 text-xs mt-1">{{ errors.skill[0] }}</p>
          </div>
          <div>
            <textarea
              v-model="form.bio"
              name="bio"
              required
              :class="[
                'appearance-none rounded-none relative block w-full px-3 py-2 border placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-red-500 focus:border-red-500 focus:z-10 sm:text-sm',
                errors.bio ? 'border-red-500' : 'border-gray-300'
              ]"
              placeholder="Bio (minimum 20 characters, maximum 100 characters)"
              rows="3"
            ></textarea>
            <p v-if="errors.bio" class="text-red-500 text-xs mt-1">{{ errors.bio[0] }}</p>
          </div>
          <div>
            <select
              v-model="form.training_center_id"
              name="training_center_id"
              required
              :class="[
                'appearance-none rounded-none relative block w-full px-3 py-2 border placeholder-gray-500 text-gray-900 rounded-b-md focus:outline-none focus:ring-red-500 focus:border-red-500 focus:z-10 sm:text-sm',
                errors.training_center_id ? 'border-red-500' : 'border-gray-300'
              ]"
            >
              <option value="">Select training center</option>
              <option v-for="center in trainingCenters" :key="center.id" :value="center.id">
                {{ center.name }}
              </option>
            </select>
            <p v-if="errors.training_center_id" class="text-red-500 text-xs mt-1">{{ errors.training_center_id[0] }}</p>
          </div>
        </div>

        <div>
          <button
            type="submit"
            :disabled="loading"
            class="group relative w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 disabled:opacity-50"
          >
            {{ loading ? 'Creating account...' : 'Create account' }}
          </button>
        </div>

        <div class="text-center">
          <router-link to="/login" class="text-red-600 hover:text-red-500">
            Already have an account? Sign in here
          </router-link>
        </div>
      </form>
    </div>
  </div>
</template>

<script>
import api from '@/services/api';

export default {
  name: 'RegisterView',
  data() {
    return {
      form: {
        name: '',
        email: '',
        password: '',
        password_confirmation: '',
        skill: '',
        bio: '',
        training_center_id: '',
      },
      trainingCenters: [],
      loading: false,
      errors: {},
    };
  },
  async mounted() {
    console.log('RegisterView mounted, loading training centers...');
    try {
      const response = await api.getTrainingCenters();
      console.log('Training centers API response:', response);
      console.log('Training centers data:', response.data);
      this.trainingCenters = response.data.data;
      console.log('Training centers loaded:', this.trainingCenters);
    } catch (error) {
      console.error('Error loading training centers:', error);
      console.error('Error response:', error.response);
      console.error('Error details:', error.response?.data);
      console.error('Error status:', error.response?.status);
    }
  },
  methods: {
    async handleRegister() {
      this.loading = true;
      this.errors = {};
      
      try {
        const response = await api.register(this.form);
        localStorage.setItem('auth_token', response.data.data.token);
        localStorage.setItem('user', JSON.stringify(response.data.data.user));
        this.$router.push('/');
      } catch (error) {
        console.error('Registration error:', error);
        
        if (error.response?.status === 422) {
          // Validation errors
          this.errors = error.response.data.errors || {};
          console.error('Validation errors:', this.errors);
        } else {
          // Other errors
          alert('Registration failed. Please check your input.');
        }
      } finally {
        this.loading = false;
      }
    },
  },
};
</script>