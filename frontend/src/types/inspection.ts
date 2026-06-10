export interface Inspection {
  id: number
  inspectionNo: string
  type: string
  location: string
  inspector: string
  inspectDate: string
  status: string
  issueCount: number
  remark?: string
  projectId: number
  createdAt: string
}

const INSPECTION_STATUS_MAP: Record<string, string> = {
  NORMAL: '正常',
  ISSUE: '异常',
  CLOSED: '已处理'
}

const INSPECTION_TYPE_MAP: Record<string, string> = {
  DAILY: '日常巡检',
  SPECIAL: '专项巡检',
  MONTHLY: '月度巡检'
}

export function formatInspectionStatus(status: string): string {
  return INSPECTION_STATUS_MAP[status] || status
}

export function formatInspectionType(type: string): string {
  return INSPECTION_TYPE_MAP[type] || type
}
