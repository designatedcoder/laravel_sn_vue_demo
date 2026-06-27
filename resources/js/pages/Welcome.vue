<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { dashboard, login } from '@/routes';
import { register } from '@/routes';
</script>

<template>
    <Head title="Welcome">
        <link rel="preconnect" href="https://rsms.me/" />
        <link rel="stylesheet" href="https://rsms.me/inter/inter.css" />
    </Head>
    <div class="flex flex-col min-h-screen md:flex-row">
        <div class="shrink-0 flex md:w-3/5">
            <img
                src="https://cdn.pixabay.com/photo/2019/03/12/12/47/people-4050698_1280.jpg"
                alt="Laravel Social Network"
                class="w-full object-cover shadow-xl/50"
            />
        </div>
        <div class="flex-1 flex flex-col items-center justify-center space-y-8">
            <div>
                <p class="text-4xl">Social Network</p>
            </div>
            <div class="hidden md:block">
                <img
                    :src="'/storage/images/defaults/chatty-icon-8.png'"
                    alt="Social Network"
                    class="border border-gray-400 h-64 object-cover rounded shadow-xl"
                />
            </div>
            <div class="flex space-x-6">
                <Link
                    v-if="$page.props.auth.user"
                    :href="dashboard()"
                    class="inline-block rounded-sm border border-[#19140035] px-5 py-1.5 text-xl leading-normal text-[#1b1b18] hover:border-[#1915014a] dark:border-[#3E3E3A] dark:text-[#EDEDEC] dark:hover:border-[#62605b]"
                >
                    Dashboard
                </Link>

                <template v-else>
                    <Link
                        :href="login()"
                        class="inline-block rounded-sm border border-transparent px-5 py-1.5 text-xl leading-normal text-[#1b1b18] hover:border-[#19140035] dark:text-[#EDEDEC] dark:hover:border-[#3E3E3A]"
                    >
                        Login
                    </Link>

                    <Link
                        :href="register()"
                        class="inline-block rounded-sm border border-[#19140035] px-5 py-1.5 text-xl leading-normal text-[#1b1b18] hover:border-[#1915014a] dark:border-[#3E3E3A] dark:text-[#EDEDEC] dark:hover:border-[#62605b]"
                    >
                        Register
                    </Link>
                </template>
            </div>
        </div>
    </div>
</template>
