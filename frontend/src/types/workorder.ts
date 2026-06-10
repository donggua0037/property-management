export interface Workorder {
  id: number
  workorderNo: string
  type: string
  title: string
  content: string
  priority: string
  status: string
  location: string
  submitterId: number
  assigneeId: number | null
  assigneeName?: string
  submitterName?: string
  projectId: number
  version: number
  createdAt: string
  completedAt: string | null
}

export interface WorkorderLog {
  id: number
  workorderId: number
  operatorId: number
  operatorName?: string
  action: string
  content: string
  oldStatus: string | null
  newStatus: string
  createdAt: string
}
