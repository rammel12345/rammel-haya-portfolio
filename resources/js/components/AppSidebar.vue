<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { Inbox, FolderOpen, LayoutGrid, ArrowUpRight, Settings } from '@lucide/vue';
import AppLogo from '@/components/AppLogo.vue';

import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
import { dashboard } from '@/routes';
import type { NavItem } from '@/types';

const mainNavItems: NavItem[] = [
    {
        title: 'Dashboard Overview',
        href: dashboard(),
        icon: LayoutGrid,
    },{
        title:'Manage Projects',href:'/admin/projects',icon:FolderOpen,
    },{
        title:'Inbox',href:'/admin/inbox',icon:Inbox,
    },{
        title:'View Portfolio',href:'/',icon:ArrowUpRight,
    },{
        title:'Account Settings',href:'/settings/profile',icon:Settings,
    },
];

</script>

<template>
    <Sidebar collapsible="icon" variant="inset">
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child>
                        <Link :href="dashboard()">
                            <AppLogo />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent>
            <NavMain :items="mainNavItems" />
        </SidebarContent>

        <SidebarFooter>
            
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>

