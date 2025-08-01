<template>
  <div class="fade-in">
    <!-- Loading State -->
    <div v-if="loading" class="flex items-center justify-center min-h-screen">
      <div class="text-center">
        <div class="inline-block animate-spin rounded-full h-12 w-12 border-b-2 border-red-600"></div>
        <p class="mt-4 text-gray-600">Loading trainee profile...</p>
      </div>
    </div>

    <!-- Trainee Profile -->
    <div v-else-if="trainee" class="max-w-4xl mx-auto">
      <!-- Header Card -->
      <div class="glass-effect rounded-2xl p-8 mb-8 shadow-soft">
        <div class="flex items-center justify-between">
          <div>
            <h1 class="text-gradient text-3xl font-bold mb-2">{{ trainee.name }}</h1>
            <p class="text-gray-600 flex items-center gap-2">
              <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
              </svg>
              {{ trainee.training_center?.name || 'No Center Assigned' }}
            </p>
          </div>
          <div class="text-right">
            <div class="text-3xl font-bold text-gradient">{{ trainee.skill }}%</div>
            <div class="text-gray-600 text-sm">Skill Level</div>
          </div>
        </div>
      </div>

      <!-- Content Grid -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
        <!-- Bio Section -->
        <div class="glass-effect rounded-xl p-6">
          <h2 class="text-xl font-semibold text-gray-800 mb-4 flex items-center gap-2">
            <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
            </svg>
            Biography
          </h2>
          <p class="text-gray-700 leading-relaxed">{{ trainee.bio }}</p>
        </div>

        <!-- Details Section -->
        <div class="glass-effect rounded-xl p-6">
          <h2 class="text-xl font-semibold text-gray-800 mb-4 flex items-center gap-2">
            <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
            Details
          </h2>
          <div class="space-y-4">
            <div class="flex justify-between items-center py-2 border-b border-gray-100">
              <span class="text-sm font-medium text-gray-500">Name:</span>
              <span class="text-gray-900 font-medium">{{ trainee.name }}</span>
            </div>
            <div class="flex justify-between items-center py-2 border-b border-gray-100">
              <span class="text-sm font-medium text-gray-500">Training Center:</span>
              <span class="text-gray-900 font-medium">{{ trainee.training_center?.name || 'Not Assigned' }}</span>
            </div>
            <div class="py-2 border-b border-gray-100">
              <span class="text-sm font-medium text-gray-500 block mb-2">Skill Level:</span>
              <div class="flex items-center gap-3">
                <div class="flex-1 bg-gray-200 rounded-full h-3">
                  <div 
                    class="h-3 rounded-full transition-all duration-300"
                    :class="{
                      'bg-red-500': trainee.skill >= 80,
                      'bg-orange-500': trainee.skill >= 60 && trainee.skill < 80,
                      'bg-yellow-500': trainee.skill >= 40 && trainee.skill < 60,
                      'bg-gray-500': trainee.skill < 40
                    }"
                    :style="{ width: trainee.skill + '%' }"
                  ></div>
                </div>
                <span class="text-sm font-semibold" :class="{
                  'text-red-600': trainee.skill >= 80,
                  'text-orange-600': trainee.skill >= 60 && trainee.skill < 80,
                  'text-yellow-600': trainee.skill >= 40 && trainee.skill < 60,
                  'text-gray-600': trainee.skill < 40
                }">{{ trainee.skill }}%</span>
              </div>
            </div>
            <div class="flex justify-between items-center py-2 border-b border-gray-100">
              <span class="text-sm font-medium text-gray-500">Created:</span>
              <span class="text-gray-900 text-sm">{{ formatDate(trainee.created_at) }}</span>
            </div>
            <div class="flex justify-between items-center py-2">
              <span class="text-sm font-medium text-gray-500">Last Updated:</span>
              <span class="text-gray-900 text-sm">{{ formatDate(trainee.updated_at) }}</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Actions -->
      <div class="glass-effect rounded-xl p-6">
        <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
          <router-link
            to="/trainees"
            class="btn btn-secondary"
          >
            <span class="flex items-center gap-2">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
              </svg>
              Back to Trainees
            </span>
          </router-link>
          
          <div class="flex gap-3">
            <router-link
              :to="{ name: 'EditTrainee', params: { id: traineeId } }"
              class="btn btn-edit"
            >
              <span class="flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
                Edit Trainee
              </span>
            </router-link>
            
            <button
              @click="handleDelete"
              class="btn btn-danger"
            >
              <span class="flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                </svg>
                Delete Trainee
              </span>
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Error State -->
    <div v-else class="text-center py-12">
      <div class="glass-effect rounded-2xl p-8 max-w-md mx-auto">
        <div class="text-gray-400 mb-4">
          <svg class="mx-auto h-16 w-16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z" />
          </svg>
        </div>
        <h3 class="text-xl font-semibold text-gray-900 mb-2">Trainee not found</h3>
        <p class="text-gray-600 mb-6">The trainee you're looking for doesn't exist or you don't have permission to view it.</p>
        <router-link
          to="/trainees"
          class="btn btn-primary"
        >
          <span class="flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Back to Trainees
          </span>
        </router-link>
      </div>
    </div>
  </div>
</template>

<script>
import api from '@/services/api';

export default {
  name: 'TraineeProfile',
  data() {
    return {
      trainee: null,
      loading: true,
    };
  },
  computed: {
    traineeId() {
      return this.$route.params.id;
    },
  },
  mounted() {
    this.loadTrainee();
  },
  methods: {
    async loadTrainee() {
      try {
        const response = await api.getTraineeById(this.traineeId);
        this.trainee = response.data.data;
      } catch (error) {
        console.error('Error loading trainee:', error);
        this.trainee = null;
      } finally {
        this.loading = false;
      }
    },
    formatDate(dateString) {
      if (!dateString) return 'N/A';
      return new Date(dateString).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
      });
    },
    async handleDelete() {
      if (!confirm('Are you sure you want to delete this trainee? This action cannot be undone.')) {
        return;
      }

      try {
        await api.deleteTrainee(this.traineeId);
        this.$router.push('/trainees');
      } catch (error) {
        console.error('Error deleting trainee:', error);
        alert('Failed to delete trainee. Please try again.');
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
