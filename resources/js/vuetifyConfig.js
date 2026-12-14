import { createVuetify } from 'vuetify'
import { aliases, mdi } from 'vuetify/iconsets/mdi-svg'
import { ru } from 'vuetify/locale'
import 'vuetify/styles'
import { StringDateAdapter } from 'vuetify/date/adapters/string'

let savedTheme = null

try {
    savedTheme = localStorage.getItem('app-theme')
} catch {
    savedTheme = null
}

export const vuetify = createVuetify({
    date: {
        adapter: StringDateAdapter,
    },

    icons: {
        defaultSet: 'mdi',
        aliases,
        sets: {
            mdi,
        },
    },

    theme: {
        defaultTheme: savedTheme === 'dark' ? 'dark' : 'light',
        transition: true,

        themes: {
            light: {
                dark: false,
                colors: {
                    background: '#F6F8FC',
                    surface: '#FFFFFF',
                    'surface-bright': '#FFFFFF',
                    'surface-light': '#F0F3F9',
                    'surface-variant': '#E9EEF6',
                    'on-surface-variant': '#475569',

                    primary: '#405CF5',
                    secondary: '#64748B',

                    success: '#138A63',
                    warning: '#B7791F',
                    error: '#D14343',
                    info: '#2383C5',

                    create: '#138A63',
                },
            },

            dark: {
                dark: true,
                colors: {
                    background: '#0B1220',
                    surface: '#111C2E',
                    'surface-bright': '#1B2940',
                    'surface-light': '#1A2940',
                    'surface-variant': '#26364D',
                    'on-surface-variant': '#C0CCDC',

                    primary: '#8EA2FF',
                    secondary: '#A3B1C6',

                    success: '#34C98A',
                    warning: '#E6AD55',
                    error: '#F07878',
                    info: '#65B5E8',

                    create: '#34C98A',
                },
            },
        },
    },

    locale: {
        locale: 'ru',
        fallback: 'ru',
        messages: { ru },
    },

    defaults: {
        VCard: {
            rounded: 'lg',
        },

        VCardTitle: {
            class: 'text-title-medium font-weight-semibold',
        },

        VCardSubtitle: {
            class: 'text-body-small text-medium-emphasis mt-1',
        },

        VTextField: {
            density: 'comfortable',
            variant: 'outlined',
            rounded: 'lg',
            validateOn: 'blur',
        },

        VCombobox: {
            density: 'comfortable',
            variant: 'outlined',
            rounded: 'lg',
            validateOn: 'blur',
        },

        VTextarea: {
            density: 'comfortable',
            variant: 'outlined',
            rounded: 'lg',
            persistentHint: true,
            validateOn: 'blur',
        },

        VSelect: {
            density: 'comfortable',
            variant: 'outlined',
            rounded: 'lg',
            validateOn: 'blur',
        },

        VNumberInput: {
            density: 'comfortable',
            variant: 'outlined',
            rounded: 'lg',
            validateOn: 'blur',
        },

        VAutocomplete: {
            density: 'comfortable',
            variant: 'outlined',
            rounded: 'lg',
            validateOn: 'blur',
        },

        VDateInput: {
            density: 'comfortable',
            variant: 'outlined',
            rounded: 'lg',
            prependIcon: '',
            prependInnerIcon: '$calendar',
            validateOn: 'blur',
        },

        VBtn: {
            rounded: 'lg',
        },

        VChip: {
            rounded: 'lg',
        },

        VAlert: {
            variant: 'tonal',
            density: 'comfortable',
            rounded: 'lg',
        },

        VDialog: {
            maxWidth: 600,
        },

        VTooltip: {
            openDelay: 300,
            closeDelay: 100,
        },
    },
})