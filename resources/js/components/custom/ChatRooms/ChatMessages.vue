<script setup lang="ts">
    import { Card, CardTitle } from '@/components/ui/card';
    import { MessageType } from '@/types/social';
    import { Link } from '@inertiajs/vue3';

    defineProps<{
        messages: MessageType
    }>()
</script>

<template>
    <Card class="bg-green-400 gap-1 mx-6 my-4 p-4">
        <CardTitle class="flex items-center justify-between text-green-900">
            <Link href="#" class="flex items-center space-x-1">
                <!-- <Avatar class="h-8 w-8 overflow-hidden rounded-full"> -->
                <!--     <AvatarImage -->
                <!--         src="avatar" -->
                <!--         alt="username" -->
                <!--     /> -->
                <!-- </Avatar> -->

            <div class="hover:underline">username</div>
            </Link>
            <span>date</span>
        </CardTitle>
        <CardContent class="text-green-800 px-0">
            Lorem ipsum dolor sit amet consectetur adipisicing elit. Illo dolorum consectetur ad dolore vel. Porro beatae eligendi cumque fugit quisquam? Pariatur labore amet doloremque eius, sequi temporibus eaque placeat aut?
        </CardContent>
    </Card>
    <!-- AUTH -->

    <!-- NON AUTH -->
    <Card class="bg-blue-200 gap-1 mx-6 my-4 p-4">
        <CardTitle class="flex items-center justify-between text-green-900 flex-row-reverse">
            <Link href="#" class="flex items-center space-x-1">
                <!-- <Avatar class="h-8 w-8 overflow-hidden rounded-full"> -->
                <!--     <AvatarImage -->
                <!--         src="avatar" -->
                <!--         alt="username" -->
                <!--     /> -->
                <!-- </Avatar> -->

            <div class="hover:underline">username</div>
            </Link>
            <span>date</span>
        </CardTitle>
        <CardContent class="text-green-800 px-0 text-end">
            Lorem ipsum dolor sit amet consectetur adipisicing elit. Illo dolorum consectetur ad dolore vel. Porro beatae eligendi cumque fugit quisquam? Pariatur labore amet doloremque eius, sequi temporibus eaque placeat aut?
        </CardContent>
    </Card>
</template>
