export interface Equipment {
  id: number
  equipmentNo: string
  name: string
  category: string
  location: string
  brand: string
  model: string
  installDate: string
  status: string
  lastMaintainDate: string | null
  nextMaintainDate: string | null
  projectId: number
  projectName?: string
  remark?: string
  createdAt: string
}

export interface MaintainRecord {
  id: number
  equipmentId: number
  maintainDate: string
  type: string
  operator: string
  remark?: string
}

const EQUIPMENT_STATUS_MAP: Record<string, string> = {
  NORMAL: '正常',
  FAULT: '故障',
  MAINTAIN: '维护中',
  SCRAP: '已报废'
}

const EQUIPMENT_CATEGORY_MAP: Record<string, string> = {
  ELEVATOR: '电梯',
  WATER_PUMP: '水泵',
  FIRE: '消防',
  POWER: '配电',
  LIGHTING: '照明',
  ACCESS: '门禁',
  MONITOR: '监控'
}

export function formatEquipmentStatus(status: string): string {
  return EQUIPMENT_STATUS_MAP[status] || status
}

export function formatEquipmentCategory(category: string): string {
  return EQUIPMENT_CATEGORY_MAP[category] || category
}
