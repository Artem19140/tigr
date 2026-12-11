import { Method } from '@inertiajs/core';

export interface RedirectUrl{
    redirectUrl:string
}

export type Paginated<T> = {
    data: T[],
    links:{
        first:string,
        last:string | null,
        prev:string | null,
        next:string
    }
    meta: {
        from: number,
        current_page: number,
        per_page: number,
        to:number
    }
}

export interface PeriodDate{
    dateTo:string | null,
    dateFrom:string | null
}

export interface Action{
    url: string,
    method: string,
    disabled?: boolean
}

export interface Endpoint{
    url: string
    method: Method
}

export interface Country{
    text: string,
    value: string
}