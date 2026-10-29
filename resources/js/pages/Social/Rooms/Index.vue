<script setup lang="ts">
    import Button from '@/components/ui/button/Button.vue';
    import { Card, CardContent } from '@/components/ui/card';
    import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
    import { Link } from '@inertiajs/vue3';

    type RoomType = {
        id: number,
        name: string,
        slug: string,
        currently_active: number,
    }

    const props = defineProps<{
        rooms: RoomType[]
    }>()
</script>

<template>
    <Head title="Chat Rooms" />

    <div class="flex h-full flex-1 flex-col gap-4 rounded-xl p-4 overflow-x-auto">
        <Card>
            <CardContent>
                <Table class="w-3/4 mx-auto">
                    <TableHeader>
                        <TableRow>
                            <TableHead>Room Name:</TableHead>
                            <TableHead class="text-center">Chatting Users</TableHead>
                            <TableHead class="text-right">Start Chatting</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableRow>
                            <TableCell class="font-medium">
                                room name
                            </TableCell>
                            <TableCell class="text-center">5</TableCell>
                            <TableCell class="text-right">
                                <Button>
                                    <Link href="#">Join</Link>
                                </Button>
                            </TableCell>
                        </TableRow>
                        <TableRow>
                            <TableCell class="font-medium">
                                room name
                            </TableCell>
                            <TableCell class="text-center">6</TableCell>
                            <TableCell class="text-right">
                                <Button>
                                    <Link href="#">Join</Link>
                                </Button>
                            </TableCell>
                        </TableRow>
                        <TableRow>
                            <TableCell class="font-medium">
                                room name
                            </TableCell>
                            <TableCell class="text-center">5</TableCell>
                            <TableCell class="text-right">
                                <Button>
                                    <Link href="#">Join</Link>
                                </Button>
                            </TableCell>
                        </TableRow>
                        <TableRow>
                            <TableCell class="font-medium">
                                room name
                            </TableCell>
                            <TableCell class="text-center">9</TableCell>
                            <TableCell class="text-right">
                                <Button>
                                    <Link href="#">Join</Link>
                                </Button>
                            </TableCell>
                        </TableRow>
                    </TableBody>
                </Table>
            </CardContent>
        </Card>
    </div>
</template>
