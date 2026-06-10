const STATUS_MAP: Record<string, string> = {
  PENDING: '待分派',
  ASSIGNED: '已分派',
  PROCESSING: '处理中',
  COMPLETED: '已完成',
  CLOSED: '已关闭'
}

const TYPE_MAP: Record<string, string> = {
  COMPLAINT: '报事',
  REPAIR: '报修'
}

const PRIORITY_MAP: Record<string, string> = {
  LOW: '低',
  NORMAL: '普通',
  HIGH: '高',
  URGENT: '紧急'
}

export function formatWorkorderStatus(status: string): string {
  return STATUS_MAP[status] || status
}

export function formatWorkorderType(type: string): string {
  return TYPE_MAP[type] || type
}

export function formatPriority(priority: string): string {
  return PRIORITY_MAP[priority] || priority
}

export function formatDate(date: string | Date | null | undefined): string {
  if (!date) return '-'
  const d = typeof date === 'string' ? new Date(date) : date
  if (isNaN(d.getTime())) return String(date)
  const pad = (n: number) => String(n).padStart(2, '0')
  return `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())} ${pad(d.getHours())}:${pad(d.getMinutes())}:${pad(d.getSeconds())}`
}

const PROJECT_STATUS_MAP: Record<string, string> = {
  ENABLED: '启用',
  DISABLED: '禁用'
}

export function formatProjectStatus(status: string): string {
  return PROJECT_STATUS_MAP[status] || status
}
