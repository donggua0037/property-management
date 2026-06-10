import { createRouter, createWebHistory, type RouteRecordRaw } from 'vue-router'
import { useUserStore } from '@/stores/user'

const routes: RouteRecordRaw[] = [
  {
    path: '/login',
    name: 'Login',
    component: () => import('@/views/login/index.vue')
  },
  {
    path: '/',
    component: () => import('@/views/layout/index.vue'),
    redirect: '/dashboard',
    children: [
      {
        path: 'dashboard',
        name: 'Dashboard',
        component: () => import('@/views/dashboard/index.vue'),
        meta: { title: '首页' }
      },
      {
        path: 'workorder',
        redirect: '/workorder/list',
        meta: { title: '工单管理' }
      },
      {
        path: 'workorder/list',
        name: 'WorkorderList',
        component: () => import('@/views/workorder/list.vue'),
        meta: { title: '工单列表' }
      },
      {
        path: 'workorder/create',
        name: 'WorkorderCreate',
        component: () => import('@/views/workorder/create.vue'),
        meta: { title: '创建工单' }
      },
      {
        path: 'workorder/detail/:id',
        name: 'WorkorderDetail',
        component: () => import('@/views/workorder/detail.vue'),
        meta: { title: '工单详情' }
      },
      {
        path: 'project',
        redirect: '/project/list',
        meta: { title: '项目管理' }
      },
      {
        path: 'project/list',
        name: 'ProjectList',
        component: () => import('@/views/project/list.vue'),
        meta: { title: '项目列表' }
      },
      {
        path: 'project/create',
        name: 'ProjectCreate',
        component: () => import('@/views/project/create.vue'),
        meta: { title: '新增项目' }
      },
      {
        path: 'equipment',
        redirect: '/equipment/list',
        meta: { title: '设施设备' }
      },
      {
        path: 'equipment/list',
        name: 'EquipmentList',
        component: () => import('@/views/equipment/list.vue'),
        meta: { title: '设备台账' }
      },
      {
        path: 'equipment/create',
        name: 'EquipmentCreate',
        component: () => import('@/views/equipment/create.vue'),
        meta: { title: '新增设备' }
      },
      {
        path: 'equipment/detail/:id',
        name: 'EquipmentDetail',
        component: () => import('@/views/equipment/detail.vue'),
        meta: { title: '设备详情' }
      },
      {
        path: 'inspection',
        redirect: '/inspection/list',
        meta: { title: '巡检管理' }
      },
      {
        path: 'inspection/list',
        name: 'InspectionList',
        component: () => import('@/views/inspection/list.vue'),
        meta: { title: '巡检记录' }
      },
      {
        path: 'inspection/create',
        name: 'InspectionCreate',
        component: () => import('@/views/inspection/create.vue'),
        meta: { title: '新增巡检' }
      },
      {
        path: 'fee-standard',
        redirect: '/fee-standard/list',
        meta: { title: '计费标准' }
      },
      {
        path: 'fee-standard/list',
        name: 'FeeStandardList',
        component: () => import('@/views/fee-standard/list.vue'),
        meta: { title: '费用标准' }
      },
      {
        path: 'fee-standard/create',
        name: 'FeeStandardCreate',
        component: () => import('@/views/fee-standard/create.vue'),
        meta: { title: '新增标准' }
      },
      {
        path: 'fee-standard/distribute',
        name: 'FeeStandardDistribute',
        component: () => import('@/views/fee-standard/distribute.vue'),
        meta: { title: '项目下发' }
      },
      {
        path: 'fee-standard/generate',
        name: 'FeeStandardGenerate',
        component: () => import('@/views/fee-standard/generate.vue'),
        meta: { title: '生成账单' }
      },
      {
        path: 'fee',
        redirect: '/fee/list',
        meta: { title: '收费管理' }
      },
      {
        path: 'fee/list',
        name: 'FeeList',
        component: () => import('@/views/fee/list.vue'),
        meta: { title: '账单列表' }
      },
      {
        path: 'fee/create',
        name: 'FeeCreate',
        component: () => import('@/views/fee/create.vue'),
        meta: { title: '新增账单' }
      },
      {
        path: 'system',
        redirect: '/system/user',
        meta: { title: '系统管理' }
      },
      {
        path: 'system/user',
        name: 'UserList',
        component: () => import('@/views/system/user-list.vue'),
        meta: { title: '用户列表' }
      },
      {
        path: 'system/role',
        name: 'RoleList',
        component: () => import('@/views/system/role-list.vue'),
        meta: { title: '角色列表' }
      }
    ]
  },
  {
    path: '/:pathMatch(.*)*',
    redirect: '/dashboard'
  }
]

const router = createRouter({
  history: createWebHistory(),
  routes
})

router.beforeEach((to) => {
  const userStore = useUserStore()
  if (to.path === '/login') {
    if (userStore.isLoggedIn) {
      return '/'
    }
    return true
  }
  if (!userStore.isLoggedIn) {
    return `/login?redirect=${encodeURIComponent(to.fullPath)}`
  }
  return true
})

export default router
