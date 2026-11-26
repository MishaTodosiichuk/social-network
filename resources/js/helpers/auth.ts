import { User } from '@/enums/UserType';

export function isSameUser(
    profileUser: Pick<User, 'id' | 'username'> | null | undefined,
    authUser: Pick<User, 'id' | 'username'> | null | undefined
): boolean {
    if (!profileUser || !authUser) {
        return false;
    }

    return Number(profileUser.id) === Number(authUser.id);
}
