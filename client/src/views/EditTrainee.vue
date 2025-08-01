<template>
  <div class="min-h-screen bg-gray-50">
    <!-- Navigation Header -->
    <nav class="bg-white shadow-sm border-b">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
          <div class="flex items-center">
            <router-link to="/" class="text-xl font-semibold text-gray-900 hover:text-indigo-600">
              Trainee Network
            </router-link>
          </div>
          <div class="flex items-center space-x-4">
            <router-link 
              to="/trainees" 
              class="text-indigo-600 hover:text-indigo-500 px-3 py-2 rounded-md text-sm font-medium"
            >
              Back to Trainees
            </router-link>
            <button 
              @click="handleLogout" 
              class="text-red-600 hover:text-red-500 px-3 py-2 rounded-md text-sm font-medium"
            >
              Logout
            </button>
          </div>
        </div>
      </div>
    </nav>

    <!-- Main Content -->
    <div class="max-w-2xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
      <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Edit Trainee</h1>
        <p class="text-gray-600">Update trainee information</p>
      </div>

      <!-- Loading State -->
      <div v-if="loading" class="text-center py-8">
        <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-indigo-600"></div>
        <p class="mt-2 text-gray-600">Loading trainee data...</p>
      </div>

      <!-- Edit Form -->
      <form v-else @submit.prevent="handleSubmit" class="bg-white shadow-md rounded-lg p-6">
        <div class="space-y-6">
          <!-- Name -->
          <div>
            <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
            <input
              id="name"
              v-model="form.name"
              type="text"
              required
              class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
              placeholder="Enter trainee name"
            />
          </div>

          <!-- Skill Level -->
          <div>
            <label for="skill" class="block text-sm font-medium text-gray-700">Skill Level (0-100)</label>
            <input
              id="skill"
              v-model="form.skill"
              type="number"
              min="0"
              max="100"
              required
              class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
              placeholder="Enter skill level"
            />
          </div>

          <!-- Bio -->
          <div>
            <label for="bio" class="block text-sm font-medium text-gray-700">Bio</label>
            <textarea
              id="bio"
              v-model="form.bio"
              rows="4"
              required
              class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
              placeholder="Enter trainee bio (minimum 20 characters)"
            ></textarea>
          </div>

          <!-- Training Center -->
          <div>
            <label for="training_center_id" class="block text-sm font-medium text-gray-700">Training Center</label>
            <select
              id="training_center_id"
              v-model="form.training_center_id"
              required
              class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
            >
              <option value="">Select a training center</option>
              <option v-for="center in trainingCenters" :key="center.id" :value="center.id">
                {{ center.name }}
              </option>
            </select>
          </div>

          <!-- Submit Button -->
          <div class="flex justify-end space-x-3">
            <router-link
              to="/trainees"
              class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
            >
              Cancel
            </router-link>
            <button
              type="submit"
              :disabled="submitting"
              class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-50"
            >
              {{ submitting ? 'Updating...' : 'Update Trainee' }}
            </button>
          </div>
        </div>
      </form>
    </div>
  </div>
</template>

<script>
import api from '@/services/api';

export default {
  name: 'EditTrainee',
  data() {
    return {
      form: {
        name: '',
        skill: '',
        bio: '',
        training_center_id: '',
      },
      trainingCenters: [],
      loading: true,
      submitting: false,
    };
  },
  async mounted() {
    await Promise.all([
      this.loadTrainingCenters(),
      this.loadTrainee()
    ]);
  },
  methods: {
    async loadTrainingCenters() {
      try {
        const response = await api.getTrainingCenters();
        this.trainingCenters = response.data.data;
      } catch (error) {
        console.error('Error loading training centers:', error);
      }
    },
    async loadTrainee() {
      try {
        const traineeId = this.$route.params.id;
        const response = await api.getTraineeById(traineeId);
        const trainee = response.data.data;
        
        this.form = {
          name: trainee.name,
          skill: trainee.skill,
          bio: trainee.bio,
          training_center_id: trainee.training_center_id,
        };
      } catch (error) {
        console.error('Error loading trainee:', error);
        alert('Failed to load trainee data. Please try again.');
        this.$router.push('/trainees');
      } finally {
        this.loading = false;
      }
    },
    async handleSubmit() {
      this.submitting = true;
      try {
        const traineeId = this.$route.params.id;
        await api.updateTrainee(traineeId, this.form);
        this.$router.push('/trainees');
      } catch (error) {
        console.error('Error updating trainee:', error);
        alert('Failed to update trainee. Please try again.');
      } finally {
        this.submitting = false;
      }
    },
    async handleLogout() {
      try {
        await api.logout();
      } catch (error) {
        console.error('Logout error:', error);
      } finally {
        localStorage.removeItem('auth_token');
        localStorage.removeItem('user');
        this.$router.push('/login');
      }
    },
  },
};
</script>

<style scoped></style>
