export interface ApiResponse<T = any> {
  code: number
  message: string
  data: T
}

export interface PageList<T> {
  total: number
  items: T[]
  page: number
  pageSize: number
}

export interface LoginParams {
  username: string
  password: string
}

export interface LoginResult {
  token: string
  userInfo: UserInfo
}

export interface UserInfo {
  id: number
  username: string
  realName: string
  projectId: number
  roleId: number
  dataScope: string
  permissions: string[]
}
