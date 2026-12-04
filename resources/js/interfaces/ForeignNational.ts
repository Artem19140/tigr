import { Enrollment } from "./Enrollment"

export interface ForeignNational{
  id:number,
  name:string,
  surname:string,
  patronymic:string | undefined,
  nameLatin:string
  surnameLatin:string
  patronymicLatin:string | undefined
  passportNumber:string | undefined
  passportSeries:string | undefined
  issuedBy:string | null
  issuedDate:string | null
  phone: number | null
  citizenship:string | undefined
  dateBirth:string | null
  comment:string | null
  gender:string | null
  addressReg:string,
}

export interface ForeignNationalView {
  id:number
  fullName:string
  fullNameLatin:string
  fullPassport:string
  enrollments:Array<Enrollment>,
  documents: Array<ForeignNationalDocument>
  creatorFullName:string
  issuedBy:string | null
  issuedDate:string | null
  phone: string | null
  dateBirth:string | null
  citizenship:string | null
}

export interface ForeignNationalEdit extends ForeignNational{
  id:number
  fullName:string
  fullNameLatin:string
  fullPassport:string
  issuedBy:string | null
  issuedDate:string | null
  phone: number | null
  dateBirth:string | null
  citizenship:string | undefined
  noPatronymic: boolean
  noPassportNumber: boolean
  noPassportSeries: boolean
  noPatronymicLatin:boolean,
  noPhone:boolean
}

export interface ForeignNationalEditForm extends Omit<ForeignNationalEdit, 
    'fullName' | 'fullNameLatin' | 'id' | 'fullPassport'
>{

}

export interface ForeignNationalCreate extends Omit<ForeignNational,
    'id' | 'fullName' | 'fullNameLatin' | 'addressReg'
>{
  addressReg : undefined | null
  issuedBy:string | null
  issuedDate:string | null
  phone: string | null
  dateBirth:string | null
  citizenship:string | undefined
  hasPayment:boolean 
  examId: number | undefined
  passportTranslate: File | undefined
  passport: File | undefined
  noPatronymic: boolean
  noPassportNumber: boolean
  noPassportSeries: boolean
  noPatronymicLatin:boolean,
  noPhone:boolean
}

export interface ForeignNationalEnrollment{
  id:number
  fullName:string
  dateBirth:string,
  // needFillData: {
  //     needFill:boolean,
  //     emptyFields: Array<string>
  // }
}

export interface ForeignNationalIndex{
  id:number,
  fullName:string,
  dateBirth:string,
  showUrl: string
}

export type ForeignNationalFilters= {
  surname?: string ,
  name?: string ,
  patronymic?: string ,
  passportSeries?: string ,
  passportNumber?: string ,
  id?: number ,
}

export interface ForeignNationalDocument {
  id: number,
  updatedAt: string,
  type: string,
  actions: {
    downloadUrl: string,
    updateUrl: string
  }
}