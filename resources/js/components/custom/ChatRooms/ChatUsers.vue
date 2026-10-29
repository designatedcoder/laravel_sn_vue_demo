<script setup lang="ts">
    import { Card, CardContent } from '@/components/ui/card';
    import CardTitle from '@/components/ui/card/CardTitle.vue';
    import { Link } from '@inertiajs/vue3';

</script>

<template>
    <Card class="border gap-0 py-0 w-1/3">
        <CardTitle class="text-center border text-lg py-2">Members</CardTitle>
        <CardContent class="px-0 h-116 max-h-116 overflow-y-auto">
            <p class="text-center py-2">loading...</p>
            <div class="hover:bg-gray-200">
                <Link
                    href="#"
                    class="flex items-center space-x-3 p-4 w-full border border-y"
                >
                    <!-- <Avatar class="h-8 w-8 overflow-hidden rounded-full"> -->
                    <!--     <AvatarImage -->
                    <!--         src="avatar" -->
                    <!--         alt="username" -->
                    <!--     /> -->
                    <!-- </Avatar> -->
                <p class="overflow-hidden">@username</p>
                </Link>
            </div>
            <div class="hover:bg-gray-200">
                <Link
                    href="#"
                    class="flex items-center space-x-3 p-4 w-full border border-y"
                >
                    <!-- <Avatar class="h-8 w-8 overflow-hidden rounded-full"> -->
                    <!--     <AvatarImage -->
                    <!--         src="avatar" -->
                    <!--         alt="username" -->
                    <!--     /> -->
                    <!-- </Avatar> -->
                <p class="overflow-hidden">@username</p>
                </Link>
            </div>
            <div class="hover:bg-gray-200">
                <Link
                    href="#"
                    class="flex items-center space-x-3 p-4 w-full border border-y"
                >
                    <!-- <Avatar class="h-8 w-8 overflow-hidden rounded-full"> -->
                    <!--     <AvatarImage -->
                    <!--         src="avatar" -->
                    <!--         alt="username" -->
                    <!--     /> -->
                    <!-- </Avatar> -->
                <p class="overflow-hidden">@username</p>
                </Link>
            </div>
        </CardContent>
    </Card>
</template>
