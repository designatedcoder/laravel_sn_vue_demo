<script setup lang="ts">
    import { Avatar, AvatarImage } from '@/components/ui/avatar';
    import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
    import { profiles } from '@/routes';
    import { store } from '@/routes/comments';
    import { PostType } from '@/types/social';
    import { Form, Link } from '@inertiajs/vue3';
    import { ThumbsDown, ThumbsUp } from '@lucide/vue';
    import PostCommentForm from './PostCommentForm.vue';
    import CommentItem from './CommentItem.vue';
    import likes from '@/routes/likes';
    import dislikes from '@/routes/dislikes';

    defineProps<{
        post: PostType,
        authUsername: string,
        profile?: number,
    }>()
</script>

<template>
    <Card class="bg-gray-200 dark:bg-card">
        <CardHeader>
            <CardTitle class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <Avatar class="h-8 w-8 overflow-hidden rounded-full">
                        <AvatarImage
                            :src="post.user.avatar"
                            :alt="post.user.username"
                        />
                    </Avatar>

                    <Link
                        :href="profiles(post.user.username)"
                        class="hover:underline"
                    >
                        @{{ post.user.username }}
                    </Link>
                </div>
                <span class="italic">
                    {{ post.human_time }}
                </span>
            </CardTitle>
        </CardHeader>
        <CardContent>
            <p>
                {{ post.body }}
            </p>
            <div class="flex items-center space-x-2 py-6">
                <div class="flex items-center space-x-2">
                    <span>
                        {{ post.likes_count }}
                    </span>
                    <Form
                        :action="likes.post(post)"
                        method="POST"
                        :options="{preserveScroll: true}"
                    >
                        <button
                            type="submit"
                            class="text-blue-700 hover:cursor-pointer focus:outline-none"
                        >
                            <ThumbsUp
                                class="h-4 w-4"
                                :class="post.user_liked ? 'fill-current': ''"
                            />
                        </button>
                    </Form>
                </div>
                <div class="flex items-center space-x-2">
                    <span>
                        {{ post.dislikes_count }}
                    </span>
                    <Form
                        :action="dislikes.post(post)"
                        method="PATCH"
                        :options="{preserveScroll: true}"
                    >
                        <button
                            type="submit"
                            class="text-red-700 hover:cursor-pointer focus:outline-none"
                        >
                            <ThumbsDown
                                class="h-4 w-4"
                                :class="post.user_disliked ? 'fill-current': ''"
                            />
                        </button>
                    </Form>
                </div>
            </div>

            <!-- Comment Form -->
            <PostCommentForm
                :action="store(post.id).url"
                :authUsername
                :bgClr="'bg-white'"
                :btnTxt="'Comment'"
                :profile
            />
            <!-- Comment Form -->

            <template v-if="post.comments.length >=0">
                <CommentItem
                    v-for="(comment, index) in post.comments"
                    :key="index"
                    :comment
                />
            </template>
        </CardContent>
    </Card>
</template>
