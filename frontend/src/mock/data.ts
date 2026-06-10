import type { Workorder, WorkorderLog } from '@/types/workorder'
import type { Project } from '@/types/project'
import type { UserInfo, LoginResult } from '@/api/types'

export const mockUser: UserInfo = {
  id: 1,
  username: 'admin',
  realName: '系统管理员',
  projectId: 1,
  roleId: 1,
  dataScope: 'all',
  permissions: [
    'workorder:view',
    'workorder:create',
    'workorder:assign',
    'workorder:grab',
    'workorder:process',
    'workorder:close',
    'system:user:view',
    'system:user:create',
    'system:role:view',
    'project:view',
    'project:create'
  ]
}

export const mockLoginResult: LoginResult = {
  token: 'mock-token-' + Date.now(),
  userInfo: mockUser
}

let workorderIdCounter = 100

function generateWorkorderNo(): string {
  const now = new Date()
  const y = now.getFullYear()
  const m = String(now.getMonth() + 1).padStart(2, '0')
  const d = String(now.getDate()).padStart(2, '0')
  workorderIdCounter++
  return `WO${y}${m}${d}${String(workorderIdCounter).padStart(5, '0')}`
}

export const mockWorkorders: Workorder[] = [
  {
    id: 1,
    workorderNo: 'WO2026060900001',
    type: 'repair',
    title: '3号楼电梯按键失灵',
    content: '3号楼1单元电梯2楼按键按下无反应，需要维修人员检查更换。',
    priority: 'URGENT',
    status: 'PENDING',
    location: '3号楼1单元',
    submitterId: 2,
    assigneeId: null,
    projectId: 1,
    version: 1,
    createdAt: '2026-06-09 09:15:22',
    completedAt: null
  },
  {
    id: 2,
    workorderNo: 'WO2026060900002',
    type: 'report',
    title: '小区路灯不亮',
    content: '小区东门靠近车库入口处有2盏路灯连续3天不亮，请电工检查。',
    priority: 'HIGH',
    status: 'PENDING',
    location: '东门车库入口',
    submitterId: 3,
    assigneeId: null,
    projectId: 1,
    version: 1,
    createdAt: '2026-06-09 10:42:11',
    completedAt: null
  },
  {
    id: 3,
    workorderNo: 'WO2026060800003',
    type: 'repair',
    title: '业主家水管漏水',
    content: '业主反映厨房水龙头下方水管有滴水现象，需尽快处理。',
    priority: 'HIGH',
    status: 'ASSIGNED',
    location: '5号楼2单元1503',
    submitterId: 4,
    assigneeId: 1,
    projectId: 1,
    version: 2,
    createdAt: '2026-06-08 14:22:00',
    completedAt: null
  },
  {
    id: 4,
    workorderNo: 'WO2026060800004',
    type: 'report',
    title: '楼道垃圾清理不及时',
    content: '业主反映楼道公共区域垃圾桶满溢，保洁清理频率需要调整。',
    priority: 'NORMAL',
    status: 'PROCESSING',
    location: '2号楼3单元各层',
    submitterId: 5,
    assigneeId: 1,
    projectId: 1,
    version: 2,
    createdAt: '2026-06-08 17:55:30',
    completedAt: null
  },
  {
    id: 5,
    workorderNo: 'WO2026060700005',
    type: 'repair',
    title: '单元门禁刷卡没反应',
    content: '业主反映楼下单元门禁刷卡没有反应，部分业主无法进入。',
    priority: 'URGENT',
    status: 'COMPLETED',
    location: '4号楼3单元',
    submitterId: 6,
    assigneeId: 1,
    projectId: 1,
    version: 3,
    createdAt: '2026-06-07 08:10:00',
    completedAt: '2026-06-07 16:30:00'
  },
  {
    id: 6,
    workorderNo: 'WO2026060700006',
    type: 'report',
    title: '地下车库照明故障',
    content: '地下车库B区有多处灯不亮，影响业主停车安全。',
    priority: 'HIGH',
    status: 'CLOSED',
    location: '地下车库B区',
    submitterId: 2,
    assigneeId: 1,
    projectId: 1,
    version: 3,
    createdAt: '2026-06-07 20:30:00',
    completedAt: '2026-06-08 09:00:00'
  },
  {
    id: 7,
    workorderNo: 'WO2026060600007',
    type: 'repair',
    title: '空调外机噪音大',
    content: '业主反映邻居家空调外机噪音过大影响休息，请协调处理。',
    priority: 'LOW',
    status: 'PENDING',
    location: '1号楼2单元802',
    submitterId: 7,
    assigneeId: null,
    projectId: 1,
    version: 1,
    createdAt: '2026-06-06 22:00:00',
    completedAt: null
  },
  {
    id: 8,
    workorderNo: 'WO2026060600008',
    type: 'report',
    title: '绿化修剪建议',
    content: '小区南侧绿化带树木长势过高，建议修剪整理。',
    priority: 'LOW',
    status: 'ASSIGNED',
    location: '小区南侧绿化带',
    submitterId: 8,
    assigneeId: 2,
    projectId: 1,
    version: 2,
    createdAt: '2026-06-06 11:20:00',
    completedAt: null
  }
]

export const mockWorkorderLogs: Record<number, WorkorderLog[]> = {
  1: [
    { id: 101, workorderId: 1, operatorId: 2, action: 'CREATE', content: '业主报修：电梯按键失灵', oldStatus: null, newStatus: 'PENDING', createdAt: '2026-06-09 09:15:22' }
  ],
  3: [
    { id: 301, workorderId: 3, operatorId: 4, action: 'CREATE', content: '业主报修：水管漏水', oldStatus: null, newStatus: 'PENDING', createdAt: '2026-06-08 14:22:00' },
    { id: 302, workorderId: 3, operatorId: 1, action: 'ASSIGN', content: '管理员分派给维修组', oldStatus: 'PENDING', newStatus: 'ASSIGNED', createdAt: '2026-06-08 14:35:00' }
  ],
  4: [
    { id: 401, workorderId: 4, operatorId: 5, action: 'CREATE', content: '业主投诉：楼道垃圾满溢', oldStatus: null, newStatus: 'PENDING', createdAt: '2026-06-08 17:55:30' },
    { id: 402, workorderId: 4, operatorId: 1, action: 'GRAB', content: '抢单成功', oldStatus: 'PENDING', newStatus: 'ASSIGNED', createdAt: '2026-06-08 18:00:00' },
    { id: 403, workorderId: 4, operatorId: 1, action: 'START_PROCESS', content: '开始处理，联系保洁增加频次', oldStatus: 'ASSIGNED', newStatus: 'PROCESSING', createdAt: '2026-06-08 18:30:00' }
  ],
  5: [
    { id: 501, workorderId: 5, operatorId: 6, action: 'CREATE', content: '报修：门禁刷卡无反应', oldStatus: null, newStatus: 'PENDING', createdAt: '2026-06-07 08:10:00' },
    { id: 502, workorderId: 5, operatorId: 1, action: 'ASSIGN', content: '分派给电工', oldStatus: 'PENDING', newStatus: 'ASSIGNED', createdAt: '2026-06-07 08:30:00' },
    { id: 503, workorderId: 5, operatorId: 1, action: 'START_PROCESS', content: '到达现场开始检修', oldStatus: 'ASSIGNED', newStatus: 'PROCESSING', createdAt: '2026-06-07 09:15:00' },
    { id: 504, workorderId: 5, operatorId: 1, action: 'COMPLETE', content: '更换门禁读卡器，已恢复正常', oldStatus: 'PROCESSING', newStatus: 'COMPLETED', createdAt: '2026-06-07 16:30:00' },
    { id: 505, workorderId: 5, operatorId: 1, action: 'CLOSE', content: '业主确认，工单关闭', oldStatus: 'COMPLETED', newStatus: 'CLOSED', createdAt: '2026-06-08 09:00:00' }
  ],
  6: [
    { id: 601, workorderId: 6, operatorId: 2, action: 'CREATE', content: '报修：地下车库灯不亮', oldStatus: null, newStatus: 'PENDING', createdAt: '2026-06-07 20:30:00' },
    { id: 602, workorderId: 6, operatorId: 1, action: 'GRAB', content: '抢单成功', oldStatus: 'PENDING', newStatus: 'ASSIGNED', createdAt: '2026-06-07 21:00:00' },
    { id: 603, workorderId: 6, operatorId: 1, action: 'START_PROCESS', content: '到达现场检查', oldStatus: 'ASSIGNED', newStatus: 'PROCESSING', createdAt: '2026-06-08 08:00:00' },
    { id: 604, workorderId: 6, operatorId: 1, action: 'COMPLETE', content: '更换5盏LED灯', oldStatus: 'PROCESSING', newStatus: 'COMPLETED', createdAt: '2026-06-08 08:45:00' },
    { id: 605, workorderId: 6, operatorId: 1, action: 'CLOSE', content: '工单关闭', oldStatus: 'COMPLETED', newStatus: 'CLOSED', createdAt: '2026-06-08 09:00:00' }
  ]
}

export function createMockWorkorder(data: Partial<Workorder>): Workorder {
  const nextId = Math.max(...mockWorkorders.map(w => w.id)) + 1
  const wo: Workorder = {
    id: nextId,
    workorderNo: generateWorkorderNo(),
    type: data.type || 'report',
    title: data.title || '新工单',
    content: data.content || '',
    priority: data.priority || 'NORMAL',
    status: 'PENDING',
    location: data.location || '',
    submitterId: 1,
    assigneeId: null,
    projectId: 1,
    version: 1,
    createdAt: new Date().toISOString().replace('T', ' ').slice(0, 19),
    completedAt: null
  }
  mockWorkorders.unshift(wo)
  const logKey = nextId
  mockWorkorderLogs[logKey] = [{
    id: nextId * 100,
    workorderId: nextId,
    operatorId: 1,
    action: 'CREATE',
    content: '用户创建工单：' + (data.title || '新工单'),
    oldStatus: null,
    newStatus: 'PENDING',
    createdAt: wo.createdAt
  }]
  return wo
}

export function updateMockWorkorderStatus(id: number, newStatus: string): Workorder | null {
  const w = mockWorkorders.find(x => x.id === id)
  if (!w) return null
  const oldStatus = w.status
  w.status = newStatus
  w.version += 1
  if (newStatus === 'COMPLETED') w.completedAt = new Date().toISOString().replace('T', ' ').slice(0, 19)
  const actionMap: Record<string, string> = {
    ASSIGNED: 'GRAB',
    PROCESSING: 'START_PROCESS',
    COMPLETED: 'COMPLETE',
    CLOSED: 'CLOSE'
  }
  const logs = mockWorkorderLogs[id] || []
  logs.push({
    id: Date.now(),
    workorderId: id,
    operatorId: 1,
    action: actionMap[newStatus] || 'STATUS_CHANGE',
    content: `状态变更：${oldStatus} -> ${newStatus}`,
    oldStatus,
    newStatus,
    createdAt: new Date().toISOString().replace('T', ' ').slice(0, 19)
  })
  mockWorkorderLogs[id] = logs
  return w
}

let projectIdCounter = 10

export const mockProjects: Project[] = [
  {
    id: 1,
    projectCode: 'PRJ0001',
    name: '阳光花园小区',
    address: '北京市朝阳区建国路88号',
    contactPerson: '张经理',
    contactPhone: '13800138001',
    buildingCount: 12,
    status: 'ENABLED',
    remark: '一期项目',
    createdAt: '2025-03-15 09:00:00'
  },
  {
    id: 2,
    projectCode: 'PRJ0002',
    name: '锦绣家园',
    address: '上海市浦东新区世纪大道100号',
    contactPerson: '李经理',
    contactPhone: '13800138002',
    buildingCount: 8,
    status: 'ENABLED',
    remark: '高层住宅',
    createdAt: '2025-05-20 10:30:00'
  },
  {
    id: 3,
    projectCode: 'PRJ0003',
    name: '翠湖天地',
    address: '广州市天河区珠江新城66号',
    contactPerson: '王经理',
    contactPhone: '13800138003',
    buildingCount: 15,
    status: 'ENABLED',
    remark: '',
    createdAt: '2025-07-10 14:00:00'
  },
  {
    id: 4,
    projectCode: 'PRJ0004',
    name: '金色家园',
    address: '深圳市南山区科技园南路1号',
    contactPerson: '陈经理',
    contactPhone: '13800138004',
    buildingCount: 6,
    status: 'ENABLED',
    remark: '别墅区',
    createdAt: '2025-09-01 08:45:00'
  },
  {
    id: 5,
    projectCode: 'PRJ0005',
    name: '东方花园',
    address: '杭州市西湖区文三路200号',
    contactPerson: '赵经理',
    contactPhone: '13800138005',
    buildingCount: 10,
    status: 'DISABLED',
    remark: '已移交',
    createdAt: '2024-11-20 11:20:00'
  },
  {
    id: 6,
    projectCode: 'PRJ0006',
    name: '幸福里社区',
    address: '成都市武侯区人民南路四段55号',
    contactPerson: '孙经理',
    contactPhone: '13800138006',
    buildingCount: 20,
    status: 'ENABLED',
    remark: '',
    createdAt: '2026-01-15 16:10:00'
  },
  {
    id: 7,
    projectCode: 'PRJ0007',
    name: '保利中央公园',
    address: '武汉市洪山区珞瑜路88号',
    contactPerson: '周经理',
    contactPhone: '13800138007',
    buildingCount: 18,
    status: 'ENABLED',
    remark: '二期项目',
    createdAt: '2026-03-08 09:30:00'
  }
]

export function createMockProject(data: Partial<Project>): Project {
  const nextId = Math.max(...mockProjects.map(p => p.id)) + 1
  projectIdCounter++
  const proj: Project = {
    id: nextId,
    projectCode: data.projectCode || `PRJ${String(projectIdCounter).padStart(4, '0')}`,
    name: data.name || '新项目',
    address: data.address || '',
    contactPerson: data.contactPerson || '',
    contactPhone: data.contactPhone || '',
    buildingCount: data.buildingCount || 0,
    status: data.status || 'ENABLED',
    remark: data.remark || '',
    createdAt: new Date().toISOString().replace('T', ' ').slice(0, 19)
  }
  mockProjects.unshift(proj)
  return proj
}
