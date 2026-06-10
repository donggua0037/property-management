import request from '@/api/request'
import type { PageList } from '@/api/types'
import type { Workorder, WorkorderLog } from '@/types/workorder'
import {
  mockWorkorders,
  mockWorkorderLogs,
  createMockWorkorder,
  updateMockWorkorderStatus
} from '@/mock/data'

const USE_MOCK = true

export interface WorkorderListParams {
  page?: number
  pageSize?: number
  status?: string
  type?: string
  keyword?: string
}

function delay<T>(data: T, ms = 200): Promise<T> {
  return new Promise(resolve => setTimeout(() => resolve(data), ms))
}

export function list(params: WorkorderListParams): Promise<PageList<Workorder>> {
  if (USE_MOCK) {
    const page = params.page || 1
    const pageSize = params.pageSize || 10
    let filtered = [...mockWorkorders]
    if (params.status && params.status !== '') filtered = filtered.filter(w => w.status === params.status)
    if (params.type && params.type !== '') filtered = filtered.filter(w => w.type === params.type)
    if (params.keyword && params.keyword !== '') {
      const kw = params.keyword.toLowerCase()
      filtered = filtered.filter(w => w.title.toLowerCase().includes(kw) || w.workorderNo.toLowerCase().includes(kw))
    }
    const total = filtered.length
    const items = filtered.slice((page - 1) * pageSize, page * pageSize)
    return delay({ total, items, page, pageSize })
  }
  return request.get('/workorders', { params })
}

export function detail(id: number): Promise<Workorder> {
  if (USE_MOCK) {
    const w = mockWorkorders.find(x => x.id === id)
    if (!w) return Promise.reject(new Error('工单不存在'))
    return delay({ ...w })
  }
  return request.get(`/workorders/${id}`)
}

export function create(data: Partial<Workorder>): Promise<Workorder> {
  if (USE_MOCK) {
    const w = createMockWorkorder(data)
    return delay({ ...w }, 300)
  }
  return request.post('/workorders', data)
}

export function assign(id: number, assigneeId: number, remark?: string): Promise<Workorder> {
  if (USE_MOCK) {
    const w = updateMockWorkorderStatus(id, 'ASSIGNED')
    if (!w) return Promise.reject(new Error('工单不存在'))
    w.assigneeId = assigneeId
    return delay({ ...w })
  }
  return request.post(`/workorders/${id}/assign`, { assigneeId, remark })
}

export function grab(id: number): Promise<Workorder> {
  if (USE_MOCK) {
    const w = mockWorkorders.find(x => x.id === id)
    if (!w) return Promise.reject(new Error('工单不存在'))
    if (w.status !== 'PENDING') return Promise.reject(new Error('该工单状态不允许抢单'))
    if (w.assigneeId !== null) return Promise.reject(new Error('该工单已被抢单'))
    const updated = updateMockWorkorderStatus(id, 'ASSIGNED')
    if (updated) updated.assigneeId = 1
    return delay({ ...updated! })
  }
  return request.post(`/workorders/${id}/grab`)
}

export function start(id: number): Promise<Workorder> {
  if (USE_MOCK) {
    const w = updateMockWorkorderStatus(id, 'PROCESSING')
    if (!w) return Promise.reject(new Error('工单不存在'))
    return delay({ ...w })
  }
  return request.post(`/workorders/${id}/start`)
}

export function complete(id: number, content: string): Promise<Workorder> {
  if (USE_MOCK) {
    const w = updateMockWorkorderStatus(id, 'COMPLETED')
    if (!w) return Promise.reject(new Error('工单不存在'))
    return delay({ ...w })
  }
  return request.post(`/workorders/${id}/complete`, { content })
}

export function close(id: number, reason: string): Promise<void> {
  if (USE_MOCK) {
    const w = updateMockWorkorderStatus(id, 'CLOSED')
    if (!w) return Promise.reject(new Error('工单不存在'))
    return delay(undefined)
  }
  return request.post(`/workorders/${id}/close`, { reason })
}

export function cancelAssign(id: number, reason: string): Promise<Workorder> {
  if (USE_MOCK) {
    const w = mockWorkorders.find(x => x.id === id)
    if (!w) return Promise.reject(new Error('工单不存在'))
    w.status = 'PENDING'
    w.assigneeId = null
    w.version += 1
    return delay({ ...w })
  }
  return request.post(`/workorders/${id}/cancel-assign`, { reason })
}

export function logs(id: number): Promise<WorkorderLog[]> {
  if (USE_MOCK) {
    return delay([...(mockWorkorderLogs[id] || [])])
  }
  return request.get(`/workorders/${id}/logs`)
}
