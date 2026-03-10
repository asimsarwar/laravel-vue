// This composable encapsulates authentication-related logic
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import { useAuthStore } from '../stores/auth';

export function useAuth() {
  const router = useRouter();
  const authStore = useAuthStore();
  const user = ref(authStore.user);
  const logoutError = ref(null);

  const handleLogout = async () => {
    logoutError.value = null;
    try {
      await authStore.logout();
      router.push('/login');
    } catch (error) {
      console.error('Logout failed:', error);
      logoutError.value = 'Failed to logout. Please try again.';
    }
  };

  return {
    user,
    logoutError,
    handleLogout,
  };
}