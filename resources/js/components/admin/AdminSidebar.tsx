import { Sidebar, SidebarTrigger, SidebarHeader, SidebarFooter, SidebarTitle, SidebarSeparator, SidebarNav, SidebarNavTitle, SidebarItem, SidebarItemBadge, SidebarDropdown, SidebarDropdownTrigger, SidebarDropdownContent, SidebarDropdownItem, useSearch as useFilamentSearch } from '@filament/react';
import { XMark, Menu, Search, LogOut, User as UserIcon, Shield, Calendar, Folder, Settings, Mail, MessageCircle, ShoppingBag, Box, Trophy, Users, Bell, Clock, Settings as SettingsIcon } from 'lucide-react';
import { use computed } from '@inertiajs/react';

type SidebarItem = {
    label: string;
    icon: string; // heroicon name or lucide component name
    href: string;
    badge?: number;
    description?: string;
    action?: () => void;
    section?: 'main' | 'admin';
};

export default function AdminSidebar() {
    const { canAccess } = use computed(() => ({})); // placeholder - integrate with actual permission system

    const sidebarItems: SidebarItem[] = [
        // Dashboard
        {
            label: 'Dashboard',
            icon: 'heroicon-m-home',
            href: '/admin',
            section: 'main',
        },
        // Products
        {
            label: 'Products',
            icon: 'heroicon-o-cube',
            href: '/admin/products',
            badge: 124,
            description: 'Manage catalog items',
            section: 'main',
        },
        // Categories
        {
            label: 'Categories',
            icon: 'heroicon-o-tag',
            href: '/admin/categories',
            badge: 23,
            description: 'Product categories',
            section: 'main',
        },
        // Orders
        {
            label: 'Orders',
            icon: 'heroicon-o-shopping-bag',
            href: '/admin/orders',
            badge: 47,
            description: 'Order management',
            section: 'main',
        },
        // Customers
        {
            label: 'Customers',
            icon: 'heroicon-o-users',
            href: '/admin/customers',
            badge: 12,
            description: 'Customer accounts',
            section: 'main',
        },
        // Support Tickets
        {
            label: 'Support Tickets',
            icon: 'heroicon-o-lifebuoy',
            href: '/admin/support-tickets',
            badge: 8,
            description: 'Customer support',
            section: 'main',
        },
        // Brands
        {
            label: 'Brands',
            icon: 'heroicon-o-bookmark',
            href: '/admin/brands',
            badge: 15,
            description: 'Brand management',
            section: 'main',
        },
        // Suppliers
        {
            label: 'Suppliers',
            icon: 'heroicon-o-truck',
            href: '/admin/suppliers',
            badge: 7,
            description: 'Vendor management',
            section: 'main',
        },
        // Inventory
        {
            label: 'Inventory',
            icon: 'heroicon-o-archive-box',
            href: '/admin/inventory',
            badge: 3,
            description: 'Stock levels',
            section: 'main',
        },
        // Stock Locations
        {
            label: 'Stock Locations',
            icon: 'heroicon-o-map-pin',
            href: '/admin/stock-locations',
            badge: 4,
            description: 'Warehouse locations',
            section: 'main',
        },
        // Purchase Orders
        {
            label: 'Purchase Orders',
            icon: 'heroicon-o-clipboard-document-list',
            href: '/admin/purchase-orders',
            badge: 5,
            description: 'Purchase orders',
            section: 'main',
        },
        // Purchase Returns
        {
            label: 'Purchase Returns',
            icon: 'heroicon-o-arrow-uturn-left',
            href: '/admin/purchase-returns',
            badge: 2,
            description: 'Return requests',
            section: 'main',
        },
        // Accounts
        {
            label: 'Accounts',
            icon: 'heroicon-o-banknotes',
            href: '/admin/accounts',
            badge: 3,
            description: 'Financial accounts',
            section: 'main',
        },
        // Roles & Permissions
        {
            label: 'Roles & Permissions',
            icon: 'heroicon-o-shield-check',
            href: '/admin/roles',
            badge: null,
            description: 'User access control',
            section: 'admin',
        },
        // Users
        {
            label: 'Users',
            icon: 'heroicon-o-user',
            href: '/admin/users',
            badge: 12,
            description: 'User management',
            section: 'admin',
        },
        // Settings
        {
            label: 'Settings',
            icon: 'heroicon-s-settings',
            href: '/admin/settings',
            badge: null,
            description: 'System configuration',
            section: 'admin',
        },
    ];

    return (
        <Sidebar className="border-r border-border bg-card bg-opacity-100 sm:w-20 lg:w-80">
            <SidebarTrigger />
            <SidebarHeader className="h-16 sm:h-20">
                <SidebarTitle className='text-sm sm:text-base'>KryzonMart Admin</SidebarTitle>
                <Search
                    value={''}
                    onChange={() => {}}
                    placeholder="Search..."
                    className="w-full sm:w-auto"
                />
            </SidebarHeader>

            <SidebarNav>
                {sidebarItems
                    .filter((item) => item.section === 'main')
                    .map((item, index) => (
                        <SidebarItem
                            key={index}
                            href={item.href}
                            title={item.label}
                            className="flex items-center rounded-md px-3 py-2 text-sm font-medium transition-colors hover:bg-slate-100 dark:hover:bg-zinc-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                        >
                            {/* Heroicon sidebar icons - left side */}
                            {item.icon.startsWith('heroicon')
                                ? <span className='flex items-center gap-2'>
                                    <svg className='size-4 stroke-current' aria-hidden='true'>
                                        <use href={`#${item.icon.replace('heroicon-', '')}`} />
                                    </svg>
                                    <span className='hidden sm:block'>{item.icon.replace('heroicon-', '')}</span>
                                </span>
                                : null}
                            {/* Lucide icons - right side or fallback */}
                            {item.icon && !item.icon.startsWith('heroicon') && (
                                <span className='flex items-center gap-2'>
                                    {item.icon.includes('lucide:') ? (
                                        <>{/* Lucide components rendered by Filament */}
                                    ) : (
                                        <>{item.icon}</>
                                    )}
                                </span>)}
                        </SidebarItem>
                    ))}
            </SidebarNav>

            {/* Divider and additional nav items */}
            <SidebarSeparator className='my-2 border-t border-border border-opacity-50 dark:border-zinc-700' />

            <SidebarNav>
                <SidebarNavTitle className='text-xs font-medium text-muted-foreground uppercase tracking-wider'>
                    Administration
                </SidebarNavTitle>
                {sidebarItems
                    .filter((item) => item.section === 'admin')
                    .map((item, index) => (
                        <SidebarItem
                            key={index}
                            href={item.href}
                            title={item.label}
                            className="flex items-center rounded-md px-3 py-2 text-sm font-medium transition-colors hover:bg-slate-100 dark:hover:bg-zinc-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                        >
                            <Shield className='size-4 mr-2' /> Permissions
                        </SidebarItem>
                    ))}
                <SidebarItem href="/admin/activity-logs" className="flex items-center rounded-md px-3 py-2 text-sm font-medium transition-colors hover:bg-slate-100 dark:hover:bg-zinc-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                    <Calendar className='size-4 mr-2' /> Activity Logs
                </SidebarItem>
            </SidebarNav>

            <SidebarFooter className='pt-2'>
                <SidebarItem onSelect={() => router.post('/logout')} className="flex items-center gap-2">
                    <LogOut className='size-4' /> Logout
                </SidebarItem>
            </SidebarFooter>
        </Sidebar>
    );
}