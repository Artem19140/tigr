import { Endpoint } from "./Interfaces"

export interface Address{
    id:number
    capacity:number
    isActive:boolean
    examsExists:boolean
    fullName: string
}

export interface AddressIndex extends Omit<Address, ''> {
    actions: {
        edit:{
            endpoint: Endpoint
            label: string
        } | undefined
        destroy: {
            endpoint: Endpoint
            label: string
        } | undefined
    }
}

export interface AddressEdit extends Omit<Address, ''> {
    backUrl: string,
    updateUrl: string
}

export interface AddressCreate extends Omit<Address, 'isActive' | 'examsExists' | 'id'> {
    storeUrl: string,
    backUrl: string
}

export interface AddressForm {
    region: string | undefined
    city: string | undefined
    street: string | undefined
    house: string | undefined
    building: string | undefined
    floor: string | undefined
    room_type: string | undefined
    room: string | undefined
    capacity: number | undefined
}