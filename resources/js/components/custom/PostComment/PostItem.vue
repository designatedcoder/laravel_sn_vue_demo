<script setup lang="ts">
    import { Avatar, AvatarImage } from '@/components/ui/avatar';
    import Button from '@/components/ui/button/Button.vue';
    import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
    import Spinner from '@/components/ui/spinner/Spinner.vue';
    import Textarea from '@/components/ui/textarea/Textarea.vue';
    import { profiles } from '@/routes';
    import { PostType, UserType } from '@/types/social';
    import { Form, Link } from '@inertiajs/vue3';
    import { ThumbsDown, ThumbsUp } from '@lucide/vue';

    defineProps<{
        post: PostType,
        auth: UserType
        profile?: UserType,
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
                    {{ post.created_at }}
                </span>
            </CardTitle>
        </CardHeader>
        <CardContent>
            <p>
                {{ post.body }}
            </p>
            <div class="flex items-center space-x-2 py-6">
                <div class="flex items-center space-x-2">
                    <span>3</span>
                    <Form>
                        <button
                            type="submit"
                            class="text-blue-700 hover:cursor-pointer focus:outline-none"
                        >
                            <ThumbsUp class="h-4 w-4" />
                        </button>
                    </Form>
                </div>
                <div class="flex items-center space-x-2">
                    <span>5</span>
                    <Form>
                        <button
                            type="submit"
                            class="text-red-700 hover:cursor-pointer focus:outline-none"
                        >
                            <ThumbsDown class="h-4 w-4" />
                        </button>
                    </Form>
                </div>
            </div>

            <!-- Comment Form -->
            <Form class="flex flex-col gap-6">
                <div class="grid gap-2">
                    <Textarea
                        id="body"
                        name="body"
                        class="mt-1 block w-full bg-white"
                        :placeholder="`Post something @` + auth.username + ` ...`"
                    />
                    <!-- <InputError class="mt-2" :message="errors.body" /> -->
                </div>

                <div class="flex justify-end items-center gap-4">
                    <Button
                        type="submit"
                        class="hover:cursor-pointer"
                    >
                        <Spinner class="h-4 w-4 animate-spin" />
                        Comment
                    </Button>
                </div>
            </Form>
            <!-- Comment Form -->

            <Card class="mt-6 ml-10">
                <CardHeader>
                    <CardTitle class="flex items-center justify-between">
                        <div class="flex items-center space-x-4">
                            <Avatar class="h-8 w-8 overflow-hidden rounded-full">
                                <AvatarImage
                                    :src="auth.avatar"
                                    :alt="auth.username"
                                />
                            </Avatar>

                            <Link
                                href="#"
                                class="hover:underline"
                            >
                                @ {{ auth.username }}
                            </Link>
                        </div>
                        <span class="italic">
                            date
                        </span>
                    </CardTitle>
                </CardHeader>
                <CardContent>
                    <p>
                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Reprehenderit eligendi perspiciatis rem temporibus laborum esse similique pariatur, asperiores porro, voluptatem accusantium corporis atque. Minus provident esse harum ratione alias excepturi!
                    </p>
                    <div class="flex items-center space-x-2 py-6">
                        <div class="flex items-center space-x-2">
                            <span>
                                3
                            </span>
                            <Form>
                                <button type="submit" class="text-blue-700 focus:outline-none  hover:cursor-pointer">
                                    <ThumbsUp class="h-4 w-4" />
                                </button>
                            </Form>
                        </div>
                        <div class="flex items-center space-x-2">
                            <span>
                                5
                            </span>
                            <Form>
                                <button type="submit" class="text-red-700 focus:outline-none hover:cursor-pointer">
                                    <ThumbsDown class="h-4 w-4" />
                                </button>
                            </Form>
                        </div>
                    </div>
                </CardContent>
            </Card>

        </CardContent>
    </Card>
</template>
