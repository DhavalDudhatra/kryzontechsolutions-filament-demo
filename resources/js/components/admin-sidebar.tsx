import { useState, useEffect, useRef } from 'react';
import { useAppearance } from '@/hooks/use-appearance';
import { Link, useNavigate } from '@inertiajs/react';
import {
    Menu,
    X,
    Home,
    LayoutDashboard,
    Users,
    Box,
    TrendingUp,
    UsersRound,
    Clipboard,
    Folder,
    Settings,
    Shield,
    CheckCircle,
    XCircle,
    Calendar,
    Clock,
    Mail,
    MessageCircle,
    ShieldCheck,
    UsersOff,
    LayoutGrid,
    LuSearch,
    LuTrash,
    LuEye,
    LuEyeSlash,
    LuRefreshCw,
    LuCog,
    LuPower,
    LogOut,
    Loader2,
    AlertCircle,
    Info,
    Check,
    CalendarDays,
    UsersClass,
    BarChart2,
    Layout,
    MenuHorizontal,
    HelpCircle,
    Search as SearchIcon,
} from 'lucide-react';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuLabel,
    DropdownMenuSeparator,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import { useStore } from '@/store';
import { useToast } from '@/hooks/use-toast';
import { useStore as useAuthStore } from '@/store/auth';
import type { SidebarNavItem } from '@/types/admin';

export default function AdminSidebar() {
    const { resolvedAppearance, updateAppearance } = useAppearance();
    const navigate = useNavigate();
    const { count: cartCount } = useCart();
    const { showToast } = useToast();
    const authStore = useAuthStore();
    const [isCollapsed, setIsCollapsed] = useState(false);
    const [isMobileOpen, setIsMobileOpen] = useState(false);
    const mobileRef = useRef<HTMLDivElement>(null);

    // Check if reduced motion is preferred
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // Nav items - organized by module
    const navItems: SidebarNavItem[] = [
        {
            id: 'dashboard',
            title: 'Dashboard',
            icon: LayoutDashboard,
            href: '/admin',
            exact: true,
        },
        {
            id: 'products',
            title: 'Products',
            icon: Box,
            href: '/admin/products',
            submenu: [
                { title: 'All Products', href: '/admin/products' },
                { title: 'Add Product', href: '/admin/products/create' },
            ],
        },
        {
            id: 'categories',
            title: 'Categories',
            icon: Folder,
            href: '/admin/categories',
            submenu: [
                { title: 'All Categories', href: '/admin/categories' },
                { title: 'Add Category', href: '/admin/categories/create' },
            ],
        },
        {
            id: 'orders',
            title: 'Orders',
            icon: TrendingUp,
            href: '/admin/orders',
            submenu: [
                { title: 'All Orders', href: '/admin/orders' },
                { title: 'Pending', href: '/admin/orders?status=pending' },
                { title: 'Processing', href: '/admin/orders?status=processing' },
                { title: 'Shipped', href: '/admin/orders?status=shipped' },
                { title: 'Delivered', href: '/admin/orders?status=delivered' },
                { title: 'Cancelled', href: '/admin/orders?status=cancelled' },
            ],
        },
        {
            id: 'customers',
            title: 'Customers',
            icon: UsersRound,
            href: '/admin/customers',
            submenu: [
                { title: 'All Customers', href: '/admin/customers' },
                { title: 'Add Customer', href: '/admin/customers/create' },
            ],
        },
        {
            id: 'inventory',
            title: 'Inventory',
            icon: Box,
            href: '/admin/inventory',
            submenu: [
                { title: 'Stock Levels', href: '/admin/inventory' },
                { title: 'Low Stock Alerts', href: '/admin/inventory?low-stock=true' },
                { title: 'Stock Movements', href: '/admin/stock-movements' },
            ],
        },
        {
            id: 'suppliers',
            title: 'Suppliers',
            icon: Users,
            href: '/admin/suppliers',
            submenu: [
                { title: 'All Suppliers', href: '/admin/suppliers' },
                { title: 'Add Supplier', href: '/admin/suppliers/create' },
            ],
        },
        {
            id: 'reporting',
            title: 'Reporting',
            icon: Clipboard,
            href: '/admin/reporting',
            submenu: [
                { title: 'Sales Reports', href: '/admin/reporting/sales' },
                { title: 'Revenue Analysis', href: '/admin/reporting/revenue' },
                { title: 'Export Data', href: '/admin/reporting/export' },
            ],
        },
        {
            id: 'settings',
            title: 'Settings',
            icon: Settings,
            href: '/admin/settings',
            submenu: [
                { title: 'General', href: '/admin/settings/general' },
                { title: 'Shipping', href: '/admin/settings/shipping' },
                { title: 'Taxes', href: '/admin/settings/taxes' },
                { title: 'Payment Gateways', href: '/admin/settings/payment' },
                { title: 'Email Templates', href: '/admin/settings/email' },
                { title: '2FA Configuration', href: '/admin/settings/2fa' },
            ],
        },
    ];

    const handleMenuClick = (item: SidebarNavItem) => {
        navigate(item.href, { preserveState: true, replace: true });
        setIsCollapsed(false);
        setIsMobileOpen(false);
    };

    const toggleCollapse = () => setIsCollapsed((isOpen) => !isOpen);
    const toggleMobile = () => setIsMobileOpen((isOpen) => !isOpen);

    // Close mobile sidebar when a link is clicked
    useEffect(() => {
        const handleClickOutside = (event: MouseEvent) => {
            if (mobileRef.current && !mobileRef.current.contains(event.target as Node)) {
                setIsMobileOpen(false);
            }
        };
        document.addEventListener('mousedown', handleClickOutside);
        return () => document.removeEventListener('mousedown', handleClickOutside);
    }, []);

    return (
        <div className='flex flex-shrink-0 w-64 bg-white border-r border-border min-h-screen flex flex-col' 
             style={resolvedAppearance === 'dark' ? 'background: var(--km-neutral-900)' : 'background: var(--km-neutral-0)'}>
            
            {/* Brand Header */}
            <div className='flex flex-col py-4 px-4 sm:px-6 flex-1'>
                <div className='flex items-center gap-3'>
                    <Link 
                        to="/admin" 
                        className="flex size-10 rounded-lg bg-accent text-accent-foreground flex items-center justify-center"
                        aria-label="KryzonMart Admin"
                    >
                        <img 
                            src='/logo-kryzonmart.svg' 
                            alt='KryzonMart' 
                            className='size-5 w-auto'
                        />
                    </Link>
                    <span className='hidden sm:block text-sm font-medium text-text-foreground'>
                        KryzonMart
                    </span>
                </div>
                <p className='mt-1 text-xs text-text-muted-foreground'>
                    Administration
                </p>
            </div>

            {/* Collapse Toggle */}
            <button
                type="button"
                onClick={toggleCollapse}
                aria-label="Collapse sidebar"
                className='p-2 rounded-lg hover:bg-slate-100 dark:hover:bg-zinc-800 transition-colors flex items-center justify-center mt-2 sm:mt-0'
                style={{ color: resolvedAppearance === 'dark' ? 'var(--km-neutral-300)' : 'var(--km-neutral-700)' }}
            >
                {isCollapsed ? (
                    <X className='size-5' />
                ) : (
                    <Menu className='size-5' />
                )}
            </button>

            {/* Navigation Menu */}
            <nav className='flex-1 overflow-y-auto flex flex-col pt-2'>
                <div className='space-y-1 px-2'>
                    {navItems.map((item) => (
                        <div key={item.id} className={`
                            group flex flex-col items-start rounded-lg px-3 py-2 text-sm font-medium transition-all 
                            ${isCollapsed ? 'text-sm pr-2' : 'text-lg pl-3'}
                            hover:bg-slate-100 dark:hover:bg-zinc-800
                            ${item.exact ? 'bg-accent/10' : ''}
                        `}>
                            <Link
                                to={item.href}
                                className='flex items-center gap-2 select-none group-hover:underline group-hover:text-text-foreground'
                                onClick={() => handleMenuClick(item)}
                            >
                                {isCollapsed ? (
                                    <item.icon className='size-4 shrink-0' />
                                ) : (
                                    <>
                                        <item.icon className='size-4 mr-2' />
                                        <span>{item.title}</span>
                                    </>
                                )}
                            </Link>

                            {/* Submenu if present */}
                            {item.submenu && (
                                <div 
                                    key={item.id + '-submenu'} 
                                    className={`mt-1 text-xs text-text-muted-foreground ${isCollapsed ? 'hidden' : 'block'} max-w-xs`}
                                >
                                    {item.submenu.map((sub) => (
                                        <Link
                                            key={sub.title}
                                            to={sub.href}
                                            className='flex items-center gap-2 py-1 px-2 rounded hover:bg-slate-50 dark:hover:bg-zinc-800 select-none'
                                            onClick={() => handleMenuClick(sub)}
                                        >
                                            {isCollapsed ? (
                                                <sub.icon className='size-3'/>=sub.icon ? '' : ''
                                            ) : (
                                                <>
                                                    <sub.icon className='size-3 mr-1'/>=sub.icon ? '' : ''
                                                </>
                                            )}
                                            {sub.title}
                                        </Link>
                                    ))}
                                </div>
                            )}
                        </div>
                    ))}
                </div>
            </nav>

            {/* Mobile Drawer Toggle (visible on mobile only) */}
            {window.innerWidth < 768 && (
                <div className='p-4 border-t border-border'>
                    <button
                        type="button"
                        onClick={toggleMobile}
                        aria-label="Open sidebar menu"
                        className='w-full flex items-center justify-between text-left text-sm font-medium text-text-foreground'
                    >
                        <span>Menu</span>
                        <Menu className='size-4' />
                    </button>
                </div>
            )}

            {/* Bottom Section - User Menu */}
            <div className='px-4 pb-4 border-t border-border'>
                <DropdownMenu>
                    <DropdownMenuTrigger asChild>
                        <button 
                            type="button" 
                            aria-label="User menu"
                            className='w-full flex items-center justify-between rounded-lg px-3 py-2 text-sm font-medium text-text-foreground transition-colors hover:bg-slate-100 dark:hover:bg-zinc-800 focus:outline-none focus:ring-2 focus:ring-slate-200 dark:focus:ring-zinc-800'
                        >
                            <span className='flex items-center gap-2'>
                                <Users className='size-4' />
                                <span>{authStore.user?.name || 'Admin'}</span>
                            </span>
                            <ChevronDown className='size-3 ml-auto opacity-50 transition-transform group-hover:rotate-180' />
                        </button>
                    </DropdownMenuTrigger>
                    <DropdownMenuContent align="end" className='w-48 rounded-lg border border-border bg-white shadow-sm py-1 dark:border-zinc-700 dark:bg-zinc-800'>
                        <DropdownMenuLabel className='px-2 py-1 text-xs font-medium text-text-muted-foreground'>
                            {authStore.user?.name || 'Admin'}
                        </DropdownMenuLabel>
                        <DropdownMenuSeparator className='my-1 border-t border-border dark:border-zinc-700' />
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

        </div>
    );
}

/* ==========================================================================
   SIDEBAR RESPONSIVE & COLLAPSE ANIMATIONS
   ========================================================================== */

@media (max-width: 767px) {
    .admin-sidebar-compact {
        transform: translateX(-100%);
    }
    
    .admin-sidebar-compact.open {
        transform: translateX(0);
        transition: transform 0.3s ease;
    }
}