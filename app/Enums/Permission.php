<?php

declare(strict_types=1);

namespace App\Enums;

use Illuminate\Support\Str;

/** Defines application permissions using the {resource}.{ability} convention. */
enum Permission: string
{
    // Products (view authorizes both the table and record viewing)
    case ProductsView = 'products.view';
    case ProductsCreate = 'products.create';
    case ProductsUpdate = 'products.update';
    case ProductsDelete = 'products.delete';

    // Categories
    case CategoriesView = 'categories.view';
    case CategoriesCreate = 'categories.create';
    case CategoriesUpdate = 'categories.update';
    case CategoriesDelete = 'categories.delete';

    // Warehouses
    case WarehousesView = 'warehouses.view';
    case WarehousesCreate = 'warehouses.create';
    case WarehousesUpdate = 'warehouses.update';
    case WarehousesDelete = 'warehouses.delete';

    // Stock movements
    case StockMovementsView = 'stockMovements.view';
    case StockMovementsCreate = 'stockMovements.create';

    // Suppliers
    case SuppliersView = 'suppliers.view';
    case SuppliersCreate = 'suppliers.create';
    case SuppliersUpdate = 'suppliers.update';
    case SuppliersDelete = 'suppliers.delete';

    // Purchase orders
    case PurchaseOrdersView = 'purchaseOrders.view';
    case PurchaseOrdersCreate = 'purchaseOrders.create';
    case PurchaseOrdersUpdate = 'purchaseOrders.update';

    // Customers
    case CustomersView = 'customers.view';
    case CustomersCreate = 'customers.create';
    case CustomersUpdate = 'customers.update';
    case CustomersDelete = 'customers.delete';

    // Invoices
    case InvoicesView = 'invoices.view';
    case InvoicesCreate = 'invoices.create';

    // Accounts
    case AccountsView = 'accounts.view';
    case AccountsCreate = 'accounts.create';
    case AccountsUpdate = 'accounts.update';
    case AccountsDelete = 'accounts.delete';

    // Journal entries
    case JournalEntriesView = 'journalEntries.view';
    case JournalEntriesCreate = 'journalEntries.create';

    // Orders
    case OrdersView = 'orders.view';
    case OrdersCreate = 'orders.create';
    case OrdersUpdate = 'orders.update';
    case OrdersDelete = 'orders.delete';

    // Storefront FAQs
    case FaqsView = 'faqs.view';
    case FaqsCreate = 'faqs.create';
    case FaqsUpdate = 'faqs.update';
    case FaqsDelete = 'faqs.delete';

    // Storefront content pages
    case ContentPagesView = 'contentPages.view';
    case ContentPagesCreate = 'contentPages.create';
    case ContentPagesUpdate = 'contentPages.update';
    case ContentPagesDelete = 'contentPages.delete';

    // Email templates
    case EmailTemplatesView = 'emailTemplates.view';
    case EmailTemplatesCreate = 'emailTemplates.create';
    case EmailTemplatesUpdate = 'emailTemplates.update';
    case EmailTemplatesDelete = 'emailTemplates.delete';

    // Users
    case UsersView = 'users.view';
    case UsersCreate = 'users.create';
    case UsersUpdate = 'users.update';
    case UsersDelete = 'users.delete';

    // Roles
    case RolesView = 'roles.view';
    case RolesCreate = 'roles.create';
    case RolesUpdate = 'roles.update';
    case RolesDelete = 'roles.delete';

    // Permissions
    case PermissionsView = 'permissions.view';
    case PermissionsCreate = 'permissions.create';
    case PermissionsUpdate = 'permissions.update';
    case PermissionsDelete = 'permissions.delete';

    // Dashboard widgets
    case WidgetsProductsChart = 'widgets.productsChart';

    // Activity log (read-only audit trail)
    case ActivityLogsView = 'activities.view';

    // Application settings
    case SettingsManage = 'settings.manage';
    case SettingsView = 'settings.view';
    case SettingsUpdate = 'settings.update';

    // User two-factor authentication
    case UserTwoFactorManage = 'userTwoFactor.manage';

    // CRM: customer segments and interactions
    case CustomerSegmentsView = 'customerSegments.view';
    case CustomerSegmentsCreate = 'customerSegments.create';
    case CustomerSegmentsUpdate = 'customerSegments.update';
    case CustomerSegmentsDelete = 'customerSegments.delete';

    case CustomerInteractionsView = 'customerInteractions.view';
    case CustomerInteractionsCreate = 'customerInteractions.create';
    case CustomerInteractionsUpdate = 'customerInteractions.update';
    case CustomerInteractionsDelete = 'customerInteractions.delete';

    // CRM: support tickets and notifications
    case SupportTicketsView = 'supportTickets.view';
    case SupportTicketsCreate = 'supportTickets.create';
    case SupportTicketsUpdate = 'supportTickets.update';
    case SupportTicketsDelete = 'supportTickets.delete';

    case CustomerNotificationsView = 'customerNotifications.view';
    case CustomerNotificationsCreate = 'customerNotifications.create';

    case SellerNotificationsView = 'sellerNotifications.view';
    case SellerNotificationsCreate = 'sellerNotifications.create';

    // HR
    case DepartmentsView = 'departments.view';
    case DepartmentsCreate = 'departments.create';
    case DepartmentsUpdate = 'departments.update';
    case DepartmentsDelete = 'departments.delete';

    case EmployeesView = 'employees.view';
    case EmployeesCreate = 'employees.create';
    case EmployeesUpdate = 'employees.update';
    case EmployeesDelete = 'employees.delete';

    case AttendancesView = 'attendances.view';
    case AttendancesCreate = 'attendances.create';
    case AttendancesUpdate = 'attendances.update';
    case AttendancesDelete = 'attendances.delete';

    case LeaveRequestsView = 'leaveRequests.view';
    case LeaveRequestsCreate = 'leaveRequests.create';
    case LeaveRequestsUpdate = 'leaveRequests.update';

    case PayrollRecordsView = 'payrollRecords.view';
    case PayrollRecordsCreate = 'payrollRecords.create';
    case PayrollRecordsUpdate = 'payrollRecords.update';

    // Reports and exports
    case ReportsView = 'reports.view';
    case ReportsFinancialView = 'reports.financialView';
    case ReportsTaxView = 'reports.taxView';
    case ReportsExport = 'reports.export';

    case ReportExportsView = 'reportExports.view';
    case ReportExportsCreate = 'reportExports.create';
    case ReportExportsDelete = 'reportExports.delete';

    case ScheduledReportsView = 'scheduledReports.view';
    case ScheduledReportsCreate = 'scheduledReports.create';
    case ScheduledReportsUpdate = 'scheduledReports.update';
    case ScheduledReportsDelete = 'scheduledReports.delete';

    // Merchant management
    case MerchantsView = 'merchants.view';
    case MerchantsCreate = 'merchants.create';
    case MerchantsUpdate = 'merchants.update';
    case MerchantsDelete = 'merchants.delete';

    // Markets
    case MarketsView = 'markets.view';
    case MarketsCreate = 'markets.create';
    case MarketsUpdate = 'markets.update';
    case MarketsDelete = 'markets.delete';

    // Countries
    case CountriesView = 'countries.view';
    case CountriesCreate = 'countries.create';
    case CountriesUpdate = 'countries.update';
    case CountriesDelete = 'countries.delete';

    // Legal entities
    case LegalEntitiesView = 'legalEntities.view';
    case LegalEntitiesCreate = 'legalEntities.create';
    case LegalEntitiesUpdate = 'legalEntities.update';
    case LegalEntitiesDelete = 'legalEntities.delete';

    // User roles
    case UsersViewAsCustomer = 'users.viewAsCustomer';
    case UsersViewAsStaff = 'users.viewAsStaff';
    case UsersViewAsSeller = 'users.viewAsSeller';
    case UsersViewAsAdmin = 'users.viewAsAdmin';

    // Merchant roles
    case MerchantsAssignRole = 'merchants.assignRole';
    case MerchantsChangeStatus = 'merchants.changeStatus';

    // Platform roles
    case PlatformCustomer = 'platform.customer';
    case PlatformStaff = 'platform.staff';
    case PlatformSeller = 'platform.seller';
    case PlatformAdmin = 'platform.admin';

    /** @return list<string> */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /** Return the resource group for this permission. */
    public function group(): string
    {
        return Str::headline(Str::before($this->value, '.'));
    }

    /** Return a Permission label. */
    public function label(): string
    {
        return Str::headline(Str::after($this->value, '.'));
    }
}
