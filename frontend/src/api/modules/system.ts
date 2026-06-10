import request from '@/api/request'
import type { PageList, UserInfo } from '@/api/types'

export interface UserListParams {
  page?: number
  pageSize?: number
  keyword?: string
}

export function userList(params: UserListParams): Promise<PageList<UserInfo>> {
  return request.get('/system/users', { params })
}
