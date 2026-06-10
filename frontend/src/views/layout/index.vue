<script setup lang="ts">
import { ref, computed } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { ElMessageBox, ElMessage } from 'element-plus'
import { useUserStore } from '@/stores/user'
import { useAppStore } from '@/stores/app'

const router = useRouter()
const route = useRoute()
const userStore = useUserStore()
const appStore = useAppStore()

const activeMenu = computed(() => {
  const path = route.path
  if (path.startsWith('/dashboard')) return '/dashboard'
  if (path.startsWith('/workorder')) return 'workorder'
  if (path.startsWith('/project')) return 'project'
  if (path.startsWith('/equipment')) return 'equipment'
  if (path.startsWith('/inspection')) return 'inspection'
  if (path.startsWith('/fee-standard')) return 'fee-standard'
  if (path.startsWith('/fee')) return 'fee'
  if (path.startsWith('/system')) return 'system'
  return '/dashboard'
})

const userMenuVisible = ref(false)

async function handleLogout() {
  try {
    await ElMessageBox.confirm('确定要退出登录吗？', '提示', {
      confirmButtonText: '确定',
      cancelButtonText: '取消',
      type: 'warning'
    })
    await userStore.logout()
    ElMessage.success('已退出登录')
    router.push('/login')
  } catch {
    // cancel
  }
}
</script>

<template>
  <el-container class="layout-container">
    <el-aside :width="appStore.sidebarCollapse ? '64px' : '220px'" class="layout-aside">
      <div class="logo">
        <span v-if="!appStore.sidebarCollapse">物业管理系统</span>
        <span v-else>PM</span>
      </div>
      <el-menu :default-active="activeMenu" :collapse="appStore.sidebarCollapse" router background-color="#304156" text-color="#bfcbd9" active-text-color="#409EFF">
        <el-menu-item index="/dashboard">
          <el-icon><House /></el-icon>
          <span>首页</span>
        </el-menu-item>
        <el-sub-menu index="workorder">
          <template #title>
            <el-icon><Document /></el-icon>
            <span>工单管理</span>
          </template>
          <el-menu-item index="/workorder/list">
            <el-icon><List /></el-icon>
            <span>工单列表</span>
          </el-menu-item>
          <el-menu-item index="/workorder/create">
            <el-icon><Edit /></el-icon>
            <span>创建工单</span>
          </el-menu-item>
        </el-sub-menu>
        <el-sub-menu index="project">
          <template #title>
            <el-icon><OfficeBuilding /></el-icon>
            <span>项目管理</span>
          </template>
          <el-menu-item index="/project/list">
            <el-icon><List /></el-icon>
            <span>项目列表</span>
          </el-menu-item>
          <el-menu-item index="/project/create">
            <el-icon><Edit /></el-icon>
            <span>新增项目</span>
          </el-menu-item>
        </el-sub-menu>
        <el-sub-menu index="equipment">
          <template #title>
            <el-icon><Tools /></el-icon>
            <span>设施设备</span>
          </template>
          <el-menu-item index="/equipment/list">
            <el-icon><List /></el-icon>
            <span>设备台账</span>
          </el-menu-item>
          <el-menu-item index="/equipment/create">
            <el-icon><Edit /></el-icon>
            <span>新增设备</span>
          </el-menu-item>
        </el-sub-menu>
        <el-sub-menu index="inspection">
          <template #title>
            <el-icon><Search /></el-icon>
            <span>巡检管理</span>
          </template>
          <el-menu-item index="/inspection/list">
            <el-icon><List /></el-icon>
            <span>巡检记录</span>
          </el-menu-item>
          <el-menu-item index="/inspection/create">
            <el-icon><Edit /></el-icon>
            <span>新增巡检</span>
          </el-menu-item>
        </el-sub-menu>
        <el-sub-menu index="fee-standard">
          <template #title>
            <el-icon><Money /></el-icon>
            <span>计费标准</span>
          </template>
          <el-menu-item index="/fee-standard/list">
            <el-icon><List /></el-icon>
            <span>费用标准</span>
          </el-menu-item>
          <el-menu-item index="/fee-standard/create">
            <el-icon><Edit /></el-icon>
            <span>新增标准</span>
          </el-menu-item>
          <el-menu-item index="/fee-standard/distribute">
            <el-icon><Share /></el-icon>
            <span>项目下发</span>
          </el-menu-item>
          <el-menu-item index="/fee-standard/generate">
            <el-icon><Tickets /></el-icon>
            <span>生成账单</span>
          </el-menu-item>
        </el-sub-menu>
        <el-sub-menu index="fee">
          <template #title>
            <el-icon><Wallet /></el-icon>
            <span>收费管理</span>
          </template>
          <el-menu-item index="/fee/list">
            <el-icon><List /></el-icon>
            <span>账单列表</span>
          </el-menu-item>
          <el-menu-item index="/fee/create">
            <el-icon><Edit /></el-icon>
            <span>新增账单</span>
          </el-menu-item>
        </el-sub-menu>
        <el-sub-menu index="system">
          <template #title>
            <el-icon><Setting /></el-icon>
            <span>系统管理</span>
          </template>
          <el-menu-item index="/system/user">
            <el-icon><User /></el-icon>
            <span>用户列表</span>
          </el-menu-item>
          <el-menu-item index="/system/role">
            <el-icon><UserFilled /></el-icon>
            <span>角色列表</span>
          </el-menu-item>
        </el-sub-menu>
      </el-menu>
    </el-aside>

    <el-container>
      <el-header class="layout-header">
        <div class="header-left">
          <el-icon class="collapse-icon" @click="appStore.toggleSidebar()">
            <Fold v-if="!appStore.sidebarCollapse" />
            <Expand v-else />
          </el-icon>
        </div>
        <div class="header-right">
          <span class="welcome">欢迎您，{{ userStore.userInfo?.realName || userStore.userInfo?.username }}</span>
          <el-dropdown @command="(cmd: string) => cmd === 'logout' && handleLogout()">
            <span class="user-dropdown">
              <el-icon><Avatar /></el-icon>
              <span>{{ userStore.userInfo?.username }}</span>
              <el-icon><ArrowDown /></el-icon>
            </span>
            <template #dropdown>
              <el-dropdown-menu>
                <el-dropdown-item command="logout">退出登录</el-dropdown-item>
              </el-dropdown-menu>
            </template>
          </el-dropdown>
        </div>
      </el-header>

      <el-main class="layout-main">
        <router-view v-slot="{ Component }">
          <transition name="fade" mode="out-in">
            <component :is="Component" />
          </transition>
        </router-view>
      </el-main>
    </el-container>
  </el-container>
</template>

<style scoped>
.layout-container {
  height: 100vh;
}
.layout-aside {
  background-color: #304156;
  transition: width 0.2s;
}
.logo {
  height: 60px;
  line-height: 60px;
  text-align: center;
  color: #fff;
  font-size: 18px;
  font-weight: bold;
  background-color: #2b3544;
}
.layout-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  background: #fff;
  border-bottom: 1px solid #e6e6e6;
  padding: 0 20px;
}
.collapse-icon {
  font-size: 20px;
  cursor: pointer;
  color: #606266;
}
.header-right {
  display: flex;
  align-items: center;
  gap: 20px;
}
.welcome {
  color: #606266;
  font-size: 14px;
}
.user-dropdown {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  cursor: pointer;
  color: #303133;
}
.layout-main {
  background: #f0f2f5;
  padding: 20px;
  overflow-y: auto;
}
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.2s;
}
.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}
</style>
