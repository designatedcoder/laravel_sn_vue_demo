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
    likes_count: number,
    dislikes_count: number,
    user_liked: boolean,
    user_disliked: boolean,
    human_time: string,
    user: UserType,
}

export type PostType = {
    id: number,
    user_id: number,
    parent_id?: number,
    body: string,
    likes_count: number,
    dislikes_count: number,
    user_liked: boolean,
    user_disliked: boolean,
    human_time: string,
    user: UserType,
    comments: CommentType[],
}

export type MemberType = {
    data: UserType[],
    current_page: number,
    last_page: number,
}

export type MessageType = {
    id: number,
    user_id: number,
    room_id: number,
    body: string,
    created_at: string,
    user: UserType,
}

export type RoomType = {
    id: number,
    name: string,
    slug: string,
    currently_active: number,
    messages: MessageType[],
}
