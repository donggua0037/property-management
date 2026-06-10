export interface Project {
  id: number
  projectCode: string
  name: string
  address: string
  contactPerson: string
  contactPhone: string
  buildingCount: number
  status: string
  remark?: string
  createdAt: string
}
