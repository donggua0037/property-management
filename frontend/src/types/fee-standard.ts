// 费用标准
export interface FeeStandard {
  id: number
  name: string              // 标准名称，如"高层住宅物业费"
  category: string          // 类别: PROPERTY(物业费), PARKING(车位管理费), WATER(水费), ELECTRIC(电费)
  unitPrice: number         // 单价
  unit: string             // 单位: ㎡, 个/月, 吨, 度
  description?: string     // 说明
  status: 'ENABLED' | 'DISABLED'
  createdAt: string
}

// 项目下发记录
export interface ProjectStandard {
  id: number
  projectId: number
  projectName: string
  standardId: number
  standardName: string
  category: string
  unitPrice: number
  unit: string
  assignedAt: string
}

// 房间信息（用于计费）
export interface Room {
  id: number
  roomNo: string           // 房间号
  buildingNo: string       // 楼栋号
  ownerName: string        // 业主姓名
  area: number             // 建筑面积 ㎡
  projectId: number
}

// 费用类别
export const FEE_CATEGORIES = [
  { value: 'PROPERTY', label: '物业费' },
  { value: 'PARKING', label: '车位管理费' },
  { value: 'WATER', label: '水费' },
  { value: 'ELECTRIC', label: '电费' }
]

// 类别名称映射
export const CATEGORY_LABELS: Record<string, string> = {
  PROPERTY: '物业费',
  PARKING: '车位管理费',
  WATER: '水费',
  ELECTRIC: '电费'
}

// 获取类别的默认单位
export function getDefaultUnit(category: string): string {
  const units: Record<string, string> = {
    PROPERTY: '㎡',
    PARKING: '个/月',
    WATER: '吨',
    ELECTRIC: '度'
  }
  return units[category] || '㎡'
}
