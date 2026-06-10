import { useUserStore } from '@/stores/user'

export function usePermission() {
  const userStore = useUserStore()

  function hasPermission(code: string): boolean {
    return userStore.hasPermission(code)
  }

  return {
    hasPermission
  }
}
