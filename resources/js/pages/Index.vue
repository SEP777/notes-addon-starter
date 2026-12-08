<script setup lang="ts">
import { Form, Head, router } from '@inertiajs/vue3';
import { ExternalLink, Trash2 } from '@lucide/vue';
import Heading from '@/components/Heading.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';

type Link = { id: number; url: string; title: string };

defineProps<{ links: Link[] }>();

function remove(link: Link) {
    router.delete(`/lesezeichen/${link.id}`, { preserveScroll: true });
}
</script>

<template>
    <Head title="Lesezeichen" />

    <div class="mx-auto grid w-full max-w-3xl gap-6 p-4">
        <Heading
            title="Lesezeichen"
            description="Links merken und wiederfinden."
            help="lesezeichen"
        />

        <Form
            action="/lesezeichen"
            method="post"
            reset-on-success
            class="grid gap-2 sm:grid-cols-[2fr_1fr_auto]"
            v-slot="{ errors, processing }"
        >
            <div class="grid gap-1">
                <Input
                    name="url"
                    type="url"
                    placeholder="Adresse, beginnt mit https"
                    aria-label="Adresse"
                    class="h-11 text-base"
                    required
                />
                <InputError :message="errors.url" />
            </div>
            <div class="grid gap-1">
                <Input
                    name="title"
                    placeholder="Titel (optional)"
                    aria-label="Titel"
                    class="h-11 text-base"
                />
                <InputError :message="errors.title" />
            </div>
            <Button type="submit" class="min-h-11" :disabled="processing"
                >Merken</Button
            >
        </Form>

        <p v-if="links.length === 0" class="text-sm text-muted-foreground">
            Noch keine Lesezeichen.
        </p>
        <ul v-else class="divide-y rounded-md border">
            <li
                v-for="link in links"
                :key="link.id"
                class="flex items-center gap-2 p-2"
            >
                <a
                    :href="link.url"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="flex min-h-11 min-w-0 flex-1 items-center gap-2 rounded-md px-2 hover:bg-muted"
                >
                    <ExternalLink
                        class="size-4 shrink-0 text-amber-600 dark:text-amber-400"
                    />
                    <span class="grid min-w-0">
                        <span class="truncate font-medium">{{
                            link.title
                        }}</span>
                        <span
                            class="truncate text-xs text-muted-foreground"
                            >{{ link.url }}</span
                        >
                    </span>
                </a>
                <Button
                    variant="ghost"
                    size="icon"
                    class="size-11"
                    :aria-label="`${link.title} löschen`"
                    @click="remove(link)"
                >
                    <Trash2 />
                </Button>
            </li>
        </ul>
    </div>
</template>
