export type UserType = {
    id: number,
    avatar: string,
    username: string,
}

export type PostType = {
    id: number,
    user_id: number,
    parent_id?: number,
    body: string,
    created_at: string,
    user: UserType,
}
