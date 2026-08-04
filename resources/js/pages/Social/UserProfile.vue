<script setup lang="ts">
    import PostCommentForm from '@/components/custom/PostComment/PostCommentForm.vue';
    import PostItem from '@/components/custom/PostComment/PostItem.vue';
    import Button from '@/components/ui/button/Button.vue';
    import { store } from '@/routes/posts';
    import { PostType, UserType } from '@/types/social';
    import { Form, Head, setLayoutProps, usePage } from '@inertiajs/vue3';
    import { Hourglass } from '@lucide/vue';
    import { computed } from 'vue';

    const props = defineProps<{
        profile: UserType,
        posts: PostType[],
    }>()

    setLayoutProps({
        breadcrumbs: [
            {
                title: props.profile.username + "'s Profile",
                href: '#',
            },
        ],
    });

    const page = usePage()
    const auth = computed(() => page.props.auth.user)
</script>

<template>
    <Head :title="profile.username + `'s Profile`" />

    <div class="px-4 py-6">
        <div class="space-y-6">
            <div class="text-right">
                <div class="flex items-center justify-end space-x-2">
                    <Form>
                        <Button
                            type="submit"
                            class="hover:cursor-pointer"
                            variant="destructive"
                        >
                            Unfriend
                        </Button>
                    </Form>

                    <Form>
                        <Button
                            type="submit"
                            class="bg-green-500 hover:bg-green-600 hover:cursor-pointer"
                        >Accept
                        </Button>
                    </Form>

                    <Form>
                        <Button
                            type="submit"
                            class="hover:cursor-pointer"
                            variant="destructive"
                        >
                            Ignore
                        </Button>
                    </Form>

                    <div class="flex items-center space-x-2">
                        <Hourglass class="text-green-500" />
                        <span>Pending response...</span>
                    </div>

                    <Form>
                        <Button
                            type="submit"
                            class="bg-blue-500 hover:bg-blue-600 hover:cursor-pointer"
                        >
                            Add Friend
                        </Button>
                    </Form>
                </div>

            </div>

            <!-- Post Form -->
            <PostCommentForm
                :action="store().url"
                :auth
                :btnClr="'bg-green-500 hover:bg-green-600'"
                :btnTxt="'Post'"
            />
            <!-- Post Form -->

            <div class="flex h-full flex-1 flex-col gap-4 rounded-xl py-4 overflow-x-auto">
                <div class="grid auto-rows-min gap-4">

                    <template v-if="posts.length <= 0">
                        <h3
                            class="text-center font-semibold text-lg text-gray-800 leading-tight mt-5"
                            v-if="posts.length <= 0"
                        >
                            Be the first to post...
                        </h3>
                    </template>

                    <template v-else>
                        <PostItem
                            v-for="(post, index) in posts"
                            :key="index"
                            :post
                            :auth
                        />
                    </template>
                </div>
            </div>
        </div>
    </div>
</template>
