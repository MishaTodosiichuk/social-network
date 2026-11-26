export interface User {
    id: number;
    name: string;
    email?: string;
    email_verified_at?: string | null;
    created_at?: string;
    updated_at?: string;
    username: string;
    cover_path: string | null;
    avatar_path: string | null;
}
