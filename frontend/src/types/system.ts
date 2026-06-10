export interface Role {
  id: number
  code: string
  name: string
  dataScope: string
  description: string
  createdAt: string
}

export interface UserSystem {
  id: number
  username: string
  realName: string
  roleName: string
  projectName: string
  dataScope: string
  status: string
  createdAt: string
}
