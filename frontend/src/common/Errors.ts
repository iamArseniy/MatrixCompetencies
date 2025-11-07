export enum Errors {
    NOT_AUTHORIZED = 'Пользователь не авторизован для данного действия',
    USER_NOT_FOUND = 'Пользователь с таким email или паролем не существует!',
    ALREADY_REGISTERED = 'Пользователь с таким email уже зарегестрирован!',
    NO_COMPETENCY_FOUND = 'No competency groups found',
}

export enum BackendErrors {
    NOT_AUTHORIZED_1 = 'Expired JWT Token',
    NOT_AUTHORIZED_2 = 'Invalid JWT Token',
    NOT_AUTHORIZED_3 = 'JWT Token not found',
    USER_NOT_FOUND = 'Invalid credentials.',
    RT_TOKEN_INVALID = 'JWT Refresh Token Not Found',
    RT_TOKEN_NOT_FOUND = 'Missing JWT Refresh Token',
}

export const AccessTokenErrors = [
    BackendErrors.NOT_AUTHORIZED_1,
    BackendErrors.NOT_AUTHORIZED_2,
    BackendErrors.NOT_AUTHORIZED_3,
];

export const BackendTokenErrors = [BackendErrors.RT_TOKEN_INVALID, BackendErrors.RT_TOKEN_NOT_FOUND];
