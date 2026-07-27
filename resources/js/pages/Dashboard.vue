<script setup lang="ts">
    import InputError from '@/components/InputError.vue';
    import { Avatar, AvatarImage } from '@/components/ui/avatar';
    import Button from '@/components/ui/button/Button.vue';
    import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
    import Spinner from '@/components/ui/spinner/Spinner.vue';
    import { Textarea } from '@/components/ui/textarea';
    import { profiles } from '@/routes';
    import { store } from '@/routes/posts';
    import { PostType } from '@/types/social';
    import { Form, Head, Link, usePage } from '@inertiajs/vue3';
    import { ThumbsDown, ThumbsUp } from '@lucide/vue';
    import { computed } from 'vue';

    defineOptions({
        layout: {
            breadcrumbs: [
                {
                    title: 'Dashboard',
                    href: '#',
                },
            ],
        },
    });

    defineProps<{
        posts: PostType[]
    }>()

    const page = usePage()
    const auth = computed(() => page.props.auth.user)
</script>

<template>
    <Head title="Dashboard" />

    <div class="px-4 py-6">
        <div class="space-y-6">

            <!-- Post Form -->
            <Form
                :action="store()"
                method="POST"
                :resetOnSuccess="['body']"
                :options="{
                    preserveScroll: true
                }"
                v-slot="{errors, processing}"
                class="flex flex-col gap-6"
            >
                <div class="grid gap-2">
                    <Textarea
                        id="body"
                        name="body"
                        class="mt-1 block w-full"
                        :placeholder="`Post something @` + auth.username + ` ...`"
                    />
                    <InputError class="mt-2" :message="errors.body" />
                </div>

                <div class="flex justify-end items-center gap-4">
                    <Button
                        type="submit"
                        class="bg-green-500 hover:bg-green-600 hover:cursor-pointer"
                        :disabled="processing"
                    >
                        <Spinner
                            class="h-4 w-4 animate-spin"
                            v-if="processing"
                        />
                        Post
                    </Button>
                </div>
            </Form>
            <!-- Post Form -->

            <div class="flex h-full flex-1 flex-col gap-4 rounded-xl py-4 overflow-x-auto">
                <div class="grid auto-rows-min gap-4">
                    <h3
                        class="text-center font-semibold text-lg text-gray-800 leading-tight mt-5"
                        v-if="posts.length <= 0"
                    >
                        Be the first to post...
                    </h3>

                    <Card class="bg-gray-200 dark:bg-card"
                        v-for="(post, index) in posts"
                        :key="index"
                        v-else
                    >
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
                </div>
            </div>
        </div>
    </div>
</template>
