import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import type { UserInfo, LoginParams } from '@/api/types'
import * as authApi from '@/api/modules/auth'
import router from '@/router'

export const useUserStore = defineStore(
  'user',
  () => {
    const token = ref<string>('')
    const userInfo = ref<UserInfo | null>(null)
    const permissions = ref<string[]>([])

    const isLoggedIn = computed(() => !!token.value)

    async function login(params: LoginParams) {
      const result = await authApi.login(params)
      token.value = result.token
      userInfo.value = result.userInfo
      permissions.value = result.userInfo.permissions || []
      return result
    }

    async function logout() {
      try {
        await authApi.logout()
      } finally {
        token.value = ''
        userInfo.value = null
        permissions.value = []
      }
    }

    async function fetchUserInfo() {
      const info = await authApi.getUserInfo()
      userInfo.value = info
      permissions.value = info.permissions || []
      return info
    }

    function hasPermission(code: string): boolean {
      if (!permissions.value || permissions.value.length === 0) return false
      return permissions.value.includes(code)
    }

    return {
      token,
      userInfo,
      permissions,
      isLoggedIn,
      login,
      logout,
      fetchUserInfo,
      hasPermission
    }
  },
  {
    persist: {
      key: 'pm-user',
      storage: localStorage,
      paths: ['token', 'userInfo', 'permissions']
    }
  }
)
