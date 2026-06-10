export interface FeeBill {
  id: number
  billNo: string
  ownerName: string
  roomNo: string
  feeType: string
  amount: number
  billMonth: string
  status: string
  payDate: string | null
  remark?: string
  projectId: number
  createdAt: string
}
