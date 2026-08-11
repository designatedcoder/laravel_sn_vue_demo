export type UserType = {
    id: number,
    avatar: string,
    username: string,
    is_friends_with?: boolean,
}

export type CommentType = {
    id: number,
    user_id: number,
    post_id: number,
    body: string,
    created_at: string,
    user: UserType,
}

export type PostType = {
    id: number,
    user_id: number,
    parent_id?: number,
    body: string,
    created_at: string,
    user: UserType,
    comments: CommentType[],
}
