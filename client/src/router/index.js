import { createRouter, createWebHistory } from 'vue-router'
import HomeView from '../views/HomeView.vue'
import LoginView from '../views/LoginView.vue'
import RegisterView from '../views/RegisterView.vue'
import TraineesList from '../views/TraineesList.vue'
import CreateTrainee from '../views/CreateTrainee.vue'
import EditTrainee from '../views/EditTrainee.vue'
import TraineeProfile from '../views/TraineeProfile.vue'

const routes = [
  {
    path: '/',
    name: 'home',
    component: HomeView
  },
  {
    path: '/login',
    name: 'login',
    component: LoginView
  },
  {
    path: '/register',
    name: 'register',
    component: RegisterView
  },
  {
    path: '/trainees',
    name: 'trainees',
    component: TraineesList,
    meta: { requiresAuth: true }
  },
  {
    path: '/trainees/create',
    name: 'create-trainee',
    component: CreateTrainee,
    meta: { requiresAuth: true }
  },
  {
    path: '/trainees/:id',
    name: 'TraineeProfile',
    component: TraineeProfile,
    meta: { requiresAuth: true }
  },
  {
    path: '/trainees/:id/edit',
    name: 'EditTrainee',
    component: EditTrainee,
    meta: { requiresAuth: true }
  }
]

console.log('Routes defined:', routes.map(r => ({ path: r.path, name: r.name })))

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes
})

router.beforeEach((to, from, next) => {
  console.log('Router navigation:', { to: to.path, from: from.path, name: to.name });
  
  const isAuthenticated = !!localStorage.getItem('auth_token');
  
  // Check if route requires authentication
  if (to.meta.requiresAuth && !isAuthenticated) {
    console.log('Redirecting to login - authentication required');
    next('/login');
  } else if ((to.name === 'login' || to.name === 'register') && isAuthenticated) {
    // If user is already logged in and tries to access login/register, redirect to home
    console.log('User already authenticated, redirecting to home');
    next('/');
  } else {
    next();
  }
});

export default router