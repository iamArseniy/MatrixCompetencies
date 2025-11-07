import {
    Archive,
    BookOpen,
    ChartPie,
    Dumbbell,
    Hammer,
    Home,
    LayoutGrid,
    LayoutList,
    ListChecks,
    Settings,
    Tags,
    UserRound,
    UsersRound,
} from 'lucide-vue-next';

export const adminSidebar = {
    main: [
        {
            title: 'Главная',
            url: '/notifications',
            icon: Home,
        },
        {
            title: 'Матрица компетенций',
            url: '/matrix',
            icon: ChartPie,
        },
    ],
    tables: [
        {
            title: 'Отделы',
            url: '/admin/departments',
            icon: BookOpen,
        },
        {
            title: 'Пользователи',
            url: '/admin/users',
            icon: UsersRound,
        },
        {
            title: 'Группа компетенций',
            url: '/admin/groups',
            icon: LayoutGrid,
        },
        {
            title: 'Компетенции',
            url: '/admin/competencies',
            icon: LayoutList,
        },
        {
            title: 'Навыки',
            url: '/admin/skills',
            icon: Dumbbell,
        },
        {
            title: 'Задания',
            url: '/exercisesPool',
            icon: ListChecks,
        },
        {
            title: 'Тэги',
            url: '/admin/tags',
            icon: Tags,
        },
    ],
    constructor: {
        settings: {
            title: 'Горячие клавиши',
            url: '/admin/settings',
            icon: Settings,
        },
        dialogs: {
            menu: {
                title: 'Конструктор',
                url: '',
                icon: Hammer,
            },
            subs: [
                {
                    title: 'Пользователя',
                    dialogName: 'createUser',
                    url: '',
                },
                {
                    title: 'Отдела',
                    dialogName: 'createDepartment',
                    url: '',
                },
                {
                    title: 'Группы Компетенций',
                    dialogName: 'createCompetencyGroup',
                    url: '',
                },
                {
                    title: 'Компетенции',
                    dialogName: 'createCompetency',
                    url: '',
                },
                {
                    title: 'Навыка',
                    dialogName: 'createSkill',
                    url: '',
                },
                {
                    title: 'Тэгов',
                    dialogName: 'createTag',
                    url: '',
                },
            ],
        },
    },
};

export const userSidebar = {
    main: [
        {
            title: 'Профиль',
            url: '/profile',
            icon: UserRound,
        },
        {
            title: 'Задания',
            url: '/browse',
            icon: ListChecks,
        },
        {
            title: 'Пройденные Задания',
            url: '/archive',
            icon: Archive,
        },
    ],
    tables: [],
    constructor: {
        settings: {
            title: '',
            url: '',
            icon: Settings,
        },
        dialogs: {
            menu: {
                title: '',
                url: '',
                icon: Hammer,
            },
            subs: [],
        },
    },
};

export const getLeadSidebar = (departmentId: number) => {
    return {
        main: [
            {
                title: 'Главная',
                url: '/notifications',
                icon: Home,
            },
            {
                title: 'Матрица компетенций',
                url: '/', // TODO add matrix page
                icon: ChartPie,
            },
        ],
        tables: [
            {
                title: 'Пользователи',
                url: '/admin/users', // TODO не должно быть экшенсов никаких
                icon: UsersRound,
            },
            {
                title: 'Группа компетенций',
                url: `/admin/departments/${departmentId}/`,
                icon: LayoutGrid,
            },
            {
                title: 'Компетенции',
                url: '/admin/competencies',
                icon: LayoutList,
            },
            {
                title: 'Навыки',
                url: '/admin/skills',
                icon: Dumbbell,
            },
            {
                title: 'Задания',
                url: '/', // TODO add exercises
                icon: ListChecks,
            },
            {
                title: 'Тэги',
                url: '/admin/tags',
                icon: Tags,
            },
        ],
        constructor: {
            settings: {
                title: 'Горячие клавиши',
                url: '/admin/settings',
                icon: Settings,
            },
            dialogs: {
                menu: {
                    title: 'Конструктор',
                    url: '',
                    icon: Hammer,
                },
                subs: [
                    {
                        title: 'Группы Компетенций',
                        dialogName: 'createCompetencyGroup',
                        url: '',
                    },
                    {
                        title: 'Компетенции',
                        dialogName: 'createCompetency',
                        url: '',
                    },
                    {
                        title: 'Навыка',
                        dialogName: 'createSkill',
                        url: '',
                    },
                    {
                        title: 'Тэгов',
                        dialogName: 'createTag',
                        url: '',
                    },
                ],
            },
        },
    };
};
