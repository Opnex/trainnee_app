<template>
  <div class="fade-in">
    <div class="max-w-2xl mx-auto">
      <!-- Header -->
      <div class="text-center mb-8">
        <div class="w-16 h-16 bg-gradient-to-r from-red-600 to-red-500 rounded-full flex items-center justify-center mx-auto mb-4">
          <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
          </svg>
        </div>
        <h1 class="text-gradient text-3xl font-bold mb-2">Create New Trainee</h1>
        <p class="text-gray-600">Add a new trainee to your network</p>
      </div>

      <!-- Form -->
      <div class="glass-effect rounded-2xl p-8 shadow-soft">
        <form @submit.prevent="handleSubmit" class="space-y-6">
          <!-- Name -->
          <div>
            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
              <span class="flex items-center gap-2">
                <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
                Full Name
              </span>
            </label>
            <input
              id="name"
              v-model="form.name"
              type="text"
              required
              class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500/20 focus:border-red-500 transition-all duration-200"
              placeholder="Enter trainee's full name"
            />
          </div>

          <!-- Skill Level -->
          <div>
            <label for="skill" class="block text-sm font-medium text-gray-700 mb-2">
              <span class="flex items-center gap-2">
                <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                </svg>
                Skill Level (0-100)
              </span>
            </label>
            <div class="relative">
              <input
                id="skill"
                v-model="form.skill"
                type="number"
                min="0"
                max="100"
                required
                class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500/20 focus:border-red-500 transition-all duration-200"
                placeholder="Enter skill level (0-100)"
              />
              <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                <span class="text-gray-500 text-sm">%</span>
              </div>
            </div>
            <div v-if="form.skill" class="mt-2">
              <div class="flex items-center gap-2">
                <div class="flex-1 bg-gray-200 rounded-full h-2">
                  <div 
                    class="h-2 rounded-full transition-all duration-300"
                    :class="{
                      'bg-red-500': form.skill >= 80,
                      'bg-orange-500': form.skill >= 60 && form.skill < 80,
                      'bg-yellow-500': form.skill >= 40 && form.skill < 60,
                      'bg-gray-500': form.skill < 40
                    }"
                    :style="{ width: Math.min(form.skill, 100) + '%' }"
                  ></div>
                </div>
                <span class="text-sm font-semibold" :class="{
                  'text-red-600': form.skill >= 80,
                  'text-orange-600': form.skill >= 60 && form.skill < 80,
                  'text-yellow-600': form.skill >= 40 && form.skill < 60,
                  'text-gray-600': form.skill < 40
                }">{{ Math.min(form.skill, 100) }}%</span>
              </div>
            </div>
          </div>

          <!-- Bio -->
          <div>
            <label for="bio" class="block text-sm font-medium text-gray-700 mb-2">
              <span class="flex items-center gap-2">
                <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                </svg>
                Biography
              </span>
            </label>
            <textarea
              id="bio"
              v-model="form.bio"
              rows="4"
              required
              class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500/20 focus:border-red-500 transition-all duration-200"
              placeholder="Enter trainee biography (minimum 20 characters)"
            ></textarea>
            <div class="mt-1 text-sm text-gray-500">
              {{ form.bio.length }}/100 characters
            </div>
          </div>

          <!-- Training Center -->
          <div>
            <label for="training_center_id" class="block text-sm font-medium text-gray-700 mb-2">
              <span class="flex items-center gap-2">
                <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                </svg>
                Training Center
              </span>
            </label>
            <select
              id="training_center_id"
              v-model="form.training_center_id"
              required
              class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500/20 focus:border-red-500 transition-all duration-200"
            >
              <option value="">Select a training center</option>
              <option v-for="center in trainingCenters" :key="center.id" :value="center.id">
                {{ center.name }}
              </option>
            </select>
          </div>

          <!-- Submit Buttons -->
          <div class="flex flex-col sm:flex-row gap-4 pt-6">
            <router-link
              to="/trainees"
              class="btn btn-secondary flex-1 text-center"
            >
              <span class="flex items-center justify-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
                Cancel
              </span>
            </router-link>
            
            <button
              type="submit"
              :disabled="loading"
              class="btn btn-primary flex-1 disabled:opacity-50 disabled:cursor-not-allowed"
            >
              <span v-if="loading" class="flex items-center justify-center gap-2">
                <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Creating...
              </span>
              <span v-else class="flex items-center justify-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                Create Trainee
              </span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script>
import api from '@/services/api';

export default {
  name: 'CreateTrainee',
  data() {
    return {
      form: {
        name: '',
        skill: '',
        bio: '',
        training_center_id: '',
      },
      trainingCenters: [],
      loading: false,
    };
  },
  async mounted() {
    await this.loadTrainingCenters();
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
    async handleSubmit() {
      this.loading = true;
      try {
        const response = await api.createTrainee(this.form);
        
        // Show success message with login credentials
        const traineeName = this.form.name;
        const email = traineeName.toLowerCase().replace(/\s+/g, '.') + '@trainee.com';
        
        alert(`Trainee created successfully!\n\nLogin credentials for ${traineeName}:\nEmail: ${email}\nPassword: password123`);
        
        this.$router.push('/trainees');
      } catch (error) {
        console.error('Error creating trainee:', error);
        alert('Failed to create trainee. Please check your input.');
      } finally {
        this.loading = false;
      }
    },
  },
};
</script>

<style scoped>
/* Additional custom styles for this component */
</style>
