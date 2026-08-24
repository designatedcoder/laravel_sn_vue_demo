<script setup lang="ts">
    import { Avatar, AvatarImage } from '@/components/ui/avatar';
    import { Card, CardContent, CardHeader } from '@/components/ui/card';
    import CardTitle from '@/components/ui/card/CardTitle.vue';
    import { profiles } from '@/routes';
    import dislikes from '@/routes/dislikes';
    import likes from '@/routes/likes';
    import { CommentType } from '@/types/social';
    import { Form, Link } from '@inertiajs/vue3';
    import { ThumbsDown, ThumbsUp } from '@lucide/vue';

    defineProps<{
        comment: CommentType
    }>()
</script>

<template>
    <Card class="mt-6 ml-10">
        <CardHeader>
            <CardTitle class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <Avatar class="h-8 w-8 overflow-hidden rounded-full">
                        <AvatarImage
                            :src="comment.user.avatar"
                            :alt="comment.user.username"
                        />
                    </Avatar>

                    <Link
                        :href="profiles(comment.user.username)"
                        class="hover:underline"
                    >
                        @ {{ comment.user.username }}
                    </Link>
                </div>
                <span class="italic">
                    {{ comment.created_at }}
                </span>
            </CardTitle>
        </CardHeader>
        <CardContent>
            <p>
                {{ comment.body }}
            </p>
            <div class="flex items-center space-x-2 py-6">
                <div class="flex items-center space-x-2">
                    <span>
                        {{ comment.likes_count }}
                    </span>
                    <Form
                        :action="likes.comment(comment)"
                        method="POST"
                        :options="{preserveScroll: true}"
                    >
                        <button type="submit" class="text-blue-700 focus:outline-none  hover:cursor-pointer">
                            <ThumbsUp
                                class="h-4 w-4"
                                :class="comment.user_liked ? 'fill-current': ''"
                            />
                        </button>
                    </Form>
                </div>
                <div class="flex items-center space-x-2">
                    <span>
                        {{ comment.dislikes_count }}
                    </span>
                    <Form
                        :action="dislikes.comment(comment)"
                        method="PATCH"
                        :options="{preserveScroll: true}"
                    >
                        <button type="submit" class="text-red-700 focus:outline-none hover:cursor-pointer">
                            <ThumbsDown
                                class="h-4 w-4"
                                :class="comment.user_disliked ? 'fill-current': ''"
                            />
                        </button>
                    </Form>
                </div>
            </div>
        </CardContent>
    </Card>
</template>
