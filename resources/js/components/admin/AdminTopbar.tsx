import { Topbar, TopbarEnd, TopbarStart, TopbarTitle, TopbarInput, TopbarAction, TopbarNotification, TopbarDropdown, TopbarDropdownTrigger, TopbarDropdownContent, TopbarDropdownItem, TopbarUser, TopbarUserTrigger, TopbarUserContent, TopbarUserAvatar, TopbarUserName, TopbarUserEmail, TopbarUserLogout } from '@filament/react';
import { Search as SearchIcon, Bell, MessageCircle, CheckCircle, XMark, LogOut, User as UserIcon, Sun, Moon, Settings as SettingsIcon, Info } from 'lucide-react';
import { usePage } from '@inertiajs/react';
import { useComputed } from '@filament/react';

export default function AdminTopbar() {
    const { location } = usePage();

    return (
        <Topbar className="border-b border-border bg-card bg-opacity-100">
            <TopbarStart>
                <TopbarAction asChild>
                    <button onClick={() => /* open sidebar */} className="rounded-md p-1.5 text-muted-foreground hover:text-text-foreground transition-colors">
                        <Menu className='size-4' aria-label="Open navigation" />
                    </button>
                </TopbarAction>

                <TopbarTitle>KryzonMart Admin</TopbarTitle>
            </TopbarStart>

            <TopbarEnd>
                {/* Global Search */}
                <TopbarInput
                    type="search"
                    placeholder="Search orders, products, customers..."
                    className="w-64"
                    aria-label="Global search"
                />

                {/* Notifications */}
                <TopbarNotification
                    count={5}
                    onClick={() => /* navigate to notifications */}
                >
                    <Bell className='size-4' />
                </TopbarNotification>

                {/* Quick Actions Dropdown */}
                <TopbarDropdown>
                    <TopbarDropdownTrigger asChild>
                        <button
                            aria-label="Quick actions"
                            className="rounded-md p-1.5 text-muted-foreground hover:text-text-foreground transition-colors"
                        >
                            <Plus className='size-4' /> Actions
                        </button>
                    </TopbarDropdownTrigger>
                    <TopbarDropdownContent>
                        <TopbarDropdownItem onSelect={() => /* add product */}>
                            <Box className='size-3.5 me-2' /> Add Product
                        </TopbarDropdownItem>
                        <TopbarDropdownItem href="/admin/products/create">
                            <Trophy className='size-3.5 me-2' /> Add Category
                        </TopbarDropdownItem>
                        <TopbarDropdownItem href="/admin/orders/create">
                            <ShoppingBag className='size-3.5 me-2' /> New Order
                        </TopbarDropdownItem>
                    </TopbarDropdownContent>
                </TopbarDropdown>

                {/* User Profile */}
                <TopbarUser>
                    <TopbarUserTrigger>
                        <UserIcon className='size-4' />
                    </TopbarUserTrigger>
                    <TopbarUserContent>
                        <TopbarUserName>{location?.props?.auth?.user?.name ?? 'Admin'}</TopbarUserName>
                        <TopbarUserEmail>{location?.props?.auth?.user?.email ?? 'admin@kryzonmart.com'}</TopbarUserEmail>
                        <TopbarUserLogout onSelect={() => router.post('/logout')} className="mt-2 text-sm text-muted-foreground hover:underline">
                            Logout
                        </TopbarUserLogout>
                    </TopbarUserContent>
                </TopbarUser>
            </TopbarEnd>
        </Topbar>
    );
}