<template>
  <div class="fade-in">
    <div class="flex items-center justify-between mb-8">
      <h2 class="text-gradient text-3xl font-bold">Currently Available Trainees</h2>
      <router-link 
        to="/trainees/create" 
        class="btn btn-primary"
      >
        <span class="flex items-center gap-2">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
          </svg>
          Add New Trainee
        </span>
      </router-link>
    </div>

    <div class="grid gap-6">
      <div 
        v-for="trainee in trainees" 
        :key="trainee.id"
        :class="{ highlight: trainee.skill > 70 }" 
        class="card group hover:shadow-lg transition-all duration-300"
      >
        <div class="flex-1">
          <div class="flex items-start justify-between">
            <div class="flex-1">
              <h3 class="text-xl font-semibold text-gray-900 mb-2">{{ trainee.name }}</h3>
              <div class="flex items-center gap-4 text-sm text-gray-600 mb-3">
                <span class="flex items-center gap-1">
                  <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                  </svg>
                  {{ trainee.training_center?.name || 'No Center Assigned' }}
                </span>
              </div>
              
              <div class="flex items-center gap-4">
                <div class="flex items-center gap-2">
                  <span class="text-sm font-medium text-gray-700">Skill Level:</span>
                  <div class="flex items-center gap-2">
                    <div class="w-24 bg-gray-200 rounded-full h-2">
                      <div 
                        class="h-2 rounded-full transition-all duration-300"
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
              </div>
            </div>
            
            <div class="flex items-center gap-3 ml-6">
              <!-- View Details Button -->
              <router-link
                :to="{ name: 'TraineeProfile', params: { id: trainee.id } }"
                class="btn btn-primary text-sm"
              >
                <span class="flex items-center gap-1">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                  </svg>
                  View
                </span>
              </router-link>

              <!-- Edit Button -->
              <router-link
                :to="{ name: 'EditTrainee', params: { id: trainee.id } }"
                class="btn btn-edit text-sm"
              >
                <span class="flex items-center gap-1">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                  </svg>
                  Edit
                </span>
              </router-link>

              <!-- Delete Button -->
              <button
                @click="handleDelete(trainee.id, trainee.name)"
                class="btn btn-danger text-sm"
              >
                <span class="flex items-center gap-1">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                  </svg>
                  Delete
                </span>
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Enhanced Pagination Controls -->
    <div class="flex items-center justify-center gap-4 mt-8">
      <button 
        @click="goToPage(currentPage - 1)" 
        :disabled="currentPage <= 1" 
        class="btn btn-secondary disabled:opacity-50 disabled:cursor-not-allowed"
        :class="{ 'opacity-50 cursor-not-allowed': currentPage <= 1 }"
      >
        <span class="flex items-center gap-2">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
          </svg>
          Previous
        </span>
      </button>
      
      <div class="flex items-center gap-2">
        <span class="text-gray-600 font-medium">Page</span>
        <span class="text-red-600 font-bold">{{ currentPage }}</span>
        <span class="text-gray-600 font-medium">of</span>
        <span class="text-gray-800 font-semibold">{{ lastPage }}</span>
      </div>

      <button
        @click="goToPage(currentPage + 1)"
        :disabled="currentPage >= lastPage"
        class="btn btn-secondary disabled:opacity-50 disabled:cursor-not-allowed"
        :class="{ 'opacity-50 cursor-not-allowed': currentPage >= lastPage }"
      >
        <span class="flex items-center gap-2">
          Next
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
          </svg>
        </span>
      </button>
    </div>
  </div>
</template>

<script>
import api from "../services/api.js";

export default {
  name: "TraineesList",

  data() {
    return {
      trainees: [],
      currentPage: 1,
      lastPage: 1,
    };
  },
  methods: {
    goToPage(page) {
      this.$router.push({ path: "/trainees", query: { page } });
    },
    async fetchTrainees(page = 1) {
      try {
        const response = await api.getTrainees({ page });
        this.trainees = response.data.data || response.data;
        this.currentPage = response.data.current_page || 1;
        this.lastPage = response.data.last_page || 1;
      } catch (error) {
        console.error(
          "Error fetching trainees:",
          error.response?.data?.message || error.message
        );
      }
    },
    async handleDelete(traineeId, traineeName) {
      if (!confirm(`Are you sure you want to delete "${traineeName}"? This action cannot be undone.`)) {
        return;
      }

      try {
        await api.deleteTrainee(traineeId);
        // Refresh the current page to show updated list
        this.fetchTrainees(this.currentPage);
        // Show success message
        alert(`Trainee "${traineeName}" has been deleted successfully.`);
      } catch (error) {
        console.error('Error deleting trainee:', error);
        alert('Failed to delete trainee. Please try again.');
      }
    },
  },
  mounted() {
    const page = parseInt(this.$route.query.page) || 1;
    this.fetchTrainees(page);
  },
  watch: {
    "$route.query.page"(newPage) {
      this.fetchTrainees(parseInt(newPage) || 1);
    },
  },
};
</script>

<style scoped>
/* Additional custom styles for this component */
</style>
