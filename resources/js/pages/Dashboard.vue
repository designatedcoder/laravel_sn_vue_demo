<script setup lang="ts">
    import PostCommentForm from '@/components/custom/PostComment/PostCommentForm.vue';
    import PostItem from '@/components/custom/PostComment/PostItem.vue';
    import { store } from '@/routes/posts';
    import { PostType } from '@/types/social';
    import { Head, usePage } from '@inertiajs/vue3';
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
            <PostCommentForm
                :action="store().url"
                :authUsername="auth.username"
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
                            :authUsername="auth.username"
                        />
                    </template>
                </div>
            </div>
        </div>
    </div>
</template>
