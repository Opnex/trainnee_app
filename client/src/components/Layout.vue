<template>
  <div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100">
    <!-- For auth pages, render without header -->
    <div v-if="isAuthPage">
      <slot />
    </div>
    
    <!-- For authenticated pages, render with header -->
    <div v-else>
      <header class="glass-effect sticky top-0 z-50">
        <nav class="flex items-center justify-between max-w-7xl mx-auto px-6 lg:px-8 py-4">
          <div class="flex items-center gap-8">
            <router-link to="/" class="flex items-center gap-2">
              <div class="w-8 h-8 bg-gradient-to-r from-red-600 to-red-500 rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
              </div>
              <span class="text-xl font-bold text-gradient">Trainee Network</span>
            </router-link>
            
            <nav class="hidden md:flex items-center gap-6">
              <router-link 
                to="/" 
                class="text-gray-600 hover:text-red-600 transition-colors duration-200 font-medium"
                active-class="text-red-600"
              >
                Home
              </router-link>
              <router-link 
                to="/trainees" 
                class="text-gray-600 hover:text-red-600 transition-colors duration-200 font-medium"
                active-class="text-red-600"
              >
                Trainees
              </router-link>
              <router-link 
                to="/trainees/create" 
                class="text-gray-600 hover:text-red-600 transition-colors duration-200 font-medium"
                active-class="text-red-600"
              >
                Add Trainee
              </router-link>
            </nav>
          </div>
          
          <div class="flex items-center gap-4">
            <div class="hidden md:block">
              <span class="text-sm text-gray-500">Welcome back!</span>
            </div>
            <button 
              @click="logout" 
              class="btn btn-secondary text-sm px-4 py-2"
            >
              <span class="flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                </svg>
                Logout
              </span>
            </button>
          </div>
        </nav>
      </header>
      
      <main class="container">
        <slot />
      </main>
    </div>
  </div>
</template>

<script>
export default {
  name: 'Layout',
  computed: {
    isAuthPage() {
      return this.$route.name === 'login' || this.$route.name === 'register';
    }
  },
  methods: {
    logout() {
      // Clear authentication token
      localStorage.removeItem('token');
      // Redirect to login
      this.$router.push('/login');
    }
  }
};
</script>

<style scoped>
/* Additional styles for the layout component */
</style>