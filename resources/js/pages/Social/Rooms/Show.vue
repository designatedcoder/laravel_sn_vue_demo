<script setup lang="ts">
    import Button from '@/components/ui/button/Button.vue';
    import { Card, CardContent, CardTitle } from '@/components/ui/card';
    import Spinner from '@/components/ui/spinner/Spinner.vue';
    import { Textarea } from '@/components/ui/textarea';
    import { RoomType } from '@/types/social';
    import { Form, Head, Link } from '@inertiajs/vue3';

    defineProps<{
        room: RoomType,
    }>()
</script>

<template>
    <Head title="room name" />

    <div class="flex h-full flex-1 flex-col gap-4 rounded-xl p-4 overflow-x-auto">
        <Card class="p-6 h-full">
            <CardTitle>
                <div class="flex items-center justify-between">
                    <p>room name</p>
                    <p>Current Chatters: 12</p>
                </div>
            </CardTitle>
            <CardContent class="flex space-x-6 px-0">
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

                <!-- CHAT MESSAGES & FORM-->
                <Card class="border gap-0 py-0 w-2/3">
                    <CardContent class="px-0 h-104 max-h-104 overflow-y-auto">
                        <p class="text-center py-2">Be the first...</p>
                        <!-- AUTH -->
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
                        <!-- NON AUTH -->

                        <div ref="bottom"></div>
                    </CardContent>

                    <div class="flex border-t px-4 py-2">
                        <Form class="flex justify-between space-x-4 w-full">
                            <div class="flex flex-col justify-center w-full">
                                <Textarea
                                    id="body"
                                    name="body"
                                    placeholder="Start chatting username..."
                                ></Textarea>

                                <!-- <InputError class="mt-2" :message="errors.body" /> -->
                            </div>
                            <Button type="submit">
                                <Spinner />
                                Submit
                            </Button>
                        </Form>
                    </div>
                </Card>
                <!-- CHAT MESSAGES & FORM-->
            </CardContent>
        </Card>
    </div>
</template>
