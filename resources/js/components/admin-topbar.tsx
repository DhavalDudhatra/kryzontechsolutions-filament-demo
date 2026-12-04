import { useState, useEffect, useRef } from 'react';
import { useAppearance } from '@/hooks/use-appearance';
import { useStore } from '@/store';
import { useNavigate } from '@inertiajs/react';
import {
    Search,
    Menu,
    Bell,
    Mail,
    Users,
    LogOut,
    Sun,
    Moon,
    Settings,
    Shield,
    CheckCircle,
    XCircle,
    Loader2,
    AlertCircle,
    InfoCircle,
    TrendingUp,
    Box,
    Folder,
    UsersRound,
    LayoutDashboard,
} from 'lucide-react';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuLabel,
    DropdownMenuSeparator,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import { useToast } from '@/hooks/use-toast';
import { useStore as useAuthStore } from '@/store/auth';

export default function AdminTopbar() {
    const { resolvedAppearance, updateAppearance } = useAppearance();
    const navigate = useNavigate();
    const { count: cartCount } = useCart();
    const { showToast } = useToast();
    const authStore = useAuthStore();
    const [isSearchOpen, setIsSearchOpen] = useState(false);
    const [isNotificationsOpen, setIsNotificationsOpen] = useState(false);
    const [isQuickActionsOpen, setIsQuickActionsOpen] = useState(false);
    const searchRef = useRef<HTMLInputElement>(null);

    // Sample notifications
    const notifications = [
        { id: 1, type: 'info', title: 'New Order', message: '#1025 has been placed', time: '2 min ago' },
        { id: 2, type: 'success', title: 'Product Added', message: '5 new products added to catalog', time: '15 min ago' },
        { id: 3, type: 'warning', title: 'Low Stock', message: '3 products below minimum stock', time: '1 hour ago' },
        { id: 4, type: 'error', title: 'Payment Failed', message: '2 orders failed payment', time: '3 hours ago' },
    ];

    // Sample quick actions
    const quickActions = [
        { id: 1, title: 'Add Product', icon: Box, href: '/admin/products/create' },
        { id: 2, title: 'New Order', icon: TrendingUp, href: '/admin/orders/create' },
        { id: 3, title: 'Add Customer', icon: Users, href: '/admin/customers/create' },
        { id: 4, title: 'View Reports', icon: Clipboard, href: '/admin/reporting' },
    ];

    const handleSearch = (query: string) => {
        if (query.trim()) {
            navigate(`/admin/products?search=${query}`, { 
                preserveState: true, 
                replace: true 
            });
            setIsSearchOpen(false);
        }
    };

    const handleNotificationClick = (notification: any) => {
        setIsNotificationsOpen(false);
        showToast({
            title: notification.title,
            description: notification.message,
            variant: 'success',
        });
    };

    const handleAppearanceToggle = () => {
        const newAppearance = resolvedAppearance === 'dark' ? 'light' : 'dark';
        updateAppearance(newAppearance);
    };

    return (
        <header className='flex items-center justify-between px-4 py-3 border-b border-border bg-white/95 backdrop-blur-sm shadow-sm' 
            style={resolvedAppearance === 'dark' ? 'background: rgba(30, 36, 40, 0.95)' : 'background: rgba(255, 255, 255, 0.95)'}>
            
            {/* Left - Navigation Toggle (mobile) */}
            <button
                type="button"
                onClick={() => {}}
                aria-label="Open sidebar"
                className='hidden sm:block flex items-center gap-2 px-3'
            >
                <Menu className='size-4' />
                <span className='text-sm font-medium text-text-foreground'>Menu</span>
            </button>

            {/* Center - Global Search */}
            <div className='flex-1 max-w-[400px] mx-4'>
                <button
                    type="button"
                    onClick={() => setIsSearchOpen(true)}
                    aria-label="Global search"
                    className='relative flex items-center gap-2 rounded-full px-3 py-2'
                >
                    <Search className='size-4.5 text-slate-400' />
                    <input
                        type="search"
                        ref={searchRef}
                        placeholder="Search products, orders, customers..."
                        onChange={(e) => handleSearch(e.target.value)}
                        onKeyDown={(e) => e.key === 'Enter' && handleSearch(e.target.value)}
                        className='bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 flex-1 text-sm text-text-foreground outline-none placeholder:text-slate-400 dark:bg-zinc-900 dark:border-zinc-700 dark:text-slate-100 dark:placeholder-text-slate-400 focus:border-accent focus:ring-2 focus:ring-accent/20'
                    />
                </button>
            </div>

            {/* Right - Notifications & Actions */}
            <div className='flex items-center gap-3'>
                
                {/* Notifications Dropdown */}
                <DropdownMenu>
                    <DropdownMenuTrigger asChild>
                        <button
                            type="button"
                            aria-label="Notifications"
                            className='relative flex size-9 items-center justify-center rounded-lg px-2 text-text-foreground transition-colors hover:bg-slate-100 dark:hover:bg-zinc-800 focus:outline-none focus:ring-2 focus:ring-slate-200 dark:focus:ring-zinc-800'
                        >
                            <Bell className='size-5' />
                            {notifications.length > 0 && (
                                <span 
                                    className='absolute right-0.5 top-0.5 flex min-w-4 items-center justify-center rounded-full bg-accent px-1 text-10 font-bold leading-4 text-slate-950'
                                >
                                    {notifications.length}
                                </span>
                            )}
                        </button>
                    </DropdownMenuTrigger>
                    <DropdownMenuContent align="end" className='w-64 max-h-80 overflow-y-auto rounded-lg border border-border bg-white shadow-lg py-1 dark:border-zinc-700 dark:bg-zinc-800'>
                        <DropdownMenuLabel className='px-2 py-1 text-xs font-medium text-text-muted-foreground'>Notifications</DropdownMenuLabel>
                        <DropdownMenuSeparator className='my-1 border-t dark:border-zinc-700' />
                        {notifications.map((notif) => (
                            <DropdownMenuItem key={notif.id} onSelect={() => handleNotificationClick(notif)} className='flex items-start gap-3 px-2 py-1.5 text-sm transition-colors'>
                                <Info className='size-4 text-slate-400 flex-shrink-0' />
                                <div>
                                    <span className='font-medium text-text-foreground'>{notif.title}</span>
                                    <p className='text-xs text-text-muted-foreground'>{notif.message}</p>
                                    <p className='text-xs text-text-muted-foreground'>{notif.time}</p>
                                </div>
                            </DropdownMenuItem>
                        ))}
                        <DropdownMenuSeparator className='my-1 border-t dark:border-zinc-700' />
                        <DropdownMenuItem className='text-center py-2 text-xs text-text-muted-foreground'>
                            View All
                        </DropdownMenuItem>
                    </DropdownMenuContent>
                </DropdownMenu>

                {/* Quick Actions Dropdown */}
                <DropdownMenu>
                    <DropdownMenuTrigger asChild>
                        <button
                            type="button"
                            aria-label="Quick actions"
                            className='relative flex size-9 items-center justify-center rounded-lg px-2 text-text-foreground transition-colors hover:bg-slate-100 dark:hover:bg-zinc-800 focus:outline-none focus:ring-2 focus:ring-slate-200 dark:focus:ring-zinc-800'
                        >
                            <Loader2 className='size-5 rotate-spin text-accent' />
                        </button>
                    </DropdownMenuTrigger>
                    <DropdownMenuContent align="end" className='w-56 max-h-80 overflow-y-auto rounded-lg border border-border bg-white shadow-lg py-1 dark:border-zinc-700 dark:bg-zinc-800'>
                        <DropdownMenuLabel className='px-2 py-1 text-xs font-medium text-text-muted-foreground'>Quick Actions</DropdownMenuLabel>
                        <DropdownMenuSeparator className='my-1 border-t dark:border-zinc-700' />
                        {quickActions.map((action) => (
                            <DropdownMenuItem
                                key={action.id}
                                onSelect={() => navigate(action.href, { preserveState: true, replace: true })}
                                className='flex items-center gap-2 px-2 py-1.5 text-sm transition-colors hover:text-accent'
                            >
                                {action.icon && <action.icon className='size-4 mr-2' />}
                                {action.title}
                            </DropdownMenuItem>
                        ))}
                        <DropdownMenuSeparator className='my-1 border-t dark:border-zinc-700' />
                        <DropdownMenuItem className='text-center py-2 text-xs text-text-muted-foreground'>
                            View All
                        </DropdownMenuItem>
                    </DropdownMenuContent>
                </DropdownMenu>

                {/* User Profile */}
                <DropdownMenu>
                    <DropdownMenuTrigger asChild>
                        <button
                            type="button"
                            aria-label="User profile"
                            className='flex items-center gap-2 rounded-lg px-3 py-2 text-sm font-medium text-text-foreground transition-colors hover:bg-slate-100 dark:hover:bg-zinc-800 focus:outline-none focus:ring-2 focus:ring-slate-200 dark:focus:ring-zinc-800'
                        >
                            <UsersRound className='size-4' />
                            <span>{authStore.user?.name || 'Admin'}</span>
                            <ChevronDown className='size-3 ml-auto opacity-50 transition-transform' />
                        </button>
                    </DropdownMenuTrigger>
                    <DropdownMenuContent align="end" className='w-48 rounded-lg border border-border bg-white shadow-sm py-1 dark:border-zinc-700 dark:bg-zinc-800'>
                        <DropdownMenuLabel className='px-2 py-1 text-xs font-medium text-text-muted-foreground'>
                            {authStore.user?.name || 'Admin'}
                        </DropdownMenuLabel>
                        <DropdownMenuSeparator className='my-1 border-t dark:border-zinc-700' />
                        <DropdownMenuItem asChild>
                            <Link 
                                to="/admin/profile" 
                                className='flex items-center gap-2 px-2 py-1.5 text-sm text-text-foreground transition-colors'
                            >
                                <LayoutDashboard className='size-4' /> Profile
                            </Link>
                        </DropdownMenuItem>
                        <DropdownMenuItem asChild>
                            <Link 
                                to "/admin/change-password" 
                                className='flex items-center gap-2 px-2 py-1.5 text-sm text-text-foreground transition-colors'
                            >
                                <Loader2 className='size-4' /> Change Password
                            </Link>
                        </DropdownMenuItem>
                        <DropdownMenuItem asChild>
                            <Link 
                                to "/admin/security" 
                                className='flex items-center gap-2 px-2 py-1.5 text-sm text-text-foreground transition-colors'
                            >
                                <Shield className='size-4' /> Security
                            </Link>
                        </DropdownMenuItem>
                        <DropdownMenuSeparator className='my-1 border-t dark:border-zinc-700' />
                        <DropdownMenuItem onSelect={authStore.logout} className='cursor-pointer px-2 py-1 text-sm text-text-foreground/60 transition-colors'>
                            <LogOut className='size-4' /> Sign Out
                        </DropdownMenuItem>
                    </DropdownMenuContent>
                </DropdownMenu>
            </div>
        </header>
    );
}