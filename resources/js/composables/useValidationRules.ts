export const useValidationRules = () => {
    const email = [
        (v: string) => !!v || 'Введите email',
        (v: string) => /.+@.+\..+/.test(v) || 'Некорректный email',
    ]

    const required = [
        (v: any) => !!v || 'Поле обязательно'
    ]

    const phone = [
        (v: string) => /^[0-9]+$/.test(v) || 'Поле телефон должно состоять только из цифр',
        (v: number) => String(v).length === 10 || 'Поле телефон должно иметь 10 цифр'
    ]
    return {
        email,
        required,
        phone
    }
}